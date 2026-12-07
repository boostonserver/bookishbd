<?php

namespace App\Http\Requests\Admin\Setting;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('setting.update') === true;
    }

    public function rules(): array
    {
        $rules = [
            'settings' => ['sometimes', 'array'],
            'files' => ['sometimes', 'array'],
        ];

        $submittedKeys = array_keys((array) $this->input('settings', []));
        $fileKeys = array_keys((array) $this->file('files', []));
        $keysToValidate = array_unique([...$submittedKeys, ...$fileKeys]);

        $query = Setting::query()
            ->select([
                'key',
                'type',
                'properties',
            ]);

        if (! empty($keysToValidate)) {
            $query->whereIn('key', $keysToValidate);
        } else {
            $query->whereNotIn('group', ['seo', 'general', 'contact', 'announcement']);
        }

        $settings = $query->get();

        foreach ($settings as $setting) {
            $field = "settings.{$setting->key}";

            if (in_array($setting->type, ['image', 'file'], true)) {
                $rules["files.{$setting->key}"] =
                    $this->fileRules($setting);

                continue;
            }

            $validation = data_get(
                $setting->properties,
                'validation'
            );

            if (is_string($validation) && $validation !== '') {
                $rules[$field] = explode('|', $validation);

                continue;
            }

            $rules[$field] = $this->rulesForType($setting->type);
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'files.*.max' => 'The uploaded file is too large.',
            'files.*.mimes' => 'The selected file format is not supported.',
            'settings.*.boolean' => 'The selected value must be enabled or disabled.',
            'settings.*.numeric' => 'The value must be numeric.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $settings = $this->input('settings', []);
            if (! is_array($settings)) {
                return;
            }

            if (isset($settings['customer_email_verification']) && $settings['customer_email_verification'] === 'mandatory') {
                $mailer = trim((string) ($settings['mail_mailer'] ?? setting('mail_mailer', 'smtp')));
                $host = trim((string) ($settings['mail_host'] ?? setting('mail_host', '')));
                $port = trim((string) ($settings['mail_port'] ?? setting('mail_port', '')));
                $username = trim((string) ($settings['mail_username'] ?? setting('mail_username', '')));
                $password = trim((string) ($settings['mail_password'] ?? setting('mail_password', '')));
                $fromAddress = trim((string) ($settings['mail_from_address'] ?? setting('mail_from_address', '')));

                $missing = [];
                if ($mailer === 'log' || $mailer === 'null') {
                    $missing[] = 'Mail Driver (must be SMTP)';
                }
                if ($host === '') {
                    $missing[] = 'SMTP Host';
                }
                if ($port === '') {
                    $missing[] = 'SMTP Port';
                }
                if ($username === '') {
                    $missing[] = 'SMTP Username';
                }
                if ($password === '') {
                    $missing[] = 'SMTP Password';
                }
                if ($fromAddress === '') {
                    $missing[] = 'Sender Email (From Address)';
                }

                if (! empty($missing)) {
                    $validator->errors()->add(
                        'settings.customer_email_verification',
                        'Customer email verification cannot be set to mandatory without configured SMTP credentials. Missing: ' . implode(', ', $missing) . '.'
                    );
                }
            }
        });
    }

    /**
     * @return array<int, string>
     */
    private function rulesForType(string $type): array
    {
        return match ($type) {
            'boolean' => ['required', 'boolean'],
            'integer' => ['nullable', 'integer'],
            'float', 'decimal' => ['nullable', 'numeric'],
            'json' => ['nullable', 'json'],
            'text' => ['nullable', 'string', 'max:5000'],
            default => ['nullable', 'string', 'max:1000'],
        };
    }

    /**
     * @return array<int, string>
     */
    private function fileRules(Setting $setting): array
    {
        $maxSize = (int) data_get(
            $setting->properties,
            'max_size',
            2048
        );

        $mimes = match ($setting->key) {
            'favicon' => 'ico,png,svg',
            default => 'jpg,jpeg,png,webp,svg',
        };

        return [
            'nullable',
            'file',
            "mimes:{$mimes}",
            "max:{$maxSize}",
        ];
    }
}