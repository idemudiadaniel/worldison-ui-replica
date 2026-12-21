<?php

class ImageService
{
    private const THUMBNAIL_DIRECTORY = 'assets/uploads/thumbnails';
    private const DEFAULT_THUMBNAIL = 'assets/uploads/thumbnails/default-thumbnail.jpg';

    /**
     * Resolve a course thumbnail.
     */
    public static function thumbnail(?string $filename): string
    {
        // Empty database value
        if (empty(trim((string) $filename))) {
            return '../' . self::DEFAULT_THUMBNAIL;
        }

        $filename = trim($filename);

        // Allow external image URLs
        if (filter_var($filename, FILTER_VALIDATE_URL)) {
            return $filename;
        }

        /*
         * If the database already contains the full thumbnail path,
         * remove the directory portion and keep only the filename.
         *
         * Examples:
         * assets/uploads/thumbnails/course.jpg
         * uploads/thumbnails/course.jpg
         * ../assets/uploads/thumbnails/course.jpg
         */
        $filename = basename($filename);

        // Physical file location
        $fullPath = BASE_PATH . '/' .
            self::THUMBNAIL_DIRECTORY . '/' .
            $filename;

        // File doesn't exist
        if (!is_file($fullPath)) {
            return '../' . self::DEFAULT_THUMBNAIL;
        }

        // Browser path from /admin/
        return '../' .
            self::THUMBNAIL_DIRECTORY . '/' .
            rawurlencode($filename);
    }
}