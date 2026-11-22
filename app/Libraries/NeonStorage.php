<?php

namespace App\Libraries;

use Aws\S3\S3Client;
use CodeIgniter\HTTP\Files\UploadedFile;
use Throwable;

/**
 * Persistent uploads for Vercel, with local-file fallback for XAMPP.
 */
class NeonStorage
{
    private static function client(): ?S3Client
    {
        $endpoint = trim((string) env('AWS_ENDPOINT_URL_S3'));
        $key      = trim((string) env('AWS_ACCESS_KEY_ID'));
        $secret   = trim((string) env('AWS_SECRET_ACCESS_KEY'));
        $region   = trim((string) env('AWS_REGION'));

        if ($endpoint === '' || $key === '' || $secret === '' || $region === '') {
            return null;
        }

        return new S3Client([
            'version'                 => 'latest',
            'region'                  => $region,
            'endpoint'                => $endpoint,
            'credentials'             => ['key' => $key, 'secret' => $secret],
            'use_path_style_endpoint' => true,
        ]);
    }

    public static function isConfigured(): bool
    {
        return self::client() !== null;
    }

    public static function storeUpload(UploadedFile $file, string $bucketEnv, string $localDirectory, string $key): bool
    {
        try {
            $client = self::client();
            if ($client === null) {
                return $file->move($localDirectory, basename($key));
            }

            $bucket = trim((string) env($bucketEnv));
            if ($bucket === '') {
                log_message('error', 'Missing Neon Object Storage bucket setting: ' . $bucketEnv);
                return false;
            }

            $client->putObject([
                'Bucket'      => $bucket,
                'Key'         => $key,
                'Body'        => fopen($file->getTempName(), 'rb'),
                'ContentType' => $file->getMimeType(),
                'CacheControl'=> $bucketEnv === 'NEON_BUCKET_CATALOG' ? 'public, max-age=86400' : 'no-store',
            ]);

            return true;
        } catch (Throwable $exception) {
            log_message('error', 'Neon Object Storage upload failed: {message}', ['message' => $exception->getMessage()]);
            return false;
        }
    }

    public static function delete(string $bucketEnv, string $key, string $localPath): void
    {
        try {
            $client = self::client();
            if ($client !== null) {
                $bucket = trim((string) env($bucketEnv));
                if ($bucket !== '') {
                    $client->deleteObject(['Bucket' => $bucket, 'Key' => basename($key)]);
                }
                return;
            }

            if (is_file($localPath)) {
                unlink($localPath);
            }
        } catch (Throwable $exception) {
            log_message('error', 'Neon Object Storage delete failed: {message}', ['message' => $exception->getMessage()]);
        }
    }

    public static function productImageUrl(string $filename): string
    {
        $filename = basename($filename);
        $localPath = FCPATH . 'assets/images/' . $filename;
        if (is_file($localPath)) {
            return base_url('assets/images/' . rawurlencode($filename));
        }

        return self::publicUrl('NEON_BUCKET_CATALOG', $filename) ?? base_url('assets/images/' . rawurlencode($filename));
    }

    public static function publicUrl(string $bucketEnv, string $key): ?string
    {
        $client = self::client();
        $bucket = trim((string) env($bucketEnv));
        $endpoint = rtrim(trim((string) env('AWS_ENDPOINT_URL_S3')), '/');
        if ($client === null || $bucket === '' || $endpoint === '') {
            return null;
        }

        return $endpoint . '/' . rawurlencode($bucket) . '/' . implode('/', array_map('rawurlencode', explode('/', ltrim($key, '/'))));
    }

    public static function privateDownloadUrl(string $filename): ?string
    {
        try {
            $client = self::client();
            $bucket = trim((string) env('NEON_BUCKET_RECEIPTS'));
            if ($client === null || $bucket === '') {
                return null;
            }

            $command = $client->getCommand('GetObject', ['Bucket' => $bucket, 'Key' => basename($filename)]);
            return (string) $client->createPresignedRequest($command, '+5 minutes')->getUri();
        } catch (Throwable $exception) {
            log_message('error', 'Neon Object Storage download signing failed: {message}', ['message' => $exception->getMessage()]);
            return null;
        }
    }
}
