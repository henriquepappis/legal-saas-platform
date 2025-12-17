<?php

declare(strict_types=1);

namespace Modules\Documents\Application\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Documents\Domain\Entities\Document;

class CreateDocumentAction
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function execute(int $tenantId, UploadedFile $file, array $attributes, string $disk = 'local'): Document
    {
        $path = Storage::disk($disk)->putFile("documents/{$tenantId}", $file);

        return Document::create([
            'tenant_id' => $tenantId,
            'case_id' => $attributes['case_id'] ?? null,
            'title' => $attributes['title'] ?? null,
            'description' => $attributes['description'] ?? null,
            'disk' => $disk,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => $file->getSize() ?: 0,
        ]);
    }
}
