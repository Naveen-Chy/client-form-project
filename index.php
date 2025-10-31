<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Client Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="assets/css/style.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="favicon.png">
</head>

<body class="text-white bg_images_part">
  <div class="container py-5">
    <div class="Client_Information shadow-lg border-0 rounded-4 overflow-hidden ct_width">
      <div class="card-header  text-center py-3">
        <h4 class="mb-0">Client Information Form</h4>
      </div>
      <div class="card-body p-5 text-dark">
        <form id="clientForm" enctype="multipart/form-data" autocomplete="off" action="submit.php" method="POST"
          class="needs-validation" novalidate>

          <!-- Personal Info -->
          <div class="row g-3 mb-4">

            <div class="col-md-6 col-lg-4 col-sm-12">
              <label class="form-label fw-bold">Your Name *</label>
              <input type="text" name="client_name" placeholder="Your Name *" autocomplete="off"
                class="form-control form-control-lg" required />
            </div>

            <div class="col-md-6 col-lg-4 col-sm-12">
              <label class="form-label fw-bold">Father's Name *</label>
              <input type="text" name="father_name" placeholder="Father's Name *" autocomplete="off"
                class="form-control form-control-lg" required />
            </div>

            <div class="col-md-6 col-lg-4 col-sm-12">
              <label class="form-label fw-bold">Date of Birth *</label>
              <input type="date" name="dob" placeholder="Date of Birth *" autocomplete="off"
                class="form-control form-control-lg" required />
            </div>

            <div class="col-md-6 col-lg-4 col-sm-12">
              <label class="form-label fw-bold">Region Country *</label>
              <select name="country" class="form-select form-select-lg" required>
                <option value="" disabled selected hidden>-- Select Country --</option>
                <option value="Afghanistan">Afghanistan</option>
                <option value="Albania">Albania</option>
                <option value="Andorra">Andorra</option>
                <option value="Angola">Angola</option>
                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                <option value="Argentina">Argentina</option>
                <option value="Armenia">Armenia</option>
                <option value="Australia">Australia</option>
                <option value="Austria">Austria</option>
                <option value="Azerbaijan">Azerbaijan</option>
                <option value="Bahamas">Bahamas</option>
                <option value="Bahrain">Bahrain</option>
                <option value="Bangladesh">Bangladesh</option>
                <option value="Barbados">Barbados</option>
                <option value="Belarus">Belarus</option>
                <option value="Belgium">Belgium</option>
                <option value="Belize">Belize</option>
                <option value="Benin">Benin</option>
                <option value="Bhutan">Bhutan</option>
                <option value="Bolivia">Bolivia</option>
                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                <option value="Botswana">Botswana</option>
                <option value="Brazil">Brazil</option>
                <option value="Brunei">Brunei</option>
                <option value="Bulgaria">Bulgaria</option>
                <option value="Burkina Faso">Burkina Faso</option>
                <option value="Burundi">Burundi</option>
                <option value="Cambodia">Cambodia</option>
                <option value="Cameroon">Cameroon</option>
                <option value="Canada">Canada</option>
                <option value="Cape Verde">Cape Verde</option>
                <option value="Central African Republic">Central African Republic</option>
                <option value="Chad">Chad</option>
                <option value="Chile">Chile</option>
                <option value="China">China</option>
                <option value="Colombia">Colombia</option>
                <option value="Comoros">Comoros</option>
                <option value="Congo (Brazzaville)">Congo (Brazzaville)</option>
                <option value="Congo (Kinshasa)">Congo (Kinshasa)</option>
                <option value="Costa Rica">Costa Rica</option>
                <option value="Croatia">Croatia</option>
                <option value="Cuba">Cuba</option>
                <option value="Cyprus">Cyprus</option>
                <option value="Czech Republic">Czech Republic</option>
                <option value="Denmark">Denmark</option>
                <option value="Djibouti">Djibouti</option>
                <option value="Dominica">Dominica</option>
                <option value="Dominican Republic">Dominican Republic</option>
                <option value="Ecuador">Ecuador</option>
                <option value="Egypt">Egypt</option>
                <option value="El Salvador">El Salvador</option>
                <option value="Equatorial Guinea">Equatorial Guinea</option>
                <option value="Eritrea">Eritrea</option>
                <option value="Estonia">Estonia</option>
                <option value="Eswatini">Eswatini</option>
                <option value="Ethiopia">Ethiopia</option>
                <option value="Fiji">Fiji</option>
                <option value="Finland">Finland</option>
                <option value="France">France</option>
                <option value="Gabon">Gabon</option>
                <option value="Gambia">Gambia</option>
                <option value="Georgia">Georgia</option>
                <option value="Germany">Germany</option>
                <option value="Ghana">Ghana</option>
                <option value="Greece">Greece</option>
                <option value="Grenada">Grenada</option>
                <option value="Guatemala">Guatemala</option>
                <option value="Guinea">Guinea</option>
                <option value="Guinea-Bissau">Guinea-Bissau</option>
                <option value="Guyana">Guyana</option>
                <option value="Haiti">Haiti</option>
                <option value="Honduras">Honduras</option>
                <option value="Hungary">Hungary</option>
                <option value="Iceland">Iceland</option>
                <option value="India">India</option>
                <option value="Indonesia">Indonesia</option>
                <option value="Iran">Iran</option>
                <option value="Iraq">Iraq</option>
                <option value="Ireland">Ireland</option>
                <option value="Israel">Israel</option>
                <option value="Italy">Italy</option>
                <option value="Jamaica">Jamaica</option>
                <option value="Japan">Japan</option>
                <option value="Jordan">Jordan</option>
                <option value="Kazakhstan">Kazakhstan</option>
                <option value="Kenya">Kenya</option>
                <option value="Kiribati">Kiribati</option>
                <option value="Kuwait">Kuwait</option>
                <option value="Kyrgyzstan">Kyrgyzstan</option>
                <option value="Laos">Laos</option>
                <option value="Latvia">Latvia</option>
                <option value="Lebanon">Lebanon</option>
                <option value="Lesotho">Lesotho</option>
                <option value="Liberia">Liberia</option>
                <option value="Libya">Libya</option>
                <option value="Liechtenstein">Liechtenstein</option>
                <option value="Lithuania">Lithuania</option>
                <option value="Luxembourg">Luxembourg</option>
                <option value="Madagascar">Madagascar</option>
                <option value="Malawi">Malawi</option>
                <option value="Malaysia">Malaysia</option>
                <option value="Maldives">Maldives</option>
                <option value="Mali">Mali</option>
                <option value="Malta">Malta</option>
                <option value="Marshall Islands">Marshall Islands</option>
                <option value="Mauritania">Mauritania</option>
                <option value="Mauritius">Mauritius</option>
                <option value="Mexico">Mexico</option>
                <option value="Micronesia">Micronesia</option>
                <option value="Moldova">Moldova</option>
                <option value="Monaco">Monaco</option>
                <option value="Mongolia">Mongolia</option>
                <option value="Montenegro">Montenegro</option>
                <option value="Morocco">Morocco</option>
                <option value="Mozambique">Mozambique</option>
                <option value="Myanmar">Myanmar</option>
                <option value="Namibia">Namibia</option>
                <option value="Nauru">Nauru</option>
                <option value="Nepal">Nepal</option>
                <option value="Netherlands">Netherlands</option>
                <option value="New Zealand">New Zealand</option>
                <option value="Nicaragua">Nicaragua</option>
                <option value="Niger">Niger</option>
                <option value="Nigeria">Nigeria</option>
                <option value="North Korea">North Korea</option>
                <option value="North Macedonia">North Macedonia</option>
                <option value="Norway">Norway</option>
                <option value="Oman">Oman</option>
                <option value="Pakistan">Pakistan</option>
                <option value="Palau">Palau</option>
                <option value="Panama">Panama</option>
                <option value="Papua New Guinea">Papua New Guinea</option>
                <option value="Paraguay">Paraguay</option>
                <option value="Peru">Peru</option>
                <option value="Philippines">Philippines</option>
                <option value="Poland">Poland</option>
                <option value="Portugal">Portugal</option>
                <option value="Qatar">Qatar</option>
                <option value="Romania">Romania</option>
                <option value="Russia">Russia</option>
                <option value="Rwanda">Rwanda</option>
                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                <option value="Saint Lucia">Saint Lucia</option>
                <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                <option value="Samoa">Samoa</option>
                <option value="San Marino">San Marino</option>
                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                <option value="Saudi Arabia">Saudi Arabia</option>
                <option value="Senegal">Senegal</option>
                <option value="Serbia">Serbia</option>
                <option value="Seychelles">Seychelles</option>
                <option value="Sierra Leone">Sierra Leone</option>
                <option value="Singapore">Singapore</option>
                <option value="Slovakia">Slovakia</option>
                <option value="Slovenia">Slovenia</option>
                <option value="Solomon Islands">Solomon Islands</option>
                <option value="Somalia">Somalia</option>
                <option value="South Africa">South Africa</option>
                <option value="South Korea">South Korea</option>
                <option value="South Sudan">South Sudan</option>
                <option value="Spain">Spain</option>
                <option value="Sri Lanka">Sri Lanka</option>
                <option value="Sudan">Sudan</option>
                <option value="Suriname">Suriname</option>
                <option value="Sweden">Sweden</option>
                <option value="Switzerland">Switzerland</option>
                <option value="Syria">Syria</option>
                <option value="Taiwan">Taiwan</option>
                <option value="Tajikistan">Tajikistan</option>
                <option value="Tanzania">Tanzania</option>
                <option value="Thailand">Thailand</option>
                <option value="Timor-Leste">Timor-Leste</option>
                <option value="Togo">Togo</option>
                <option value="Tonga">Tonga</option>
                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                <option value="Tunisia">Tunisia</option>
                <option value="Turkey">Turkey</option>
                <option value="Turkmenistan">Turkmenistan</option>
                <option value="Tuvalu">Tuvalu</option>
                <option value="Uganda">Uganda</option>
                <option value="Ukraine">Ukraine</option>
                <option value="United Arab Emirates">United Arab Emirates</option>
                <option value="United Kingdom">United Kingdom</option>
                <option value="United States">United States</option>
                <option value="Uruguay">Uruguay</option>
                <option value="Uzbekistan">Uzbekistan</option>
                <option value="Vanuatu">Vanuatu</option>
                <option value="Vatican City">Vatican City</option>
                <option value="Venezuela">Venezuela</option>
                <option value="Vietnam">Vietnam</option>
                <option value="Yemen">Yemen</option>
                <option value="Zambia">Zambia</option>
              </select>
            </div>

            <div class="col-md-6 col-lg-4 col-sm-12">
              <label class="form-label fw-bold">City *</label>
              <input type="text" name="city" placeholder="City *" autocomplete="off"
                class="form-control form-control-lg" required />
            </div>

            <div class="col-md-6 col-lg-4 col-sm-12">
              <label class="form-label fw-bold">Address *</label>
              <input type="text" name="address" placeholder="Address *" autocomplete="off"
                class="form-control form-control-lg" required />
            </div>

            <div class="col-md-12 col-lg-12 col-sm-12">
              <!-- Image Upload Section -->
              <div id="imageSection" class="upload-box p-3 border rounded relative">
                <label class="form-label fw-bold">Upload Images (JPG/PNG, max 5MB each) *</label>
                <div id="imageInputs">
                  <div class="d-flex gap-2 mb-2 align-items-center">
                    <input type="file" name="images[]" accept="image/jpeg,image/png" class="form-control" required>
                  </div>
                </div>
                <button type="button" id="addImage"
                  class="btn btn-outline-primary btn-sm mt-2 mt-3 text-center Clear_fix" style="top: 10px;">+ Add More
                  Photo</button>
              </div>
            </div>

            <div class="col-md-12 col-lg-12 col-sm-12">
              <!-- Video Upload Section -->
              <div id="videoSection" class="upload-box p-3 border rounded relative">
                <label class="form-label fw-bold">Upload Videos (MP4, max 50MB each)</label>
                <div id="videoInputs">
                  <div class="d-flex gap-2 mb-2 align-items-center">
                    <input type="file" name="videos[]" accept="video/mp4" class="form-control">
                  </div>
                </div>
                <button type="button" id="addVideo"
                  class="btn btn-outline-primary btn-sm mt-2 mt-3 text-center Clear_fix" style="top: 10px;">+ Add More
                  Video</button>
              </div>
            </div>

            <div class="col-md-12 col-lg-12 col-sm-12">
              <!-- Signature -->
              <div class="mb-4">
                <label class="form-label fw-bold">Type your name → Signature will be generated *</label>
                <input type="text" id="sigName" autocomplete="off" class="form-control form-control-lg"
                  placeholder="Type your name here" required />
              </div>

              <div class="signature-container mb-2 p-4 border rounded bg-light Clear relative">
                <canvas id="signatureCanvas" class="border rounded w-100"></canvas>
                <div class="mt-3 text-center Clear_fix">
                  <button type="button" id="clearSig" class="btn btn-outline-danger">Clear Signature</button>
                </div>
              </div>

              <input type="hidden" name="signature" id="signatureData" />
              <input type="hidden" name="video_path" id="mediaTypeHidden" />
            </div>
            <!-- Checkbox -->
            <div class="form-check mb-0">
              <input type="checkbox" name="no_trouble" value="1" autocomplete="off" class="form-check-input"
                id="troubleCheck" required />
              <label class="form-check-label fw-bold" for="troubleCheck" class="Travelism">
                I hereby give my consent solemnly that www.lockyourtrip.com / Bulls Travelism Private Limited can use my
                or my family's uploaded videos/images on their social media handles for promotional purposes. I do not
                have any objection to it.
              </label>
            </div>
            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/signature_pad@5.0.10/dist/signature_pad.umd.min.js"></script>
  <script>
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("clientForm");

  // Function to show error message under field
  function showError(input, message) {
    let error = input.parentElement.querySelector(".error-message");
    if (!error) {
      error = document.createElement("div");
      error.className = "error-message text-danger mt-1 small";
      input.parentElement.appendChild(error);
    }
    error.textContent = message;
    input.classList.add("is-invalid");
  }

  // Remove error when corrected
  function clearError(input) {
    const error = input.parentElement.querySelector(".error-message");
    if (error) error.remove();
    input.classList.remove("is-invalid");
  }

  form.addEventListener("submit", function (e) {
    let valid = true;

    // Reset all previous errors
    form.querySelectorAll(".error-message").forEach((el) => el.remove());
    form.querySelectorAll(".is-invalid").forEach((el) => el.classList.remove("is-invalid"));

    const name = form.querySelector("[name='client_name']");
    const father = form.querySelector("[name='father_name']");
    const dob = form.querySelector("[name='dob']");
    const country = form.querySelector("[name='country']");
    const city = form.querySelector("[name='city']");
    const address = form.querySelector("[name='address']");
    const images = form.querySelectorAll("input[name='images[]']");
    const videos = form.querySelectorAll("input[name='videos[]']");
    const checkbox = form.querySelector("[name='no_trouble']");
    const sigName = document.getElementById("sigName");
    const signatureData = document.getElementById("signatureData");

    // --- Name ---
    if (!name.value.trim()) {
      showError(name, "Please enter your full name");
      valid = false;
    } else if (!/^[a-zA-Z\s]{3,50}$/.test(name.value.trim())) {
      showError(name, "Name must be letters only (3–50 chars)");
      valid = false;
    }

    // --- Father's Name ---
    if (!father.value.trim()) {
      showError(father, "Please enter father's name");
      valid = false;
    } else if (!/^[a-zA-Z\s]{3,50}$/.test(father.value.trim())) {
      showError(father, "Invalid father's name");
      valid = false;
    }

    // --- DOB ---
    if (!dob.value) {
      showError(dob, "Please select your date of birth");
      valid = false;
    }

    // --- Country ---
    if (!country.value) {
      showError(country, "Please select your country");
      valid = false;
    }

    // --- City ---
    if (!city.value.trim()) {
      showError(city, "Please enter your city");
      valid = false;
    }

    // --- Address ---
    if (!address.value.trim()) {
      showError(address, "Please enter your address");
      valid = false;
    }

    // --- Images ---
    if (images.length === 0 || !images[0].value) {
      showError(images[0], "Please upload at least one image");
      valid = false;
    }

    // --- Videos ---
    // if (videos.length === 0 || !videos[0].value) {
    //   showError(videos[0], "Please upload at least one video");
    //   valid = false;
    // }

    // --- Signature ---
    if (!sigName.value.trim() && (!signatureData.value || signatureData.value.trim() === "")) {
      showError(sigName, "Please sign or type your name");
      valid = false;
    }

    // --- Checkbox ---
    const checkboxWrapper = checkbox.closest(".form-check");
    let checkboxError = checkboxWrapper.querySelector(".error-message");
    if (!checkbox.checked) {
      if (!checkboxError) {
        checkboxError = document.createElement("div");
        checkboxError.className = "error-message text-danger mt-1 small";
        checkboxWrapper.appendChild(checkboxError);
      }
      checkboxError.textContent = "You must agree before submitting";
      valid = false;
    } else if (checkboxError) {
      checkboxError.remove();
    }

    if (!valid) {
      e.preventDefault();
      window.scrollTo({ top: 100, behavior: "smooth" });
    }
  });

  // Remove error message on input change
  form.querySelectorAll("input, select, textarea").forEach((input) => {
    input.addEventListener("input", () => clearError(input));
  });
});
</script>

  <script src="assets/js/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>

</html>