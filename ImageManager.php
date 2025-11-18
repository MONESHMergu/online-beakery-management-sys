<?php
class ImageManager {
    /**
     * Handles file uploads.
     *
     * @param array $file The $_FILES['image'] array.
     * @param string $upload_dir The directory to upload to (e.g., 'images/products/').
     * @return string|null The path to the uploaded file or null on failure.
     */
    public static function uploadImage(array $file, string $upload_dir): ?string
    {
        try {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                // Don't throw for no file uploaded, just return null.
                if ($file['error'] === UPLOAD_ERR_NO_FILE) {
                    return null;
                }
                throw new RuntimeException('Invalid file upload. Error code: ' . $file['error']);
            }

            $file_info = new finfo(FILEINFO_MIME_TYPE);
            $mime_type = $file_info->buffer(file_get_contents($file['tmp_name']));
            $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];

            if (!in_array($mime_type, $allowed_mime_types)) {
                throw new RuntimeException('Invalid image format. Only JPG, PNG, GIF, WEBP, and AVIF are allowed.');
            }

            // Ensure the upload directory exists.
            if (!is_dir($upload_dir) && !mkdir($upload_dir, 0777, true)) {
                 throw new RuntimeException('Failed to create upload directory.');
            }

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename = uniqid('prod_', true) . '.' . $extension;
            $destination = $upload_dir . $new_filename;

            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                throw new RuntimeException('Failed to move uploaded file.');
            }
            
            // Return the path relative to the project root.
            return str_replace('../', '', $destination);

        } catch (RuntimeException $e) {
            // Log the error message to the server's error log.
            error_log('Image upload failed: ' . $e->getMessage());
            // Store a user-friendly error message in the session.
            $_SESSION['error'] = 'Image upload failed. Please ensure the file is a valid image and try again.';
            return null;
        }
    }

    /**
     * Deletes an image file from the server.
     *
     * @param string $relative_path The path to the file relative to the project root.
     * @param string $base_dir The base directory from where the path is relative (usually '../' from admin).
     * @return bool True on success, false on failure.
     */
    public static function deleteImage(string $relative_path, string $base_dir = ''): bool
    {
        if (empty($relative_path)) {
            return false;
        }

        $full_path = $base_dir . $relative_path;

        // Security check: ensure the path is within the project directory.
        // This is a basic check. A more robust implementation might be needed.
        if (strpos(realpath($full_path), realpath($base_dir)) !== 0) {
            error_log('Attempted to delete a file outside of the project directory.');
            return false;
        }
        
        if (file_exists($full_path)) {
            if (unlink($full_path)) {
                return true;
            } else {
                error_log("Failed to delete image: {$full_path}");
                return false;
            }
        }
        // File doesn't exist, which is a success in this context.
        return true; 
    }
} 