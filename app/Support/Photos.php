<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Where animal photos live.
 *
 * Locally (Sail) photos go on the "public" disk and the database stores a relative path.
 * On Vercel the filesystem is read-only, so photos go to Vercel Blob and the database
 * stores the full public URL. Request shapes mirror the official @vercel/blob SDK (API v13).
 */
class Photos
{
    private const API = 'https://vercel.com/api/blob';

    private const API_VERSION = '13';

    public static function usesBlob(): bool
    {
        return config('tailmates.photos') === 'blob';
    }

    public static function storeUpload(UploadedFile $file): string
    {
        $name = 'animals/'.Str::random(24).'.'.($file->extension() ?: 'jpg');

        return self::put($name, $file->get(), $file->getMimeType() ?: 'image/jpeg');
    }

    /** @return string relative path (public disk) or absolute URL (blob) */
    public static function put(string $pathname, string $contents, string $contentType = 'image/jpeg'): string
    {
        if (! self::usesBlob()) {
            Storage::disk('public')->put($pathname, $contents);

            return $pathname;
        }

        $response = Http::withHeaders(self::headers() + [
            'x-vercel-blob-access' => 'public',
            'x-content-type' => $contentType,
            'x-add-random-suffix' => '1',
        ])->withBody($contents, $contentType)
            ->put(self::API.'/?'.http_build_query(['pathname' => $pathname]));

        if (! $response->successful() || ! $response->json('url')) {
            throw new RuntimeException('Photo upload to Vercel Blob failed: HTTP '.$response->status());
        }

        return $response->json('url');
    }

    public static function delete(?string $stored): void
    {
        if (! $stored) {
            return;
        }

        if (str_starts_with($stored, 'https://')) {
            if (self::usesBlob()) {
                Http::withHeaders(self::headers())->post(self::API.'/delete', ['urls' => [$stored]]);
            }

            return;
        }

        Storage::disk('public')->delete($stored);
    }

    public static function url(?string $stored): ?string
    {
        if (! $stored) {
            return null;
        }

        return str_starts_with($stored, 'https://') ? $stored : Storage::disk('public')->url($stored);
    }

    private static function headers(): array
    {
        $token = (string) config('tailmates.blob_token');
        if ($token === '') {
            throw new RuntimeException('BLOB_READ_WRITE_TOKEN is not set.');
        }
        // Token format: vercel_blob_rw_<storeId>_<secret>
        $storeId = explode('_', $token)[3] ?? '';

        return [
            'authorization' => 'Bearer '.$token,
            'x-api-version' => self::API_VERSION,
            'x-vercel-blob-store-id' => $storeId,
        ];
    }
}
