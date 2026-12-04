<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentService
{
    public const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];
    public const MAX_SIZE_KB = 5120;

    public function storeUploadedFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $randomName = Str::random(40).'.'.$ext;
        $path = $file->storeAs('documents', $randomName, 'local');

        return [
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_type' => $ext,
            'file_size' => $file->getSize(),
        ];
    }

    public function createDocument(array $data, UploadedFile $file, User $actor): Document
    {
        $meta = $this->storeUploadedFile($file);

        $document = Document::create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'title_en' => $data['title_en'] ?? null,
            'description' => $data['description'] ?? null,
            'description_en' => $data['description_en'] ?? null,
            'requirements' => $data['requirements'] ?? null,
            'requirements_en' => $data['requirements_en'] ?? null,
            'file_path' => $meta['file_path'],
            'original_filename' => $meta['original_filename'],
            'file_type' => $meta['file_type'],
            'file_size' => $meta['file_size'],
            'version' => $data['version'] ?? '1.0',
            'order' => (int) ($data['order'] ?? 0),
            'is_active' => (bool) ($data['is_active'] ?? true),
            'uploaded_by' => $actor->id,
            'published_at' => now(),
        ]);

        ActivityLog::record('document.created', $document, [
            'title' => $document->title,
            'version' => $document->version,
        ], $actor->id);

        return $document;
    }

    public function updateDocument(Document $document, array $data, ?UploadedFile $newFile, User $actor): Document
    {
        $payload = [
            'category_id' => $data['category_id'] ?? $document->category_id,
            'title' => $data['title'] ?? $document->title,
            'title_en' => $data['title_en'] ?? $document->title_en,
            'description' => $data['description'] ?? $document->description,
            'description_en' => $data['description_en'] ?? $document->description_en,
            'requirements' => $data['requirements'] ?? $document->requirements,
            'requirements_en' => $data['requirements_en'] ?? $document->requirements_en,
            'version' => $data['version'] ?? $document->version,
            'order' => isset($data['order']) ? (int) $data['order'] : $document->order,
            'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : $document->is_active,
        ];

        if ($newFile) {
            if ($document->file_path && Storage::disk('local')->exists($document->file_path)) {
                Storage::disk('local')->delete($document->file_path);
            }
            $meta = $this->storeUploadedFile($newFile);
            $payload = array_merge($payload, $meta, [
                'uploaded_by' => $actor->id,
                'published_at' => now(),
            ]);
        }

        $document->update($payload);

        ActivityLog::record('document.updated', $document, [
            'title' => $document->title,
            'version' => $document->version,
            'file_replaced' => (bool) $newFile,
        ], $actor->id);

        return $document->fresh();
    }

    public function download(Document $document): StreamedResponse
    {
        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        $document->increment('download_count');

        $downloadName = Str::slug($document->title).'-v'.$document->version.'.'.$document->file_type;

        return Storage::disk('local')->download($document->file_path, $downloadName, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}

