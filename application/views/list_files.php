<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>File List</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f0f2f5;
            padding: 2rem;
        }

        .container {
            max-width: 90%;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            color: #1e293b;
            font-size: 1.5rem;
        }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1rem 1.25rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #64748b;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        tr:hover {
            background: #f8fafc;
        }

        .file-name {
            font-weight: 500;
            color: #1e293b;
        }

        .file-meta {
            color: #64748b;
            font-size: 0.9rem;
        }

        .preview-img {
            margin-top: 8px;
            width: 80px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #64748b;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>📁 Uploaded Files</h1>
            <a href="<?php echo base_url('welcome'); ?>" class="btn btn-primary"> + Upload New </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($this->session->flashdata('success'),ENT_QUOTES,'UTF-8'); ?>
        </div>
        <?php endif; ?> <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($this->session->flashdata('error'),ENT_QUOTES,'UTF-8'); ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <?php if(empty($files)): ?>

            <div class="empty-state">
                <p>No files uploaded yet.</p>
            </div>

            <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>File Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($files as $file): ?>

                    <tr>
                        <td>
                            <?php $imageTypes = ['image/jpeg','image/png','image/jpg','image/gif','image/webp'];
                            if(in_array($file->file_type,$imageTypes)): ?>

                            <img src="<?php echo base_url('uploads/'.$file->file_name); ?>" class="preview-img" />

                            <?php else: ?> — <?php endif; ?>
                        </td>

                        <td>
                            <div class="file-name">
                                <?php echo htmlspecialchars($file->original_name,ENT_QUOTES,'UTF-8'); ?>
                            </div>
                        </td>

                        <td class="file-meta">
                            <?php echo htmlspecialchars($file->file_type,ENT_QUOTES,'UTF-8'); ?>
                        </td>

                        <td class="file-meta"><?php echo round($file->file_size/1024,2); ?> MB</td>

                        <td class="file-meta"><?php echo date('M d, Y H:i',strtotime($file->created_at)); ?></td>

                        <td>
                            <div class="actions">
                                <a href="<?php echo base_url('uploads/'.$file->file_name); ?>" class="btn btn-primary btn-sm" download>Download</a>

                                <button onclick="deleteFile(<?php echo $file->id; ?>,'<?php echo $file->file_name; ?>')" class="btn btn-danger btn-sm">Delete</button>
                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php endif; ?>
        </div>
    </div>

    <script>
        function deleteFile(id, filename) {
            if (confirm("Are you sure you want to delete this file?")) {
                const form = document.createElement("form");
                form.method = "POST";
                form.action = '<?php echo base_url("welcome/delete_file"); ?>';
                const idInput = document.createElement("input");
                idInput.type = "hidden";
                idInput.name = "id";
                idInput.value = id;
                const fileInput = document.createElement("input");
                fileInput.type = "hidden";
                fileInput.name = "file_name";
                fileInput.value = filename;
                form.appendChild(idInput);
                form.appendChild(fileInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
