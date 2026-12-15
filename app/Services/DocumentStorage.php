<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentStorage
{
    /** Allowed mime extensions for HRMS documents. */
    public const ALLOWED = [
        'pdf',
        'doc',
        'docx',
        'jpg',
        'jpeg',
        'png',
        'xls',
        'xlsx',
        'zip',
    ];

    public const MAX_BYTES = 10 * 1024 * 1024; // 10 MB

    /**
     * Store an uploaded file on the private disk and return the stored path.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        abort_unless(in_array($ext, self::ALLOWED, true), 422, 'File type not allowed.');
        abort_if($file->getSize() > self::MAX_BYTES, 422, 'File exceeds 10 MB.');

        $name = Str::uuid()->toString() . '.' . $ext;
        return $file->storeAs($folder, $name, 'private');
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk('private')->exists($path)) {
            Storage::disk('private')->delete($path);
        }
    }
}
