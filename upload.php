<?php
header('Content-Type: text/plain');

$data = file_get_contents('php://input');
if (!$data) {
    echo "No data received";
    exit;
}

$json = json_decode($data, true);
if (!isset($json['image'])) {
    echo "No image data sent";
    exit;
}

$imageData = $json['image'];

if (preg_match('/^data:image/(w+);base64,/', $imageData, $type)) {
    $imageData = substr($imageData, strpos($imageData, ',') + 1);
    $type = strtolower($type[1]);

    if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
        echo "Invalid image type";
        exit;
    }

    $imageData = base64_decode($imageData);
    if ($imageData === false) {
        echo "Base64 decode failed";
        exit;
    }
} else {
    echo "Invalid image data";
    exit;
}

$dir = 'uploads/';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$fileName = uniqid('selfie_') . '.' . $type;
$filePath = $dir . $fileName;

if (file_put_contents($filePath, $imageData)) {
    echo "Image saved as: $fileName";
} else {
    echo "Failed to save image";
}
?>