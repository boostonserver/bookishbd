<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\Media\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $filters = [
            'search' => $request->query('search'),
            'date' => $request->query('date'),
            'mime_type' => $request->query('mime_type', 'image'),
        ];

        $perPage = (int) $request->query('per_page', 40);
        $mediaItems = $this->mediaService->paginate($filters, $perPage);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $mediaItems->items(),
                'current_page' => $mediaItems->currentPage(),
                'has_more' => $mediaItems->hasMorePages(),
                'next_page_url' => $mediaItems->nextPageUrl(),
                'total' => $mediaItems->total(),
            ]);
        }

        return view('admin::media.index', [
            'mediaItems' => $mediaItems,
            'filters' => $filters,
            'distinctDates' => $this->mediaService->distinctDates(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        // 1. Check for PHP upload errors before Laravel validator
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $files = $request->file('files');
            $uploadedFiles = is_array($files) ? $files : [$files];
        } elseif ($request->hasFile('file')) {
            $uploadedFiles = [$request->file('file')];
        } elseif (!empty($_FILES['files']['error']) || !empty($_FILES['file']['error'])) {
            $errorCodes = (array) ($_FILES['files']['error'] ?? $_FILES['file']['error']);
            foreach ($errorCodes as $err) {
                if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                    $maxUpload = ini_get('upload_max_filesize') ?: '2M';
                    return response()->json([
                        'success' => false,
                        'message' => "ফাইলের সাইজ সার্ভারের নির্ধারিত সীমা ({$maxUpload}) অতিক্রম করেছে। অনুগ্রহ করে কম সাইজের ইমেজ আপলোড করুন অথবা WebP ফরম্যাট ব্যবহার করুন।",
                    ], 422);
                }
            }
        }

        if (empty($uploadedFiles)) {
            return response()->json([
                'success' => false,
                'message' => 'কোনো ফাইল পাওয়া যায়নি। অনুগ্রহ করে একটি ইমেজ ফাইল নির্বাচন করুন।',
            ], 422);
        }

        // Check if any file failed at PHP level
        foreach ($uploadedFiles as $file) {
            if ($file && !$file->isValid()) {
                $err = $file->getError();
                $maxUpload = ini_get('upload_max_filesize') ?: '2M';
                $msg = match ($err) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "ফাইলের সাইজ সার্ভারের নির্ধারিত সীমা ({$maxUpload}) অতিক্রম করেছে। অনুগ্রহ করে {$maxUpload}-এর চেয়ে ছোট সাইজের ফাইল দিন।",
                    UPLOAD_ERR_PARTIAL => 'ফাইলটি সম্পূর্ণ আপলোড হতে পারেনি। অনুগ্রহ করে আবার চেষ্টা করুন।',
                    UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'সার্ভার টেম্পোরারি ফোল্ডারে ফাইল লিখতে পারেনি।',
                    default => 'ফাইল আপলোড ব্যর্থ হয়েছে (Error code: ' . $err . ')।',
                };
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                ], 422);
            }
        }

        $request->validate([
            'files' => ['nullable', 'array'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,svg,avif,pdf', 'max:20480'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,avif,pdf', 'max:20480'],
        ]);

        try {
            $createdMedia = [];
            foreach ($uploadedFiles as $file) {
                if ($file && $file->isValid()) {
                    $createdMedia[] = $this->mediaService->storeUploadedFile($file);
                }
            }

            if (empty($createdMedia)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File validation failed or invalid file received.',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => count($createdMedia) . ' file(s) uploaded successfully.',
                'media' => $createdMedia,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Media|string|int $media): JsonResponse
    {
        if (!$media instanceof Media) {
            $media = Media::query()->findOrFail($media);
        }

        return response()->json([
            'success' => true,
            'media' => $media,
        ]);
    }

    public function update(Request $request, Media|string|int $media): JsonResponse
    {
        if (!$media instanceof Media) {
            $media = Media::query()->findOrFail($media);
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $updated = $this->mediaService->update($media, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Attachment details updated successfully.',
            'media' => $updated,
        ]);
    }

    public function destroy(Media|string|int $media): JsonResponse|RedirectResponse
    {
        if (!$media instanceof Media) {
            $media = Media::query()->findOrFail($media);
        }

        $this->mediaService->delete($media);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Media item deleted permanently.',
            ]);
        }

        return back()->with('success', 'Media item deleted permanently.');
    }
}
