<!DOCTYPE html>
<html>
<head>
    <title>File Upload Example</title>
</head>
<body>
<h2>Upload a File</h2>
<form action="file_upload/upload.php" method="post" enctype="multipart/form-data">
    <label for="file">Choose a file:</label>
    <input type="file" name="myfile" id="file" required>
    <br><br>
    <input type="submit" name="submit" value="Upload File">
</form>
</body>
</html>

<?php

// Custom Exception Class
class FileUploadException extends Exception {}

try {
    // Check if file is uploaded
    if (!isset($_FILES['myfile'])) {
        throw new FileUploadException("No file was uploaded.");
    }

    $file = $_FILES['myfile'];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new FileUploadException("Error occurred during upload. Error code: " . $file['error']);
    }

    // Validate file size (example: max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new FileUploadException("File size exceeds maximum limit (2MB).");
    }

    // Set upload location
    $uploadDir = "uploads/";
    
    // Create directory if not exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . basename($file['name']);

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new FileUploadException("Failed to save uploaded file.");
    }

    echo "File uploaded successfully!";

} catch (FileUploadException $e) {
    // Handle custom errors
    echo "Upload Error: " . $e->getMessage();

} catch (Exception $e) {
    // Handle unexpected errors
    echo "Unexpected Error: " . $e->getMessage();

} finally {
    echo "<br>Process Completed.";
}
