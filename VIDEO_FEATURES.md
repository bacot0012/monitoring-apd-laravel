# Video Storage Feature for APD Monitoring System

## Overview

The APD monitoring system now supports video storage alongside image storage. This feature allows capturing and storing video recordings of violations or monitoring sessions.

## API Endpoints

### POST `/api/save-video`

Upload a video file to the system.

**Request:**
- Method: `POST`
- Content-Type: `multipart/form-data`
- Body:
  - `video` (file): Video file (MP4, AVI, MOV, WebM) - Max 50MB
  - `labels` (optional): JSON array of detected labels
  - `frame_info` (optional): JSON object with frame information
  - `duration` (optional): Video duration in seconds

**Response:**
```json
{
  "success": true,
  "message": "Video berhasil disimpan",
  "filename": "video_20240326_143052_abc123.mp4",
  "url": "/storage/violations/video_20240326_143052_abc123.mp4"
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Gagal menyimpan video: [error message]"
}
```

## File Storage

Videos are stored in:
- Internal storage: `storage/app/violations/`
- Public access: `public/storage/violations/` (via symlink)

## Data Structure

Videos are recorded in `storage/app/violations.json` with the following structure:

```json
[
  {
    "timestamp": "2024-03-26T14:30:52.000000Z",
    "filename": "video_20240326_143052_abc123.mp4",
    "type": "video",
    "detected_labels": ["no_apd", "person"],
    "frame_info": {
      "width": 640,
      "height": 480,
      "fps": 30
    },
    "duration": 15.5
  }
]
```

## Frontend Integration

### Gallery Display

Videos are displayed in the report gallery alongside images:

```html
<!-- For videos -->
<video controls preload="metadata" class="gallery-media">
  <source src="/storage/violations/video_filename.mp4" type="video/mp4">
  Browser Anda tidak mendukung pemutaran video.
</video>

<!-- For images -->
<img src="/storage/violations/image_filename.jpg" alt="Monitoring image" class="gallery-media" />
```

### Type Indicators

- Videos show: 🎥 Video
- Images show: 📷 Gambar

## JavaScript Upload Example

```javascript
// Include the video upload utility
import VideoUploader from '/js/video-upload.js';

// Create uploader instance
const uploader = new VideoUploader('/api/save-video');

// Upload a video file
const videoFile = document.getElementById('videoInput').files[0];
try {
  const result = await uploader.uploadVideo(videoFile, {
    labels: ['violation', 'no_apd'],
    duration: 10
  });
  console.log('Upload successful:', result);
} catch (error) {
  console.error('Upload failed:', error);
}
```

## Testing

A test interface is available in `public/js/video-upload.js`. To use:

```javascript
const uploader = new VideoUploader();
uploader.createUploadInterface(document.getElementById('test-container'));
```

This creates a simple file input and upload button for testing video uploads.

## Supported Formats

- MP4 (video/mp4)
- AVI (video/avi)
- MOV (video/mov)
- WebM (video/webm)

## Limitations

- Maximum file size: 50MB
- No automatic video compression (yet)
- Browser video playback depends on codec support

## Future Enhancements

- Video compression and optimization
- Automatic thumbnail generation
- Video streaming for large files
- Video analysis and metadata extraction
- Integration with camera recording APIs

## Files Modified

- `app/Http/Controllers/DetectionController.php` - Added `saveVideo()` method
- `app/Http/Controllers/DashboardHistoryController.php` - Updated to handle video media
- `routes/api.php` - Added video save route
- `resources/views/report.blade.php` - Updated gallery to display videos
- `public/css/report.css` - Added video styling
- `public/js/video-upload.js` - Created upload utility (new file)

## Backward Compatibility

The video feature is fully backward compatible with existing image storage. Images continue to work as before, with videos added as an additional media type.