<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabelingController extends Controller
{
    public function index()
    {
        $trainDir = base_path('yolo-server/dataset/images/train');
        $labelDir = base_path('yolo-server/dataset/labels/train');
        
$images = [];
        $labeledImages = [];
        
        if (is_dir($trainDir)) {
            $files = scandir($trainDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && !str_starts_with($file, '.')) {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
$base_path = 'yolo-server/dataset/images/train/' . $file;
                        $labelFile = pathinfo($file, PATHINFO_FILENAME) . '.txt';
                        $labelPath = $labelDir . '/' . $labelFile;
                        
                        if (file_exists($labelPath)) {
                            $labeledImages[] = $base_path;
                        } else {
                            $images[] = $base_path;
                        }
                    }
                }
            }
        }
        
        return view('labeling', compact('images', 'labeledImages'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'images.*' => 'image| mimes:jpg,jpeg,png|max:5120'
        ]);

        $trainDir = base_path('yolo-server/dataset/images/train');
        if (!is_dir($trainDir)) mkdir($trainDir, 0755, true);

        $uploaded = 0;
        foreach ($request->file('images') as $image) {
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($trainDir, $filename);
            $uploaded++;
        }

        return response()->json(['success' => true, 'count' => $uploaded]);
    }

    public function save(Request $request)
    {
        $folder = $request->folder === 'val' ? 'val' : (($request->folder === 'valid') ? 'val' : 'train');
        $filename = basename($request->input('image_name', $request->input('image')));

        if (empty($filename)) {
            return response()->json(['success' => false, 'message' => 'Nama gambar tidak ditemukan'], 400);
        }

        $labelDir = base_path('yolo-server/dataset/labels/' . $folder);

        if (!is_dir($labelDir)) {
            mkdir($labelDir, 0755, true);
        }

        $labelPath = $labelDir . '/' . pathinfo($filename, PATHINFO_FILENAME) . '.txt';

        $content = '';
        foreach ($request->labels as $label) {
            $content .= sprintf("%d %.6f %.6f %.6f %.6f\n", $label['class_id'], $label['x_center'], $label['y_center'], $label['width'], $label['height']);
        }

        file_put_contents($labelPath, $content);

        return response()->json(['success' => true]);
    }

    public function delete(Request $request)
    {
        try {
            $imageName = $request->input('image_name');
            
            // Security: prevent path traversal
            if (strpos($imageName, '..') !== false || strpos($imageName, '/') !== false) {
                return response()->json(['success' => false, 'message' => 'Invalid filename'], 400);
            }
            
            $trainDir = base_path('yolo-server/dataset/images/train');
            $valDir = base_path('yolo-server/dataset/images/val');
            $validDir = base_path('yolo-server/dataset/images/valid');
            
            // Find and delete image from train or val/valid folder
            $imagePath = null;
            $folder = null;
            
            if (file_exists($trainDir . '/' . $imageName)) {
                $imagePath = $trainDir . '/' . $imageName;
                $folder = 'train';
            } elseif (file_exists($valDir . '/' . $imageName)) {
                $imagePath = $valDir . '/' . $imageName;
                $folder = 'val';
            } elseif (file_exists($validDir . '/' . $imageName)) {
                $imagePath = $validDir . '/' . $imageName;
                $folder = 'val';
            }
            
            if (!$imagePath || !file_exists($imagePath)) {
                return response()->json(['success' => false, 'message' => 'Image file not found'], 404);
            }
            
            // Delete image file
            unlink($imagePath);
            
            // Delete corresponding label file
            $labelDir = base_path('yolo-server/dataset/labels/' . $folder);
            $labelFile = pathinfo($imageName, PATHINFO_FILENAME) . '.txt';
            $labelPath = $labelDir . '/' . $labelFile;
            
            if (file_exists($labelPath)) {
                unlink($labelPath);
            }
            
            return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function markAsValid(Request $request)
    {
        try {
            $trainDir = base_path('yolo-server/dataset/images/train');
            $valDir = base_path('yolo-server/dataset/images/val');
            $validDir = base_path('yolo-server/dataset/images/valid');
            $trainLabelDir = base_path('yolo-server/dataset/labels/train');
            $valLabelDir = base_path('yolo-server/dataset/labels/val');
            $validLabelDir = base_path('yolo-server/dataset/labels/valid');
            
            // Ensure directories exist
            if (!is_dir($valDir)) mkdir($valDir, 0755, true);
            if (!is_dir($valLabelDir)) mkdir($valLabelDir, 0755, true);
            if (!is_dir($validDir)) mkdir($validDir, 0755, true);
            if (!is_dir($validLabelDir)) mkdir($validLabelDir, 0755, true);
            
            if (!is_dir($trainDir)) {
                return response()->json(['success' => false, 'message' => 'Train directory not found'], 404);
            }
            
            // Get all image files
            $files = array_diff(scandir($trainDir), ['.', '..']);
            $imageFiles = [];
            
            foreach ($files as $file) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $imageFiles[] = $file;
                }
            }
            
            $totalImages = count($imageFiles);
            if ($totalImages === 0) {
                return response()->json([
                    'success' => false, 
                    'message' => 'No images found in train folder'
                ], 400);
            }
            
            // Calculate split: 80% train, 20% valid
            $validCount = ceil($totalImages * 0.2);
            
            // Shuffle and select 20% for validation
            shuffle($imageFiles);
            $filesToMove = array_slice($imageFiles, 0, $validCount);
            
            $movedCount = 0;
            
            // Move files and labels
            foreach ($filesToMove as $filename) {
                $trainImagePath = $trainDir . '/' . $filename;
                $valImagePath = $valDir . '/' . $filename;
                
                // Move image
                if (rename($trainImagePath, $valImagePath)) {
                    $movedCount++;
                    
                    // Move corresponding label if exists
                    $labelFilename = pathinfo($filename, PATHINFO_FILENAME) . '.txt';
                    $trainLabelPath = $trainLabelDir . '/' . $labelFilename;
                    $valLabelPath = $valLabelDir . '/' . $labelFilename;
                    
                    if (file_exists($trainLabelPath)) {
                        rename($trainLabelPath, $valLabelPath);
                    }
                }
            }
            
            // Recalculate counts
            $remainingTrain = count(array_diff(scandir($trainDir), ['.', '..'])) - 1;
            $remainingVal = count(array_diff(scandir($valDir), ['.', '..'])) - 1;
            
            // Count actual image files
            $trainCount = 0;
            $valCount = 0;
            
            if (is_dir($trainDir)) {
                foreach (scandir($trainDir) as $file) {
                    if ($file !== '.' && $file !== '..') {
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                            $trainCount++;
                        }
                    }
                }
            }
            
            if (is_dir($valDir)) {
                foreach (scandir($valDir) as $file) {
                    if ($file !== '.' && $file !== '..') {
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                            $valCount++;
                        }
                    }
                }
            }
            
            // Also include legacy /valid content for backward compatibility
            if (is_dir($validDir)) {
                foreach (scandir($validDir) as $file) {
                    if ($file !== '.' && $file !== '..') {
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                            $valCount++;
                        }
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Data split completed',
                'total_images' => $trainCount + $valCount,
                'train_count' => $trainCount,
                'valid_count' => $valCount,
                'moved_count' => $movedCount
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
