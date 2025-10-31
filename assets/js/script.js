// ===== Elements =====
const form = document.getElementById('clientForm');
const sigName = document.getElementById('sigName');
const canvas = document.getElementById('signatureCanvas');
const clearBtn = document.getElementById('clearSig');
const signatureData = document.getElementById('signatureData');

// ===== Create Signature Pad =====
const signaturePad = new SignaturePad(canvas, { backgroundColor: 'white', penColor: 'black' });

// ===== Resize Canvas =====
function resizeCanvas() {
  const ratio = Math.max(window.devicePixelRatio || 1, 1);
  canvas.width = canvas.offsetWidth * ratio;
  canvas.height = canvas.offsetHeight * ratio;
  canvas.getContext('2d').scale(ratio, ratio);
  signaturePad.clear();
}
window.onresize = resizeCanvas;
resizeCanvas();

// ===== Auto Signature by Typing Name =====
sigName.addEventListener('input', () => {
  const name = sigName.value.trim();
  if (!name) return signaturePad.clear();
  const ctx = canvas.getContext('2d');
  signaturePad.clear();
  ctx.font = 'bold 48px "Dancing Script", cursive';
  ctx.fillStyle = '#000';
  ctx.textAlign = 'center';
  ctx.fillText(name, canvas.width / 2, canvas.height / 2 + 10);
});

// ===== Clear Signature =====
clearBtn.addEventListener('click', () => {
  signaturePad.clear();
  sigName.value = '';
});

// ===== Fetch & Store Client IP Address =====
let clientIP = '';
fetch('https://api.ipify.org?format=json')
  .then(res => res.json())
  .then(data => {
    clientIP = data.ip;

    // Hidden field for IP (auto-create if not exists)
    let ipInput = document.getElementById('ip_address');
    if (!ipInput) {
      ipInput = document.createElement('input');
      ipInput.type = 'hidden';
      ipInput.name = 'ip_address';
      ipInput.id = 'ip_address';
      form.appendChild(ipInput);
    }
    ipInput.value = clientIP;
  })
  .catch(err => console.error('IP fetch failed:', err));

// ===== Form Submit =====
form.addEventListener('submit', e => {
  if (signaturePad.isEmpty() && !sigName.value) {
    alert('Please sign or type your name');
    e.preventDefault();
    return;
  }

  // Add signature image
  signatureData.value = signaturePad.toDataURL();

  // Add IP to form (safety)
  const ipField = document.getElementById('ip_address');
  if (ipField && !ipField.value) ipField.value = clientIP;

  // Ensure absolute action path
  if (form.action.indexOf(BASE_URL) === -1) {
    form.action = BASE_URL + "submit.php";
  }
});

// ===== Add & Remove Image Inputs =====
document.getElementById('addImage').addEventListener('click', function() {
  const div = document.createElement('div');
  div.className = 'd-flex gap-2 mb-2 align-items-center';
  div.innerHTML = `
    <input type="file" name="images[]" accept="image/jpeg,image/png" class="form-control">
    <button type="button" class="btn btn-danger btn-sm remove-btn">Remove</button>`;
  document.getElementById('imageInputs').appendChild(div);
});

// ===== Add & Remove Video Inputs =====
document.getElementById('addVideo').addEventListener('click', function() {
  const div = document.createElement('div');
  div.className = 'd-flex gap-2 mb-2 align-items-center';
  div.innerHTML = `
    <input type="file" name="videos[]" accept="video/mp4" class="form-control">
    <button type="button" class="btn btn-danger btn-sm remove-btn">Remove</button>`;
  document.getElementById('videoInputs').appendChild(div);
});

// ===== Remove Button Functionality =====
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('remove-btn')) {
    e.target.parentElement.remove();
  }
});
