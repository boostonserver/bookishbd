<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\System\RunMaintenanceCommandRequest;
use App\Models\Admin;
use App\Models\MaintenanceRun;
use App\Services\System\MaintenanceCommandService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class MaintenanceController extends Controller
{
    public function __construct(
        private readonly MaintenanceCommandService $maintenance,
    ) {}

    public function index(Request $request): View
    {
        abort_unless((bool) config('system_maintenance.enabled', true), 404);

        $historyLimit = max(10, min((int) config('system_maintenance.history_limit', 50), 100));

        $runs = MaintenanceRun::query()
            ->with('admin:id,name,email')
            ->latest('id')
            ->limit($historyLimit)
            ->get();

        $system = [
            'environment' => app()->environment(),
            'laravel' => app()->version(),
            'php' => PHP_VERSION,
            'debug' => (bool) config('app.debug'),
            'database' => (string) config('database.default'),
            'cache' => (string) config('cache.default'),
            'queue' => (string) config('queue.default'),
            'maintenance_lock_store' => (string) config('system_maintenance.lock_store'),
        ];

        return view('admin::maintenance.index', [
            'commandGroups' => $this->maintenance->groupedCommands(),
            'runs' => $runs,
            'system' => $system,
            'canExecute' => $request->user('admin')?->can('system.maintenance.execute') === true,
        ]);
    }

    public function run(RunMaintenanceCommandRequest $request): JsonResponse
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $data = $request->validated();

        $run = $this->maintenance->run(
            key: (string) $data['command'],
            admin: $admin,
            confirmation: $data['confirmation'] ?? null,
            password: $data['password'] ?? null,
            context: [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        );

        return response()->json([
            'ok' => $run->status === 'succeeded',
            'message' => $run->status === 'succeeded'
                ? 'Maintenance command completed successfully.'
                : 'Maintenance command finished with an error.',
            'run' => [
                'public_id' => $run->public_id,
                'label' => $run->command_label,
                'command' => $run->display_command,
                'status' => $run->status,
                'exit_code' => $run->exit_code,
                'duration_ms' => $run->duration_ms,
                'duration' => $run->duration_ms !== null
                    ? number_format($run->duration_ms / 1000, 2).'s'
                    : null,
                'output' => $run->output,
                'created_at' => $run->created_at?->toDateTimeString(),
            ],
        ], $run->status === 'succeeded' ? 200 : 422);
    }

    public function show(MaintenanceRun $maintenanceRun): JsonResponse
    {
        $maintenanceRun->load('admin:id,name,email');

        return response()->json([
            'public_id' => $maintenanceRun->public_id,
            'label' => $maintenanceRun->command_label,
            'command' => $maintenanceRun->display_command,
            'status' => $maintenanceRun->status,
            'exit_code' => $maintenanceRun->exit_code,
            'output' => $maintenanceRun->output,
            'duration_ms' => $maintenanceRun->duration_ms,
            'started_at' => $maintenanceRun->started_at?->toDateTimeString(),
            'finished_at' => $maintenanceRun->finished_at?->toDateTimeString(),
            'admin' => $maintenanceRun->admin?->only(['id', 'name', 'email']),
            'ip_address' => $maintenanceRun->ip_address,
        ]);
    }
}
