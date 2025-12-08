<?php
namespace Chat\app\DTO;

class EditProfileDTO{
    // Keep properties untyped so they are safe when not provided
    public $file = null;
    public $email = '';

    public function __construct(array $dataIn = []){
        $rawFile = $dataIn['file'] ?? null;
        if ($rawFile !== null) {
            $this->file = $this->normalizeFile($rawFile);
        } else {
            $this->file = null;
        }
        $this->email = $dataIn['email'] ?? '';
    }

    /**
     * Normalize a file input into an array with keys similar to PHP's $_FILES entry.
     * Supports:
     *  - arrays (returned unchanged)
     *  - data:...;base64,... strings (decoded to temp file)
     *  - server-side file paths (copied to temp file)
     *  - plain filename strings (converted to array with error UPLOAD_ERR_NO_FILE)
     *
     * Returns null when normalization fails.
     */
    private function normalizeFile($file)
    {
        if (is_array($file)) {
            return $file;
        }

        if (!is_string($file)) {
            return null;
        }

        $file = trim($file);

        // data URI (base64)
        if (preg_match('#^data:(.*?);base64,(.*)$#s', $file, $m)) {
            $mime = $m[1] ?: 'application/octet-stream';
            $data = base64_decode($m[2]);
            if ($data === false) {
                return null;
            }
            $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('upload_', true);
            if (file_put_contents($tmp, $data) === false) {
                return null;
            }
            $ext = '';
            if (strpos($mime, '/') !== false) {
                $parts = explode('/', $mime);
                $ext = $parts[1] ?? '';
            }
            $name = 'upload' . ($ext ? '.' . $ext : '');
            return [
                'name' => $name,
                'type' => $mime,
                'tmp_name' => $tmp,
                'error' => 0,
                'size' => filesize($tmp),
            ];
        }

        // server-side path
        if (is_file($file)) {
            $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('upload_', true) . '_' . basename($file);
            if (!@copy($file, $tmp)) {
                return null;
            }
            $finfo = false;
            $type = '';
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo) {
                    $type = finfo_file($finfo, $tmp) ?: '';
                    finfo_close($finfo);
                }
            }
            return [
                'name' => basename($file),
                'type' => $type ?: 'application/octet-stream',
                'tmp_name' => $tmp,
                'error' => 0,
                'size' => filesize($tmp),
            ];
        }

        // plain filename (no tmp file) — mark as no-file
        return [
            'name' => basename($file),
            'type' => '',
            'tmp_name' => null,
            'error' => 4, // UPLOAD_ERR_NO_FILE
            'size' => 0,
        ];
    }
}