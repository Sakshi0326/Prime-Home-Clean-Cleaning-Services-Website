<?php
// ✅ DEBUG MODE ON (important for checking real errors)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'connect.php';

// ✅ Form Data
$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
$date = mysqli_real_escape_string($conn, $_POST['date'] ?? '');
$time = mysqli_real_escape_string($conn, $_POST['time'] ?? '');
$service = mysqli_real_escape_string($conn, $_POST['service'] ?? '');
$message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

// ✅ Image Upload Handling
$uploadedImages = [];
if (!empty($_FILES['images']['name'][0])) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
        $orig = basename($_FILES['images']['name'][$index]);
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $newName = time() . '_' . uniqid() . '.' . $ext;
            $dest = $uploadDir . $newName;
            if (move_uploaded_file($tmpName, $dest)) {
                $uploadedImages[] = 'uploads/' . $newName;
            }
        }
    }
}
$imageList = implode(',', $uploadedImages);

// ✅ SQL Query
$sql = "INSERT INTO booking (name, email, phone, date, time, service, message, images)
        VALUES ('$name','$email','$phone','$date','$time','$service','$message','$imageList')";

// ✅ Response Handling
if (mysqli_query($conn, $sql)) {
    // ✅ Send success response
    http_response_code(200);
    echo "success";
} else {
    //✅ Send success response
    http_response_code(500);
    echo "Database Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
