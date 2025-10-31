<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

define('IN_ADMIN', true);
$page_title = "Edit Client - ID: " . ($_GET['id'] ?? 'N/A');
$current_page = "edit";

require '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    die("Record not found!");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = trim($_POST['client_name']);
    $father_name = trim($_POST['father_name']);
    $dob = $_POST['dob'];
    $city = trim($_POST['city']);
    $country = $_POST['country'];
    $no_trouble = isset($_POST['no_trouble']) ? 1 : 0;
    $signature = $_POST['signature'] ?? '';

    if (empty($client_name) || empty($signature)) {
        $error = "Name and signature are required.";
    } else {
        // ========== Handle Multiple File Uploads ==========
        $image_paths = [];
        $video_paths = [];

        // IMAGE uploads
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['name'] as $i => $imgName) {
                if ($_FILES['images']['error'][$i] === 0) {
                    $tmp = [
                        'name' => $_FILES['images']['name'][$i],
                        'tmp_name' => $_FILES['images']['tmp_name'][$i],
                        'size' => $_FILES['images']['size'][$i],
                    ];
                    $image_paths[] = uploadFile($tmp, 'image', ['jpg', 'jpeg', 'png'], 5 * 1024 * 1024);
                }
            }
        } else {
            $image_paths[] = $user['image_path'];
        }

        // VIDEO uploads
        if (!empty($_FILES['videos']['name'][0])) {
            foreach ($_FILES['videos']['name'] as $i => $vidName) {
                if ($_FILES['videos']['error'][$i] === 0) {
                    $tmp = [
                        'name' => $_FILES['videos']['name'][$i],
                        'tmp_name' => $_FILES['videos']['tmp_name'][$i],
                        'size' => $_FILES['videos']['size'][$i],
                    ];
                    $video_paths[] = uploadFile($tmp, 'video', ['mp4'], 50 * 1024 * 1024);
                }
            }
        } else {
            $video_paths[] = $user['video_path'];
        }

        $image_path = json_encode($image_paths);
        $video_path = json_encode($video_paths);

        // Signature handling
        $sigDir = "assets/uploads/signatures/";
        if (!is_dir($sigDir)) mkdir($sigDir, 0755, true);
        $sigName = uniqid('sig_') . '.png';
        file_put_contents($sigDir . $sigName, file_get_contents($signature));
        @unlink('../' . $user['signature']);
        $signature_path = $sigDir . $sigName;

        // Update Database
        $stmt = $pdo->prepare("UPDATE users 
            SET client_name=?, father_name=?, dob=?, city=?, country=?, 
                image_path=?, video_path=?, no_trouble=?, signature=? 
            WHERE id=?");
        $stmt->execute([
            $client_name, $father_name, $dob, $city, $country,
            $image_path, $video_path, $no_trouble, $signature_path, $id
        ]);

        header("Location: dashboard.php?msg=updated");
        exit;
    }
}

// File upload helper
function uploadFile($file, $type, $allowed, $maxSize) {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) die("Invalid $type format");
    if ($file['size'] > $maxSize) die(ucfirst($type) . " too large");
    $dir = "assets/uploads/" . ($type === 'video' ? 'videos' : 'images') . "/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = uniqid() . '.' . $ext;
    $path = $dir . $name;
    move_uploaded_file($file['tmp_name'], $path);
    return $path;
}
?>

<?php require '../includes/header.php'; ?>

<div class="row mb-4">
  <div class="col-12">
    <h2 class="mb-0"><i class="fas fa-edit"></i> Edit Client Form - ID: <strong>#<?= $id ?></strong></h2>
  </div>
</div>

<?php if (isset($error)): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<div class="card shadow-lg border-0 rounded-4">
  <div class="card-header bg-warning text-dark py-3">
    <h4 class="mb-0 text-center"><i class="fas fa-user-edit"></i> Edit Client Information</h4>
  </div>
  <div class="card-body p-4">

    <form id="editForm" enctype="multipart/form-data" method="POST" class="needs-validation" novalidate>

      <!-- Personal Info -->
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label fw-bold">Client Name *</label>
          <input type="text" name="client_name" class="form-control form-control-lg" value="<?= htmlspecialchars($user['client_name']) ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-bold">Father's Name *</label>
          <input type="text" name="father_name" class="form-control form-control-lg" value="<?= htmlspecialchars($user['father_name']) ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-bold">Date of Birth *</label>
          <input type="date" name="dob" class="form-control form-control-lg" value="<?= $user['dob'] ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-bold">City *</label>
          <input type="text" name="city" class="form-control form-control-lg" value="<?= htmlspecialchars($user['city']) ?>" required/>
        </div>
        <div class="col-12">
          <label class="form-label fw-bold">Country *</label>
          <select name="country" class="form-select form-select-lg" required>
            <option value="India" <?= $user['country'] == 'India' ? 'selected' : '' ?>>India</option>
            <option value="USA" <?= $user['country'] == 'USA' ? 'selected' : '' ?>>USA</option>
            <option value="UK" <?= $user['country'] == 'UK' ? 'selected' : '' ?>>UK</option>
            <option value="Canada" <?= $user['country'] == 'Canada' ? 'selected' : '' ?>>Canada</option>
          </select>
        </div>
      </div>

      <!-- ================= IMAGE UPLOAD SECTION ================= -->
      <div id="imageSection" class="upload-box mb-4 p-3 border rounded bg-light">
        <label class="form-label fw-bold">
          <i class="fas fa-image"></i> Upload Images (JPG/PNG, max 5MB each)
        </label>
        <div id="imageInputs">
          <input type="file" name="images[]" accept="image/jpeg,image/png" class="form-control mb-2" />
        </div>
        <button type="button" id="addImage" class="btn btn-outline-primary btn-sm">+ Add More Photo</button>
      </div>

      <!-- ================= VIDEO UPLOAD SECTION ================= -->
      <div id="videoSection" class="upload-box mb-4 p-3 border rounded bg-light">
        <label class="form-label fw-bold">
          <i class="fas fa-video"></i> Upload Videos (MP4, max 50MB each)
        </label>
        <div id="videoInputs">
          <input type="file" name="videos[]" accept="video/mp4" class="form-control mb-2" />
        </div>
        <button type="button" id="addVideo" class="btn btn-outline-primary btn-sm">+ Add More Video</button>
      </div>

      <!-- Checkbox -->
      <div class="form-check mb-4">
        <input type="checkbox" name="no_trouble" value="1" class="form-check-input" id="troubleCheck" <?= $user['no_trouble'] ? 'checked' : '' ?>/>
        <label class="form-check-label fw-bold" for="troubleCheck">
          <i class="fas fa-check-circle text-success"></i> No problems or issues
        </label>
      </div>

      <!-- Signature -->
      <div class="mb-4">
        <label class="form-label fw-bold"><i class="fas fa-signature"></i> Type your name → Signature will be generated</label>
        <input type="text" id="sigName" class="form-control form-control-lg" value="<?= htmlspecialchars($user['client_name']) ?>" placeholder="Type name here"/>
      </div>

      <div class="signature-container mb-4 p-4 border rounded bg-white shadow-sm" style="height: 220px;">
        <canvas id="signatureCanvas" class="border rounded w-100 h-100"></canvas>
        <div class="mt-3 text-center">
          <button type="button" id="clearSig" class="btn btn-sm btn-outline-danger"><i class="fas fa-eraser"></i> Clear</button>
        </div>
      </div>

      <input type="hidden" name="signature" id="signatureData"/>

      <div class="d-grid d-md-flex gap-2">
        <button type="submit" class="btn btn-success btn-lg flex-fill"><i class="fas fa-save"></i> Update</button>
        <a href="dashboard.php" class="btn btn-secondary btn-lg flex-fill"><i class="fas fa-times"></i> Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require '../includes/footer.php'; ?>

<!-- Signature Script -->
<script src="../assets/js/signature_pad.umd.min.js"></script>

<script>
// Signature pad setup
const canvas = document.getElementById('signatureCanvas');
const signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgb(255,255,255)', penColor: 'rgb(0,0,0)' });
const sigName = document.getElementById('sigName');
const clearBtn = document.getElementById('clearSig');
const signatureData = document.getElementById('signatureData');

function resizeCanvas() {
  const ratio = Math.max(window.devicePixelRatio || 1, 1);
  canvas.width = canvas.offsetWidth * ratio;
  canvas.height = canvas.offsetHeight * ratio;
  canvas.getContext('2d').scale(ratio, ratio);
  signaturePad.clear();
}
window.onresize = resizeCanvas;
resizeCanvas();

// Load existing signature
<?php if ($user['signature']): ?>
fetch('../<?= $user['signature'] ?>')
  .then(res => res.blob())
  .then(blob => {
    const url = URL.createObjectURL(blob);
    const img = new Image();
    img.onload = () => {
      const ctx = canvas.getContext('2d');
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
    };
    img.src = url;
  });
<?php endif; ?>

// Auto-generate signature
sigName.addEventListener('input', () => {
  const name = sigName.value.trim();
  if (!name) { signaturePad.clear(); return; }
  signaturePad.clear();
  const ctx = canvas.getContext('2d');
  ctx.font = 'bold 48px "Dancing Script", cursive';
  ctx.fillStyle = '#1a1a1a';
  ctx.textAlign = 'center';
  ctx.fillText(name, canvas.width / 2, canvas.height / 2 + 10);
});

// Clear signature
clearBtn.addEventListener('click', () => {
  signaturePad.clear();
  sigName.value = '<?= htmlspecialchars($user['client_name']) ?>';
  sigName.dispatchEvent(new Event('input'));
});

// Validate signature before submit
document.getElementById('editForm').addEventListener('submit', (e) => {
  if (signaturePad.isEmpty()) {
    alert('Signature is required.');
    e.preventDefault();
    return;
  }
  signatureData.value = signaturePad.toDataURL();
});

// ================== Add/Remove Inputs ==================
document.getElementById('addImage').addEventListener('click', () => {
  const div = document.createElement('div');
  div.classList.add('input-group', 'mb-2');
  div.innerHTML = `
    <input type="file" name="images[]" accept="image/jpeg,image/png" class="form-control" />
    <button type="button" class="btn btn-outline-danger remove-btn">❌</button>
  `;
  document.getElementById('imageInputs').appendChild(div);
});

document.getElementById('imageInputs').addEventListener('click', (e) => {
  if (e.target.classList.contains('remove-btn')) e.target.closest('.input-group').remove();
});

document.getElementById('addVideo').addEventListener('click', () => {
  const div = document.createElement('div');
  div.classList.add('input-group', 'mb-2');
  div.innerHTML = `
    <input type="file" name="videos[]" accept="video/mp4" class="form-control" />
    <button type="button" class="btn btn-outline-danger remove-btn">❌</button>
  `;
  document.getElementById('videoInputs').appendChild(div);
});

document.getElementById('videoInputs').addEventListener('click', (e) => {
  if (e.target.classList.contains('remove-btn')) e.target.closest('.input-group').remove();
});
</script>
