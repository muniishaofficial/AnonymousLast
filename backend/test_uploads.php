<?php
// Test script to verify uploads are working
echo "<h1>Uploads Test</h1>";

// Check if uploads directory exists
$uploadsDir = __DIR__ . '/uploads/';
echo "<h2>Uploads Directory Status</h2>";
echo "Directory: " . $uploadsDir . "<br>";
echo "Exists: " . (is_dir($uploadsDir) ? 'Yes' : 'No') . "<br>";
echo "Writable: " . (is_writable($uploadsDir) ? 'Yes' : 'No') . "<br>";

// List files in uploads directory
if (is_dir($uploadsDir)) {
    echo "<h2>Files in Uploads Directory</h2>";
    $files = scandir($uploadsDir);
    if ($files) {
        echo "<ul>";
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && $file != '.htaccess' && $file != 'index.php') {
                $filePath = $uploadsDir . $file;
                $fileSize = filesize($filePath);
                $fileType = mime_content_type($filePath);
                echo "<li><strong>$file</strong> - Size: " . number_format($fileSize) . " bytes, Type: $fileType</li>";
                
                // Test file serving
                $testUrl = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "/uploads/index.php?file=" . urlencode($file);
                echo "<li>Test URL: <a href='$testUrl' target='_blank'>$testUrl</a></li>";
            }
        }
        echo "</ul>";
    } else {
        echo "No files found or directory not readable.";
    }
} else {
    echo "Uploads directory does not exist.";
}

// Test file serving script
echo "<h2>File Serving Test</h2>";
if (is_dir($uploadsDir)) {
    $files = scandir($uploadsDir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..' && $file != '.htaccess' && $file != 'index.php') {
            $testUrl = "uploads/index.php?file=" . urlencode($file);
            echo "<p>Testing: <a href='$testUrl' target='_blank'>$file</a></p>";
            break; // Test only first file
        }
    }
}
?>
