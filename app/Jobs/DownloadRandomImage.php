<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadRandomImage implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public Model $model,
        public string $directory,
        public string $column = 'image'
    ) {}

    public function handle(): void
    {
        if ($this->model->{$this->column}) {// al so want dyamic image column
            return;
        }

        $image = $this->downloadImage();

        if ($image) {
            $this->model->update([
                $this->column => $image,
            ]);
        }
    }

    private function downloadImage(): ?string
    {
        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Laravel',
                ])
                ->get('https://picsum.photos/800');

            if (! $response->successful()) {
                return null;
            }

            $extension = match ($response->header('Content-Type')) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
                default => 'jpg',
            };

            $filename = $this->directory.'/'.Str::uuid().'.'.$extension;

            Storage::disk('public')
                ->put($filename, $response->body());

            return $filename;

        } catch (\Throwable $e) {

            report($e);

            return null;
        }
    }
}
