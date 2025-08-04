<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SupabaseStorageService
{
    protected $supabaseUrl;
    protected $supabaseKey;
    protected $bucket;
    protected $isConfigured;

    public function __construct()
    {
        $this->isConfigured = $this->checkConfiguration();
        
        if ($this->isConfigured) {
            $this->supabaseUrl = env('SUPABASE_STORAGE_URL');
            $this->supabaseKey = env('SUPABASE_STORAGE_KEY');
            $this->bucket = env('SUPABASE_STORAGE_BUCKET');
        }
    }

    /**
     * Check if Supabase is properly configured
     */
    public function isConfigured(): bool
    {
        return $this->isConfigured;
    }

    /**
     * Get configuration status
     */
    public function getConfigurationStatus(): array
    {
        return [
            'url' => !empty(env('SUPABASE_STORAGE_URL')) ? 'SET' : 'NOT SET',
            'key' => !empty(env('SUPABASE_STORAGE_KEY')) ? 'SET' : 'NOT SET',
            'bucket' => !empty(env('SUPABASE_STORAGE_BUCKET')) ? 'SET' : 'NOT SET',
            'is_configured' => $this->isConfigured
        ];
    }

    /**
     * Check if all required environment variables are set
     */
    private function checkConfiguration(): bool
    {
        $required = [
            'SUPABASE_STORAGE_URL',
            'SUPABASE_STORAGE_KEY',
            'SUPABASE_STORAGE_BUCKET'
        ];

        foreach ($required as $var) {
            if (empty(env($var))) {
                return false;
            }
        }

        return true;
    }

    /**
     * Upload a file using Supabase REST API
     */
    public function uploadFile($file, string $path): ?string
    {
        if (!$this->isConfigured) {
            throw new Exception('Supabase is not configured. Please check your environment variables.');
        }

        try {
            $filename = $this->generateUniqueFilename($file->getClientOriginalName());
            $fullPath = $path . '/' . $filename;
            
            // Upload using REST API with proper path structure
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
                'Content-Type' => 'application/json',
            ])->post($this->supabaseUrl . '/storage/v1/object/' . $this->bucket . '/' . $fullPath, [
                'file' => base64_encode($file->get()),
                'content-type' => $file->getMimeType()
            ]);

            if ($response->successful()) {
                return $this->getPublicUrl($fullPath);
            } else {
                throw new Exception('Upload failed: ' . $response->body());
            }
        } catch (Exception $e) {
            Log::error('Supabase upload failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Upload document with role-based path
     */
    public function uploadDocument($file, string $userRole, string $documentType = 'iso'): ?string
    {
        $path = $userRole; // superadmin, admin, or student
        
        return $this->uploadFile($file, $path);
    }

    /**
     * Download a file from Supabase storage
     */
    public function downloadFile(string $path)
    {
        if (!$this->isConfigured) {
            throw new Exception('Supabase is not configured.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
            ])->get($this->supabaseUrl . '/storage/v1/object/' . $this->bucket . '/' . $path);

            if ($response->successful()) {
                return $response->body();
            } else {
                throw new Exception('Download failed: ' . $response->body());
            }
        } catch (Exception $e) {
            Log::error('Supabase download failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete a file from Supabase storage
     */
    public function deleteFile(string $path): bool
    {
        if (!$this->isConfigured) {
            throw new Exception('Supabase is not configured.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
            ])->delete($this->supabaseUrl . '/storage/v1/object/' . $this->bucket . '/' . $path);

            return $response->successful();
        } catch (Exception $e) {
            Log::error('Supabase delete failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get public URL for a file
     */
    public function getPublicUrl(string $path): string
    {
        if (!$this->isConfigured) {
            throw new Exception('Supabase is not configured.');
        }

        return $this->supabaseUrl . '/storage/v1/object/public/' . $this->bucket . '/' . $path;
    }

    /**
     * Check if file exists
     */
    public function fileExists(string $path): bool
    {
        if (!$this->isConfigured) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
            ])->head($this->supabaseUrl . '/storage/v1/object/' . $this->bucket . '/' . $path);

            return $response->successful();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * List files in a directory
     */
    public function listFiles(string $path = ''): array
    {
        if (!$this->isConfigured) {
            return [];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
            ])->get($this->supabaseUrl . '/storage/v1/object/list/' . $this->bucket . '/' . $path);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }
        } catch (Exception $e) {
            Log::error('Supabase list files failed: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * List files by role
     */
    public function listFilesByRole(string $role): array
    {
        return $this->listFiles($role);
    }

    /**
     * Get folder structure
     */
    public function getFolderStructure(): array
    {
        $roles = ['superadmin', 'admin', 'student'];
        $structure = [];

        foreach ($roles as $role) {
            $structure[$role] = $this->listFilesByRole($role);
        }

        return $structure;
    }

    /**
     * Generate unique filename
     */
    private function generateUniqueFilename(string $originalName): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $name = pathinfo($originalName, PATHINFO_FILENAME);
        
        return $name . '_' . time() . '_' . uniqid() . '.' . $extension;
    }

    /**
     * Get file size
     */
    public function getFileSize(string $path): int
    {
        if (!$this->isConfigured) {
            return 0;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
            ])->head($this->supabaseUrl . '/storage/v1/object/' . $this->bucket . '/' . $path);

            if ($response->successful()) {
                return (int) $response->header('Content-Length', 0);
            }
        } catch (Exception $e) {
            return 0;
        }

        return 0;
    }

    /**
     * Get file metadata
     */
    public function getFileMetadata(string $path): array
    {
        if (!$this->isConfigured) {
            return [];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->supabaseKey,
            ])->head($this->supabaseUrl . '/storage/v1/object/' . $this->bucket . '/' . $path);

            if ($response->successful()) {
                return [
                    'size' => (int) $response->header('Content-Length', 0),
                    'last_modified' => $response->header('Last-Modified'),
                    'exists' => true
                ];
            }
        } catch (Exception $e) {
            return [];
        }

        return [];
    }

    /**
     * Get temporary URL (if supported)
     */
    public function getTemporaryUrl(string $path, int $expiration = 3600): ?string
    {
        // For REST API, we'll use the public URL
        return $this->getPublicUrl($path);
    }
} 