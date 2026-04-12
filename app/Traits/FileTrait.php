<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\File\File as SymfonyFile;

trait FileTrait
{
    /**
     * Store an uploaded file on the default disk under $path; uses public visibility.
     *
     * @return string|false path relative to disk, or false on failure
     */
    public function upload(UploadedFile|SymfonyFile|string $file, string $path): string|false
    {
        return Storage::putFile($path, $file, 'public');
    }

    /**
     * @param  list<string>|string  $paths
     */
    public function delete(array|string $paths): bool
    {
        return Storage::delete($paths);
    }

    public function exists(string $path): bool
    {
        return Storage::exists($path);
    }

    /**
     * Write raw contents to $path with public visibility.
     */
    public function storeFile(string $path, mixed $contents): bool
    {
        return Storage::put($path, $contents, ['visibility' => 'public']);
    }

    /**
     * Decode a data-URI base64 image (e.g. data:image/png;base64,...) and store it.
     *
     * @throws InvalidArgumentException
     */
    public function saveBase64Image(string $base64Image, string $path): string
    {
        $base64Image = trim($base64Image);

        if (! preg_match('/^data:(image\/[\w.+-]+);base64,(.+)$/s', $base64Image, $matches)) {
            throw new InvalidArgumentException('Invalid base64 image data URI.');
        }

        $mime = strtolower($matches[1]);
        $payload = str_replace(' ', '+', $matches[2]);
        $binary = base64_decode($payload, true);

        if ($binary === false) {
            throw new InvalidArgumentException('Invalid base64 payload.');
        }

        $extension = match ($mime) {
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => 'bin',
        };

        $filePath = rtrim($path, '/').'/'.time().'_'.Str::random(4).'.'.$extension;
        Storage::put($filePath, $binary, ['visibility' => 'public']);

        return $filePath;
    }

    /**
     * @return array{link: string|null, file_name: string|null}
     */
    public function saveVideo(?UploadedFile $file, string $path, bool $nameOriginal = true): array
    {
        if ($file === null || ! $file->isValid()) {
            return [
                'link' => null,
                'file_name' => null,
            ];
        }

        $fileName = time().'_'.Str::random(4).'_'.$file->getClientOriginalName();
        $filePath = rtrim($path, '/').'/'.$fileName;

        Storage::put($filePath, $file->get(), ['visibility' => 'public']);

        return [
            'link' => $filePath,
            'file_name' => $nameOriginal ? $file->getClientOriginalName() : $fileName,
        ];
    }
}
