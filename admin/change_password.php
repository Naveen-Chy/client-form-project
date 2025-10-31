<?php
if ($_POST) {
    $new_pass = $_POST['new_password'];
    $hash = password_hash($new_pass, PASSWORD_DEFAULT);
    echo "<div style='background:#d4edda;padding:20px;border-radius:10px;font-family:Arial;'>
            <h3>नया Hash:</h3>
            <textarea style='width:100%;height:100px;font-family:monospace;'>$hash</textarea>
            <p><strong>Password:</strong> $new_pass</p>
          </div>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Password Hash Generator</title></head>
<body style="font-family:Arial;background:#f8f9fa;padding:50px;">
  <div style="max-width:500px;margin:auto;background:white;padding:30px;border-radius:15px;box-shadow:0 0 20px rgba(0,0,0,0.1);">
    <h2>Password Hash Banao</h2>
    <form method="POST">
      <input type="text" name="new_password" placeholder="Naya password daalo" 
             class="form-control mb-3" required>
      <button type="submit" class="btn btn-success w-100">Hash Banao</button>
    </form>
  </div>
</body>
</html>