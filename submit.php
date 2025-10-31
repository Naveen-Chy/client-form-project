<?php
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') die('Invalid request.');

// ===== Get Client IP Address =====
function getClientIP() {
    $ipKeys = [
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_FORWARDED_FOR',
        'HTTP_FORWARDED',
        'REMOTE_ADDR'
    ];

    foreach ($ipKeys as $key) {
        if (!empty($_SERVER[$key])) {
            $ipList = explode(',', $_SERVER[$key]);
            foreach ($ipList as $ip) {
                $ip = trim($ip);
                // Validate and return first valid IPv4
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
    }

    // If nothing found, fallback
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

    // If it's localhost (::1 or 127.0.0.1), get LAN IP
    if ($ip === '::1' || $ip === '127.0.0.1') {
        $ip = getHostByName(getHostName());
    }

    return $ip;
}

$ip_address = getClientIP();

// ===== Get form data =====
$client_name = trim($_POST['client_name'] ?? '');
$father_name = trim($_POST['father_name'] ?? '');
$dob = $_POST['dob'] ?? '';
$city = trim($_POST['city'] ?? '');
$country = trim($_POST['country'] ?? '');
$address = trim($_POST['address'] ?? '');
$no_trouble = isset($_POST['no_trouble']) ? 1 : 0;
$signature = $_POST['signature'] ?? '';

if (empty($client_name) || empty($signature)) die('Name and signature required.');

$image_paths = [];
$video_paths = [];

// === Handle multiple image uploads ===
if (!empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['name'] as $key => $name) {
        $file = [
            'name' => $_FILES['images']['name'][$key],
            'tmp_name' => $_FILES['images']['tmp_name'][$key],
            'size' => $_FILES['images']['size'][$key],
            'error' => $_FILES['images']['error'][$key]
        ];
        $path = uploadFile($file, 'image', ['jpg', 'jpeg', 'png'], 5 * 1024 * 1024);
        if ($path) $image_paths[] = $path;
    }
}

// === Handle multiple video uploads ===
if (!empty($_FILES['videos']['name'][0])) {
    foreach ($_FILES['videos']['name'] as $key => $name) {
        $file = [
            'name' => $_FILES['videos']['name'][$key],
            'tmp_name' => $_FILES['videos']['tmp_name'][$key],
            'size' => $_FILES['videos']['size'][$key],
            'error' => $_FILES['videos']['error'][$key]
        ];
        $path = uploadFile($file, 'video', ['mp4'], 50 * 1024 * 1024);
        if ($path) $video_paths[] = $path;
    }
}

// === Save Signature ===
$sigDir = "assets/uploads/signatures/";
$absSigDir = __DIR__ . '/' . $sigDir;
if (!is_dir($absSigDir)) mkdir($absSigDir, 0755, true);
$sigName = 'sig_' . uniqid() . '.png';
$sigPath = $sigDir . $sigName;
file_put_contents($absSigDir . $sigName, file_get_contents($signature));

// === Insert into DB ===
$stmt = $pdo->prepare("
    INSERT INTO users (client_name, father_name, dob, city, country, address, image_path, video_path, no_trouble, signature, ip_address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $client_name, $father_name, $dob, $city, $country, $address,
    json_encode($image_paths), json_encode($video_paths),
    $no_trouble, $sigPath, $ip_address
]);

echo "<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Success!</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'>
  <style>
    body {
      background-image: url(https://clientform.lockyourtrip.com/assets/bg_banner.jpg);
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-size: cover;
    }

    .success-card {
      max-width: 500px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
a.btn.btn-success.mt-3 {
    background-color: #442802;
    border: none;
    padding: 10px 40px;
    font-size: 15px;
}
    .icon {
      font-size: 3rem;
      color: #fff;
    }
    p {
    font-size: 14px;margin-bottom: 2px;
}
  </style>
</head>

<body>
  <div class='success-card bg-light p-4 text-center'>
    <div class='icon mb-3'>
      <i class='fas fa-check-circle text-success'></i>
    </div>
    <h3 class='text-success mb-2'>Form Submitted Successfully!</h3>
    <p class='lead'>Your data has been saved.</p>
    <hr>
    <p><strong>Video Uploaded:</strong> " . ($video_paths ? "<span class='text-success'>Yes</span>" : "No") . "</p>
    <p><strong>Image Uploaded:</strong> " . ($image_paths ? "<span class='text-success'>Yes</span>" : "No") . "</p>
    <p><strong>IP Address:</strong> $ip_address</p>
    <a href='index.php' class='btn btn-success mt-3'>Fill New Form</a>
  </div>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js'></script>
</body>
</html>";

// === File Upload Function ===
function uploadFile($file, $type, $allowed, $maxSize) {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    $uploadDir = "assets/uploads/" . ($type === 'video' ? 'videos/' : 'images/');
    $absDir = __DIR__ . '/' . $uploadDir;
    if (!is_dir($absDir)) mkdir($absDir, 0755, true);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed) || $file['size'] > $maxSize) return false;
    $name = uniqid($type . '_') . '.' . $ext;
    $path = $uploadDir . $name;
    move_uploaded_file($file['tmp_name'], $absDir . $name);
    return $path;
}
?>
