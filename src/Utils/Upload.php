<?php
/**
 * Upload Helper
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Utils;

class Upload
{
    /**
     * Save uploaded file
     */
    public static function saveFile($file, $directory = 'reports/')
    {
        // Validate file
        $validation = Security::validateFile($file);
        if (!$validation['success']) {
            return $validation;
        }

        // Generate unique filename
        $filename = Helper::generateUniqueFilename($file['name']);
        $uploadPath = UPLOADS_PATH . '/' . $directory;
        
        // Create directory if not exists
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $filePath = $uploadPath . $filename;

        // Move file
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $filePath,
                'url' => UPLOADS_URL . '/' . $directory . $filename
            ];
        }

        return ['success' => false, 'message' => 'Gagal mengunggah file'];
    }

    /**
     * Delete file
     */
    public static function deleteFile($filename, $directory = 'reports/')
    {
        $filePath = UPLOADS_PATH . '/' . $directory . $filename;
        
        if (file_exists($filePath)) {
            return unlink($filePath);
        }

        return false;
    }

    /**
     * Get file path
     */
    public static function getFilePath($filename, $directory = 'reports/')
    {
        return UPLOADS_PATH . '/' . $directory . $filename;
    }

    /**
     * Get file URL
     */
    public static function getFileURL($filename, $directory = 'reports/')
    {
        return UPLOADS_URL . '/' . $directory . $filename;
    }
}
