<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Admin;
use App\Models\MaintenanceRun;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

final class MaintenanceCommandService
{
    /** @return array<string, array<string, mixed>> */
    public function commands(): array
    {
        return (array) config('system_maintenance.commands', []);
    }

    /** @return array<string, array<string, array<string, mixed>>> */
    public function groupedCommands(): array
    {
        return collect($this->commands())
            ->groupBy(fn (array $command): string => (string) ($command['category'] ?? 'Other'))
            ->map(fn ($commands) => $commands->all())
            ->all();
    }

    /**
     * @param array{ip_address?:string|null,user_agent?:string|null} $context
     */
    public function run(
        string $key,
        Admin $admin,
        ?string $confirmation,
        ?string $password,
        array $context = [],
    ): MaintenanceRun {
        abort_unless((bool) config('system_maintenance.enabled', true), 404);

        $definition = $this->definition($key);
        $this->validateConfirmation($definition, $confirmation);
        $this->validatePassword($definition, $admin, $password);

        $run = MaintenanceRun::query()->create([
            'admin_id' => $admin->getKey(),
            'command_key' => $key,
            'command_label' => (string) $definition['label'],
            'display_command' => (string) $definition['display'],
            'status' => 'queued',
            'ip_address' => Arr::get($context, 'ip_address'),
            'user_agent' => mb_substr((string) Arr::get($context, 'user_agent', ''), 0, 500) ?: null,
        ]);

        $store = (string) config('system_maintenance.lock_store', 'maintenance');
        $seconds = max(30, (int) config('system_maintenance.lock_seconds', 600));
        $lock = null;

        try {
            $lock = Cache::store($store)->lock('system-maintenance-console:exclusive', $seconds);

            if (! $lock->get()) {
                $run->update([
                    'status' => 'blocked',
                    'output' => 'Another maintenance command is already running.',
                    'finished_at' => now(),
                ]);

                throw ValidationException::withMessages([
                    'command' => 'Another maintenance command is already running. Wait for it to finish and try again.',
                ]);
            }

            $startedAt = now();
            $startedNs = hrtime(true);

            $run->update([
                'status' => 'running',
                'started_at' => $startedAt,
            ]);

            [$exitCode, $output] = $this->executeDefinition($definition);
            $durationMs = (int) round((hrtime(true) - $startedNs) / 1_000_000);

            $run->update([
                'status' => $exitCode === 0 ? 'succeeded' : 'failed',
                'exit_code' => $exitCode,
                'output' => $this->limitOutput($output),
                'finished_at' => now(),
                'duration_ms' => $durationMs,
            ]);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            $run->update([
                'status' => 'failed',
                'exit_code' => 1,
                'output' => $this->limitOutput(
                    trim((string) $run->output."\n\n".$exception::class.': '.$exception->getMessage())
                ),
                'finished_at' => now(),
                'duration_ms' => $run->started_at
                    ? max(0, $run->started_at->diffInMilliseconds(now()))
                    : null,
            ]);
        } finally {
            if ($lock !== null) {
                try {
                    $lock->release();
                } catch (Throwable) {
                    // Never mask the command result because lock cleanup failed.
                }
            }
        }

        return $run->refresh();
    }

    /** @return array<string, mixed> */
    private function definition(string $key): array
    {
        $definition = $this->commands()[$key] ?? null;

        if (! is_array($definition)) {
            throw ValidationException::withMessages([
                'command' => 'The selected maintenance command is not allowed.',
            ]);
        }

        return $definition;
    }

    /** @param array<string, mixed> $definition */
    private function validateConfirmation(array $definition, ?string $confirmation): void
    {
        $required = $definition['confirmation'] ?? null;

        if ($required === null) {
            return;
        }

        if (! hash_equals((string) $required, trim((string) $confirmation))) {
            throw ValidationException::withMessages([
                'confirmation' => 'Type '.$required.' exactly to confirm this command.',
            ]);
        }
    }

    /** @param array<string, mixed> $definition */
    private function validatePassword(array $definition, Admin $admin, ?string $password): void
    {
        if (! (bool) ($definition['requires_password'] ?? false)) {
            return;
        }

        if (! is_string($password) || $password === '' || ! Hash::check($password, (string) $admin->password)) {
            throw ValidationException::withMessages([
                'password' => 'Your current administrator password is required and must be correct.',
            ]);
        }
    }

    /**
     * @param array<string, mixed> $definition
     * @return array{0:int,1:string}
     */
    private function executeDefinition(array $definition): array
    {
        return match ((string) ($definition['type'] ?? 'artisan')) {
            'artisan' => $this->executeArtisan(
                (string) $definition['command'],
                (array) ($definition['arguments'] ?? [])
            ),
            'sequence' => $this->executeSequence((array) ($definition['steps'] ?? [])),
            default => throw new RuntimeException('Unsupported maintenance command type.'),
        };
    }

    /** @return array{0:int,1:string} */
    private function executeArtisan(string $command, array $arguments): array
    {
        $exitCode = Artisan::call($command, $arguments);
        $output = trim(Artisan::output());

        return [$exitCode, $output !== '' ? $output : '(Command completed without console output.)'];
    }

    /**
     * @param array<int, array{command?:string,arguments?:array<string,mixed>}> $steps
     * @return array{0:int,1:string}
     */
    private function executeSequence(array $steps): array
    {
        if ($steps === []) {
            throw new RuntimeException('Maintenance sequence has no steps.');
        }

        $output = [];

        foreach ($steps as $index => $step) {
            $command = (string) ($step['command'] ?? '');

            if ($command === '') {
                throw new RuntimeException('Maintenance sequence contains an invalid step.');
            }

            $arguments = (array) ($step['arguments'] ?? []);
            [$exitCode, $stepOutput] = $this->executeArtisan($command, $arguments);

            $output[] = sprintf(
                "[%d/%d] php artisan %s\n%s\nExit code: %d",
                $index + 1,
                count($steps),
                $command,
                $stepOutput,
                $exitCode,
            );

            if ($exitCode !== 0) {
                $output[] = 'Sequence stopped because this step failed.';

                return [$exitCode, implode("\n\n", $output)];
            }
        }

        return [0, implode("\n\n", $output)];
    }

    private function limitOutput(string $output): string
    {
        $limit = max(5000, (int) config('system_maintenance.output_limit', 120000));

        if (mb_strlen($output) <= $limit) {
            return $output;
        }

        return mb_substr($output, 0, $limit)
            ."\n\n[Output truncated by maintenance console at {$limit} characters.]";
    }
}
