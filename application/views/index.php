<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiple File Upload</title>
    <style>
        /* ===== CSS Variables for Easy Theming ===== */
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --success: #22c55e;
            --warning: #f59e0b;
            --error: #ef4444;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border: #cbd5e1;
            --bg-light: #f8fafc;
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        /* ===== Base Reset ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #f0f2f5 0%, #e2e8f0 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
            color: var(--text-dark);
        }

        /* ===== Card Container ===== */
        .upload-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 500px;
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .upload-card h2 {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .upload-card > p {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        /* ===== Alert Messages ===== */
        .alert {
            padding: 0.875rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px; }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert ul {
            margin: 0.25rem 0 0 1.25rem;
            padding-left: 0;
        }

        .alert li { margin-bottom: 0.125rem; }

        /* ===== Drop Zone ===== */
        .drop-zone {
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 2rem 1.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            background: var(--bg-light);
            text-align: center;
        }

        .drop-zone:hover,
        .drop-zone.dragover {
            border-color: var(--primary);
            background: #eff6ff;
        }

        .drop-zone:focus-within {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        /* Hide default file input */
        input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .icon-container {
            margin-bottom: 1rem;
            color: var(--text-muted);
        }

        .icon-container svg {
            width: 48px;
            height: 48px;
        }

        .file-text {
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .file-hint {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 0.75rem;
        }

        .file-count {
            display: block;
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 600;
            min-height: 1.25rem;
        }

        /* ===== File Preview List ===== */
        .file-preview {
            margin-top: 1rem;
            max-height: 200px;
            overflow-y: auto;
            text-align: left;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0.75rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: 6px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .file-item svg {
            width: 20px;
            height: 20px;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .file-info {
            flex: 1;
            min-width: 0;
        }

        .file-name {
            font-weight: 500;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-meta {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .file-remove {
            background: none;
            border: none;
            color: var(--error);
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 4px;
            transition: background 0.2s;
            display: flex;
            align-items: center;
        }

        .file-remove:hover {
            background: #fee2e2;
        }

        .file-remove svg { width: 16px; height: 16px; }

        /* ===== Submit Button ===== */
        .btn-upload {
            margin-top: 1.5rem;
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-upload:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-upload:active {
            transform: translateY(0);
        }

        .btn-upload:disabled {
            background: var(--border);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-upload svg { width: 18px; height: 18px; }

        /* ===== Loading State ===== */
        .btn-upload.loading {
            position: relative;
            color: transparent;
        }

        .btn-upload.loading::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== Validation States ===== */
        .drop-zone.invalid {
            border-color: var(--error);
            background: #fef2f2;
        }

        .error-text {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: none;
        }

        .drop-zone.invalid + .error-text {
            display: block;
        }

        /* ===== Responsive Tweaks ===== */
        @media (max-width: 480px) {
            .upload-card {
                padding: 1.5rem;
            }
            .drop-zone {
                padding: 1.5rem 1rem;
            }
        }

        /* ===== Accessibility ===== */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<body>

    <div class="upload-card">
        <h2>Upload Files</h2>
        <p>Select multiple files to upload (max 2MB each)</p>

        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success" role="alert">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span><?php echo htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('warning')): ?>
            <div class="alert alert-warning" role="alert">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div>
                    <strong><?php echo htmlspecialchars($this->session->flashdata('warning'), ENT_QUOTES, 'UTF-8'); ?></strong>
                    <?php if ($errors = $this->session->flashdata('errors')): ?>
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo $err; // Already escaped in controller ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-error" role="alert">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <span><?php echo htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo base_url('welcome/multiple_upload'); ?>" enctype="multipart/form-data" id="uploadForm">
            

            <div class="drop-zone" id="drop-zone" role="button" tabindex="0" aria-label="File upload area. Press enter or space to browse files.">
                <div class="icon-container" aria-hidden="true">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                        </path>
                    </svg>
                </div>
                <div class="file-text">Drag & drop files here</div>
                <div class="file-hint">or click to browse • JPG, PNG, PDF, DOC (max 2MB)</div>
                <div class="file-count" id="file-count" aria-live="polite"></div>
                
                <input type="file" name="files[]" multiple required id="fileInput" 
                       accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx"
                       aria-describedby="file-hint">
            </div>
            <span class="error-text" id="file-error">Please select valid files only.</span>

            <!-- File Preview List -->
            <div class="file-preview" id="file-preview" aria-live="polite"></div>

            <button type="submit" class="btn-upload" id="submitBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12">
                    </path>
                </svg>
                <span>Upload Files</span>
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const fileCountDisplay = document.getElementById('file-count');
            const filePreview = document.getElementById('file-preview');
            const dropZone = document.getElementById('drop-zone');
            const submitBtn = document.getElementById('submitBtn');
            const uploadForm = document.getElementById('uploadForm');
            const fileError = document.getElementById('file-error');

            // Allowed types and max size (must match server config)
            const ALLOWED_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            const MAX_SIZE = 2 * 1024 * 1024; // 2MB

            // Format file size for display
            function formatBytes(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Get file icon based on type
            function getFileIcon(type) {
                if (type.startsWith('image/')) {
                    return '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>';
                }
                if (type === 'application/pdf') {
                    return '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>';
                }
                return '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>';
            }

            // Validate individual file
            function validateFile(file) {
                if (!ALLOWED_TYPES.includes(file.type)) {
                    return { valid: false, error: `Invalid type: ${file.name}` };
                }
                if (file.size > MAX_SIZE) {
                    return { valid: false, error: `Too large: ${file.name} (${formatBytes(file.size)})` };
                }
                return { valid: true };
            }

            // Update preview list
            function updatePreview(files) {
                filePreview.innerHTML = '';
                
                Array.from(files).forEach((file, index) => {
                    const validation = validateFile(file);
                    
                    const item = document.createElement('div');
                    item.className = 'file-item';
                    item.innerHTML = `
                        ${getFileIcon(file.type)}
                        <div class="file-info">
                            <div class="file-name" title="${htmlspecialchars(file.name)}">${htmlspecialchars(file.name)}</div>
                            <div class="file-meta">${formatBytes(file.size)}${validation.valid ? '' : ' • <span style="color:#ef4444">Invalid</span>'}</div>
                        </div>
                        <button type="button" class="file-remove" data-index="${index}" aria-label="Remove ${htmlspecialchars(file.name)}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    `;
                    filePreview.appendChild(item);
                });

                // Add remove handlers
                document.querySelectorAll('.file-remove').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        removeFile(parseInt(this.dataset.index));
                    });
                });
            }

            // Remove file from input
            function removeFile(index) {
                const files = Array.from(fileInput.files);
                files.splice(index, 1);
                
                // Create new FileList (workaround)
                const dataTransfer = new DataTransfer();
                files.forEach(file => dataTransfer.items.add(file));
                fileInput.files = dataTransfer.files;
                
                updateFilesUI();
            }

            // Update UI after file selection
            function updateFilesUI() {
                const files = fileInput.files;
                const count = files.length;
                
                if (count > 0) {
                    fileCountDisplay.textContent = count + (count === 1 ? ' file selected' : ' files selected');
                    dropZone.classList.add('has-files');
                    
                    // Check for any invalid files
                    let hasInvalid = false;
                    Array.from(files).forEach(file => {
                        if (!validateFile(file).valid) hasInvalid = true;
                    });
                    
                    dropZone.classList.toggle('invalid', hasInvalid);
                    fileError.style.display = hasInvalid ? 'block' : 'none';
                    
                    updatePreview(files);
                } else {
                    fileCountDisplay.textContent = '';
                    dropZone.classList.remove('has-files', 'invalid');
                    fileError.style.display = 'none';
                    filePreview.innerHTML = '';
                }
            }

            // XSS-safe string escape
            function htmlspecialchars(str) {
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            // Event: File selection change
            fileInput.addEventListener('change', updateFilesUI);

            // Event: Drag & drop visual feedback
            ['dragenter', 'dragover'].forEach(evt => {
                dropZone.addEventListener(evt, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.add('dragover');
                });
            });

            ['dragleave', 'drop'].forEach(evt => {
                dropZone.addEventListener(evt, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.remove('dragover');
                });
            });

            // Event: Handle dropped files
            dropZone.addEventListener('drop', function(e) {
                const droppedFiles = e.dataTransfer.files;
                if (droppedFiles.length > 0) {
                    // Merge with existing files
                    const existing = Array.from(fileInput.files);
                    const dataTransfer = new DataTransfer();
                    [...existing, ...Array.from(droppedFiles)].forEach(f => dataTransfer.items.add(f));
                    fileInput.files = dataTransfer.files;
                    updateFilesUI();
                }
            });

            // Event: Keyboard accessibility for drop zone
            dropZone.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    fileInput.click();
                }
            });

            // Event: Form submission with loading state
            uploadForm.addEventListener('submit', function(e) {
                // Client-side validation before submit
                const files = fileInput.files;
                if (files.length === 0) {
                    e.preventDefault();
                    dropZone.classList.add('invalid');
                    fileError.style.display = 'block';
                    return;
                }

                // Check for invalid files
                for (let file of files) {
                    if (!validateFile(file).valid) {
                        e.preventDefault();
                        dropZone.classList.add('invalid');
                        fileError.style.display = 'block';
                        fileError.textContent = 'Please remove invalid files before uploading.';
                        return;
                    }
                }

                // Show loading state
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                
            });

            dropZone.addEventListener('focus', function() {
                this.classList.remove('invalid');
            });

            updateFilesUI();
        });
    </script>
</body>
</html>