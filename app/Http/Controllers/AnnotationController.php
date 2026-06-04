<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnotationController extends Controller
{
    /**
     * List all images from train and valid folders
     */
    public function listImages()
    {
        $trainDir = base_path('yolo-server/dataset/images/train');
        $valDir = base_path('yolo-server/dataset/images/val');
        $validDir = base_path('yolo-server/dataset/images/valid');
        
        $images = [];
        
        // Get images from train folder
        if (is_dir($trainDir)) {
            $trainImages = $this->getImagesFromFolder($trainDir, 'train');
            $images = array_merge($images, $trainImages);
        }

        // Get images from val folder (YOLO standard)
        if (is_dir($valDir)) {
            $valImages = $this->getImagesFromFolder($valDir, 'val');
            $images = array_merge($images, $valImages);
        }
        
        // Get images from legacy valid folder
        if (is_dir($validDir)) {
            $validImages = $this->getImagesFromFolder($validDir, 'valid');
            $images = array_merge($images, $validImages);
        }
        
        return response()->json([
            'images' => $images,
            'total' => count($images)
        ]);
    }

    /**
     * Get labels for a specific image
     */
    public function getLabels($folder, $filename)
    {
        try {
            // Normalize folder alias for backward compatibility
            $folder = $folder === 'valid' ? 'val' : $folder;

            // Security: prevent path traversal
            $filename = basename($filename);
            if (strpos($filename, '..') !== false) {
                return response()->json(['success' => false, 'message' => 'Invalid filename'], 400);
            }
            
            $labelDir = base_path('yolo-server/dataset/labels/' . $folder);
            $labelFile = pathinfo($filename, PATHINFO_FILENAME) . '.txt';
            $labelPath = $labelDir . '/' . $labelFile;
            
            $labels = [];
            
            if (file_exists($labelPath)) {
                $lines = file($labelPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $parts = explode(' ', trim($line));
                    if (count($parts) >= 5) {
                        $labels[] = [
                            'class_id' => (int)$parts[0],
                            'x_center' => (float)$parts[1],
                            'y_center' => (float)$parts[2],
                            'width' => (float)$parts[3],
                            'height' => (float)$parts[4]
                        ];
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'labels' => $labels,
                'folder' => $folder,
                'filename' => $filename
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get image file from yolo-server/dataset/images
     */
    public function getImage($folder, $filename)
    {
        try {
            // Security: prevent path traversal
            $filename = basename($filename);
            if (strpos($filename, '..') !== false) {
                return response()->json(['success' => false, 'message' => 'Invalid filename'], 400);
            }
            
            // Normalize folder alias for backward compatibility
            $folder = $folder === 'valid' ? 'val' : $folder;

            $imagePath = base_path('yolo-server/dataset/images/' . $folder . '/' . $filename);
            
            if (!file_exists($imagePath)) {
                return response()->json(['error' => 'Image not found'], 404);
            }
            
            // Get MIME type
            $mimeType = mime_content_type($imagePath);

            // Important: clear buffered output (BOM/newline/debug echoes) so binary image is not corrupted.
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            
            return response()->file($imagePath, [
                'Content-Type' => $mimeType
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Get images from a specific folder
     */
    private function getImagesFromFolder($dir, $folder)
    {
        $images = [];
        $labelDir = base_path('yolo-server/dataset/labels/' . $folder);
        
        if (!is_dir($dir)) {
            return $images;
        }
        
        $files = scandir($dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..' && !str_starts_with($file, '.')) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $labelFile = pathinfo($file, PATHINFO_FILENAME) . '.txt';
                    $labelPath = $labelDir . '/' . $labelFile;
                    $isLabeled = file_exists($labelPath);
                    
                    $images[] = [
                        'id' => md5($folder . '/' . $file),
                        'filename' => $file,
                        'path' => '/api/annotation/image/' . $folder . '/' . rawurlencode($file),
                        'folder' => $folder,
                        'is_labeled' => $isLabeled,
                        'label' => $isLabeled ? $labelFile : null
                    ];
                }
            }
        }
        
        return $images;
    }
}
