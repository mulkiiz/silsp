<?php
/*
 * Full Security Scanner for Fake Files (Images/PDF)
 * Features:
 * 1. Scan folder + subfolder (recursive)
 * 2. Detect fake images and fake PDFs using MIME validation
 * 3. Output results in HTML table
 * 4. Auto-delete fake files (optional)
 * 5. Log detection results into MySQL database (optional)
 *
 * CONFIGURATION SECTION
 */

// Folder to scan
$scanDir = __DIR__ . "/".$_GET['folder'];

// Auto delete fake files? true/false
$autoDelete = true;

// Enable database logging? true/false
$enableDbLog = false;

// Database configuration
/* $dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "security_log"; */

/*
 * END CONFIGURATION
 */

// Allowed extensions
$allowedImages = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowedPdf = ['pdf'];

// Initialize logging
$db = null;
if ($enableDbLog) {
    $db = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($db->connect_error) {
        die("Database connection failed: " . $db->connect_error);
    }
}

// Function: Get MIME type
function getMimeType($filePath) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $filePath);
    finfo_close($finfo);
    return $mime;
}

// Function: Recursive folder scan
function scanFolder($dir, &$results) {
    global $allowedImages, $allowedPdf, $autoDelete, $db, $enableDbLog;

    $files = scandir($dir);

    foreach ($files as $file) {
        if ($file == '.' || $file == '..') continue;

        $filePath = $dir . '/' . $file;

        if (is_dir($filePath)) {
            scanFolder($filePath, $results);
            continue;
        }

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = getMimeType($filePath);
        $isFake = false;
        $type = "";

        // Validate images
        if (in_array($ext, $allowedImages)) {
            if (strpos($mime, "image/") !== 0) {
                $isFake = true;
                $type = "Fake Image";
            }
        }

        // Validate PDFs
        if (in_array($ext, $allowedPdf)) {
            if ($mime !== "application/pdf") {
                $isFake = true;
                $type = "Fake PDF";
            }
        }

        // If fake file detected
        if ($isFake) {
            $results[] = [
                'path' => $filePath,
                'name' => $file,
                'ext' => $ext,
                'mime' => $mime,
                'type' => $type
            ];

            // Log to database
            /* if ($enableDbLog && $db) {
                $stmt = $db->prepare("INSERT INTO fake_file_log (file_path, file_name, file_type, mime_type, detected_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt->bind_param("ssss", $filePath, $file, $type, $mime);
                $stmt->execute();
            } */

            // Auto delete fake file
            if ($autoDelete) {
                unlink($filePath);
            }
        }
    }
}

// Start scanning
$results = [];
scanFolder($scanDir, $results);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deteksi File Palsu By Minaret</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background-color: #eee; }
        .fake { background-color: #ffcccc; }
    </style>
</head>
<body>

<h2>Hasil Scan Keamanan File</h2>
<p>Folder: <strong><?= $scanDir ?></strong></p>

<table>
    <tr>
        <th>No</th>
        <th>Nama File</th>
        <th>Lokasi</th>
        <th>Ekstensi</th>
        <th>MIME Asli</th>
        <th>Jenis Kecurigaan</th>
    </tr>

    <?php if (count($results) == 0): ?>
        <tr><td colspan="6" style="text-align:center;">Tidak ada file palsu ditemukan.</td></tr>
    <?php else: ?>
        <?php foreach ($results as $i => $r): ?>
        <tr class="fake">
            <td><?= $i + 1 ?></td>
            <td><?= $r['name'] ?></td>
            <td><?= $r['path'] ?></td>
            <td><?= $r['ext'] ?></td>
            <td><?= $r['mime'] ?></td>
            <td><?= $r['type'] ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>
