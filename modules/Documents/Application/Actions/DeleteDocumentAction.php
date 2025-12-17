<?php

declare(strict_types=1);

namespace Modules\Documents\Application\Actions;

use Illuminate\Support\Facades\Storage;
use Modules\Documents\Domain\Entities\Document;

class DeleteDocumentAction
{
    public function execute(Document $document): void
    {
        Storage::disk($document->disk)->delete($document->path);
        $document->delete();
    }
}
