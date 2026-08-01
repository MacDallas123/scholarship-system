<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use App\Models\Document;
use Illuminate\Support\Facades\Log;

class FileUploadService
{
    protected $allowedTypes = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
        'jpeg' => 'image/jpeg'
    ];

    protected $maxSize = 5242880; // 5MB

    public function uploadDocument(UploadedFile $file, $path, $userId)
    {
        try {
            $this->validateFile($file);

            $filename = $this->generateFilename($file);
            $fullPath = $path . '/' . $filename;

            Storage::disk('public')->putFileAs($path, $file, $filename);

            return $fullPath;

        } catch (\Exception $e) {
            Log::error('File upload failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function validateFile(UploadedFile $file)
    {
        if ($file->getSize() > $this->maxSize) {
            throw new \Exception('File size exceeds maximum allowed size of 5MB.');
        }

        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, $this->allowedTypes)) {
            throw new \Exception('File type not allowed. Allowed types: ' . implode(', ', array_keys($this->allowedTypes)));
        }

        return true;
    }

    public function generateFilename(UploadedFile $file)
    {
        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(32) . '.' . $extension;

        return $filename;
    }

    public function deleteFile($path)
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('File deletion failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getFileUrl($path)
    {
        return asset('storage/' . $path);
    }

    public function getFileSize($path)
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->size($path);
        }
        return 0;
    }

    public function getFileMimeType($path)
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->mimeType($path);
        }
        return null;
    }

    public function validateDocument(Document $document)
    {
        $path = $document->path;
        
        if (!Storage::disk('public')->exists($path)) {
            return false;
        }

        $size = $this->getFileSize($path);
        $mimeType = $this->getFileMimeType($path);

        return [
            'exists' => true,
            'size' => $size,
            'mime_type' => $mimeType,
            'size_formatted' => $this->formatSize($size)
        ];
    }

    protected function formatSize($size)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        return round($size, 2) . ' ' . $units[$i];
    }

    public function getMaxSize()
    {
        return $this->maxSize;
    }

    public function getAllowedTypes()
    {
        return array_keys($this->allowedTypes);
    }

    public function getAllowedMimeTypes()
    {
        return array_values($this->allowedTypes);
    }
}