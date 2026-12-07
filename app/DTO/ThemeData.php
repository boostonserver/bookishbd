<?php

namespace App\DTO;

use App\Models\Theme;

readonly class ThemeData
{
    public function __construct(
        public string $logo,
        public string $favicon,
        public string $primary,
        public string $secondary,
        public string $font,
        public string $layout,
        public array $settings,
    ) {}

    public static function fromModel(Theme $theme): self
    {
        $settings = $theme->settings;

        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?? [];
        }

        $settings ??= [];

        return new self(
            logo: $settings['logo'] ?? '',
            favicon: $settings['favicon'] ?? '',
            primary: $settings['primary'] ?? '#000000',
            secondary: $settings['secondary'] ?? '#ffffff',
            font: $settings['font'] ?? 'Inter',
            layout: $settings['layout'] ?? 'default',
            settings: $settings,
        );
    }

    public function toArray(): array
    {
        return [
            'logo' => $this->logo,
            'favicon' => $this->favicon,
            'primary' => $this->primary,
            'secondary' => $this->secondary,
            'font' => $this->font,
            'layout' => $this->layout,
            'settings' => $this->settings,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            logo: $data['logo'] ?? '',
            favicon: $data['favicon'] ?? '',
            primary: $data['primary'] ?? '#000000',
            secondary: $data['secondary'] ?? '#ffffff',
            font: $data['font'] ?? 'Inter',
            layout: $data['layout'] ?? 'default',
            settings: $data['settings'] ?? [],
        );
    }
}
