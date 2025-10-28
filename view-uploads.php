<?php
// Turn on error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Folder where uploads are stored
$uploadDir = __DIR__ . '/uploads/';

// Check if folder exists
if (!is_dir($uploadDir)) {
    die("<h2 style='color:red;text-align:center;'>❌ Uploads folder not found.</h2>");
}

// Get all image files
$files = array_diff(scandir($uploadDir), ['.', '..']);
$images = [];
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

foreach ($files as $file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, $allowed)) {
        $images[] = $file;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Uploaded Images | Prime Home Clean</title>
<style>
body {
    background: #0c0c0c;
    color: #fff;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    text-align: center;
}
h1 {
    color: #00B8D4;
    margin: 30px 0;
}
.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    padding: 20px;
    max-width: 1200px;
    margin: auto;
}
.card {
    background: #111;
    border: 1px solid #00B8D4;
    border-radius: 10px;
    padding: 10px;
}
.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
}
a {
    color: #00B8D4;
    text-decoration: none;
    font-weight: bold;
}
a:hover {
    text-decoration: underline;
}
footer {
    background: #101010;
    color: #aaa;
    padding: 15px;
    margin-top: 30px;
}
</style>
</head>
<body>

<h1>Uploaded Images</h1>

<div class="gallery">
<?php
if (!empty($images)) {
    foreach ($images as $img) {
        $path = "uploads/" . $img;
        echo "
        <div class='card'>
            <img src='$path' alt='Uploaded Image'>
            <p><a href='$path' download>⬇️ Download</a></p>
        </div>
        ";
    }
} else {
    echo "<p style='color:#ccc;'>No images uploaded yet.</p>";
}
?>
</div>

<footer>
    © 2025 Prime Home Clean | <a href="index.html">Back to Home</a>
</footer>

</body>
</html>
