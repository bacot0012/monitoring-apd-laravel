// Video Upload Example for APD Monitoring System
// This demonstrates how to upload videos to the system

class VideoUploader {
    constructor(apiEndpoint = '/api/save-video') {
        this.apiEndpoint = apiEndpoint;
        this.maxFileSize = 50 * 1024 * 1024; // 50MB
        this.allowedTypes = ['video/mp4', 'video/avi', 'video/mov', 'video/webm'];
    }

    /**
     * Upload a video file to the server
     * @param {File} videoFile - The video file to upload
     * @param {Object} metadata - Additional metadata (labels, duration, etc.)
     * @returns {Promise<Object>} Upload result
     */
    async uploadVideo(videoFile, metadata = {}) {
        // Validate file
        if (!this.validateFile(videoFile)) {
            throw new Error('Invalid video file');
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('video', videoFile);

        // Add metadata
        if (metadata.labels && Array.isArray(metadata.labels)) {
            formData.append('labels', JSON.stringify(metadata.labels));
        }
        if (metadata.frame_info) {
            formData.append('frame_info', JSON.stringify(metadata.frame_info));
        }
        if (metadata.duration) {
            formData.append('duration', metadata.duration);
        }

        try {
            const response = await fetch(this.apiEndpoint, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': this.getCsrfToken(),
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Upload failed');
            }

            return result;
        } catch (error) {
            console.error('Video upload failed:', error);
            throw error;
        }
    }

    /**
     * Validate video file
     * @param {File} file - File to validate
     * @returns {boolean} True if valid
     */
    validateFile(file) {
        if (!file) return false;

        // Check file type
        if (!this.allowedTypes.includes(file.type)) {
            console.error('Unsupported file type:', file.type);
            return false;
        }

        // Check file size
        if (file.size > this.maxFileSize) {
            console.error('File too large:', file.size, 'bytes');
            return false;
        }

        return true;
    }

    /**
     * Get CSRF token from meta tag
     * @returns {string} CSRF token
     */
    getCsrfToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute('content') : '';
    }

    /**
     * Create a simple file input for testing
     * @param {HTMLElement} container - Container element
     */
    createUploadInterface(container) {
        const html = `
            <div class="video-upload-container" style="margin: 20px; padding: 20px; border: 2px dashed #67e8f9; border-radius: 10px; background: rgba(103, 232, 249, 0.1);">
                <h3 style="color: #67e8f9; margin-top: 0;">Upload Video untuk Testing</h3>
                <input type="file" id="videoFileInput" accept="video/*" style="margin: 10px 0;">
                <br>
                <button id="uploadBtn" style="padding: 10px 20px; background: #0ea5e9; color: white; border: none; border-radius: 5px; cursor: pointer;">Upload Video</button>
                <div id="uploadStatus" style="margin-top: 10px; color: #94a3b8;"></div>
            </div>
        `;

        container.innerHTML = html;

        // Add event listeners
        const fileInput = container.querySelector('#videoFileInput');
        const uploadBtn = container.querySelector('#uploadBtn');
        const statusDiv = container.querySelector('#uploadStatus');

        uploadBtn.addEventListener('click', async () => {
            const file = fileInput.files[0];
            if (!file) {
                statusDiv.textContent = 'Pilih file video terlebih dahulu';
                statusDiv.style.color = '#f87171';
                return;
            }

            try {
                statusDiv.textContent = 'Mengupload...';
                statusDiv.style.color = '#67e8f9';

                const result = await this.uploadVideo(file, {
                    labels: ['test', 'video'],
                    duration: 10 // example duration in seconds
                });

                statusDiv.textContent = `✅ Video berhasil diupload: ${result.filename}`;
                statusDiv.style.color = '#10b981';

                // Clear file input
                fileInput.value = '';

            } catch (error) {
                statusDiv.textContent = `❌ Upload gagal: ${error.message}`;
                statusDiv.style.color = '#f87171';
            }
        });
    }
}

// Usage example:
// const uploader = new VideoUploader();
// uploader.createUploadInterface(document.getElementById('upload-container'));