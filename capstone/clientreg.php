<?php
// Secure session + CSRF token
$isHttps = (
  (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
  (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);
session_set_cookie_params([
  'lifetime' => 0,
  'path'     => '/',
  'secure'   => $isHttps,
  'httponly' => true,
  'samesite' => 'Lax',
]);
session_start();
$_SESSION['csrf_reg'] = bin2hex(random_bytes(32));

// Pull flashed errors/old values (then clear)
$reg_errors = $_SESSION['reg_errors'] ?? [];
$reg_old    = $_SESSION['reg_old']    ?? [];
$reg_flash  = $_SESSION['reg_flash']  ?? '';
unset($_SESSION['reg_errors'], $_SESSION['reg_old'], $_SESSION['reg_flash']);

// Helpers
function invalid($field, $errors) { return isset($errors[$field]) ? ' is-invalid' : ''; }
function ariaInvalid($field, $errors) { return isset($errors[$field]) ? 'true' : 'false'; }
function errText($field, $errors) {
  if (!isset($errors[$field])) return '';
  return htmlspecialchars(implode(' ', $errors[$field]), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function old($field, $old, $default='') {
  return htmlspecialchars($old[$field] ?? $default, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Banico Law Office - Client Registration</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="creg.css"/>
</head>
<body>
  <div class="page-wrapper">
    <div class="illustrative-background" aria-hidden="true"></div>

    <div class="registration-container">
      <div class="logo-container">
        <img src="uploads/BLOLOGO.png" alt="Law Firm Logo" class="login-logo"/>
      </div>

      <h2 class="reg-title">
        <i class="bi bi-person-lines-fill me-2" aria-hidden="true"></i>
        CLIENT REGISTRATION
      </h2>

      <?php if ($reg_flash): ?>
        <div class="alert alert-danger mb-4" role="alert">
          <?= htmlspecialchars($reg_flash, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <p class="reg-intro">Please fill out the form below to register as a client.</p>
      <p class="reg-intro">Your information will be used to manage your account and provide you with our legal services.</p>

      <form id="registrationForm" method="POST" action="client_register_controller.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_reg'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

        <!-- First name -->
        <div class="mb-3">
          <label for="firstName" class="form-label">First Name: *</label>
          <div class="input-field-wrapper">
            <i class="bi bi-person input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('first_name',$reg_errors) ?>"
              id="firstName" name="first_name"
              placeholder="Juan"
              required pattern="[A-Za-z\s.\-]{1,50}" minlength="1" maxlength="50"
              aria-describedby="firstNameError" aria-invalid="<?= ariaInvalid('first_name',$reg_errors) ?>"
              value="<?= old('first_name',$reg_old) ?>"
              autocapitalize="words" autocomplete="given-name"
            >
          </div>
          <div class="error-message" id="firstNameError"><?= errText('first_name',$reg_errors) ?></div>
        </div>

        <!-- Middle initial -->
        <div class="mb-3">
          <label for="middleInitial" class="form-label">M.I. (Middle Initial): *</label>
          <div class="input-field-wrapper">
            <i class="bi bi-person input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('middle_initial',$reg_errors) ?>"
              id="middleInitial" name="middle_initial"
              placeholder="P" maxlength="1" pattern="[A-Za-z]"
              aria-describedby="middleInitialError" aria-invalid="<?= ariaInvalid('middle_initial',$reg_errors) ?>"
              value="<?= old('middle_initial',$reg_old) ?>"
              autocomplete="additional-name"
            >
          </div>
          <div class="error-message" id="middleInitialError"><?= errText('middle_initial',$reg_errors) ?></div>
        </div>

        <!-- Last name -->
        <div class="mb-3">
          <label for="lastName" class="form-label">Last Name: *</label>
          <div class="input-field-wrapper">
            <i class="bi bi-person input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('last_name',$reg_errors) ?>"
              id="lastName" name="last_name"
              placeholder="Dela Cruz"
              required pattern="[A-Za-z\s.\-]{1,50}" minlength="1" maxlength="50"
              aria-describedby="lastNameError" aria-invalid="<?= ariaInvalid('last_name',$reg_errors) ?>"
              value="<?= old('last_name',$reg_old) ?>"
              autocapitalize="words" autocomplete="family-name"
            >
          </div>
          <div class="error-message" id="lastNameError"><?= errText('last_name',$reg_errors) ?></div>
        </div>

        <!-- Home number -->
        <div class="mb-3">
          <label for="buildingNumber" class="form-label">Home Number:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-house input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('bldg_no',$reg_errors) ?>"
              id="buildingNumber" name="bldg_no"
              placeholder="123"
              required pattern="\d{1,10}" minlength="1" maxlength="10"
              aria-describedby="buildingNumberError" aria-invalid="<?= ariaInvalid('bldg_no',$reg_errors) ?>"
              value="<?= old('bldg_no',$reg_old) ?>"
              inputmode="numeric" autocomplete="address-line1"
            >
          </div>
          <div class="error-message" id="buildingNumberError"><?= errText('bldg_no',$reg_errors) ?></div>
        </div>

        <!-- Street -->
        <div class="mb-3">
          <label for="streetAddress" class="form-label">Street Name:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-geo-alt input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('street',$reg_errors) ?>"
              id="streetAddress" name="street"
              placeholder="Main St."
              required maxlength="100"
              aria-describedby="streetAddressError" aria-invalid="<?= ariaInvalid('street',$reg_errors) ?>"
              value="<?= old('street',$reg_old) ?>"
              autocomplete="address-line2"
            >
          </div>
          <div class="error-message" id="streetAddressError"><?= errText('street',$reg_errors) ?></div>
        </div>

        <!-- Province / City / Barangay -->
        <div class="mb-3 triple-row d-flex flex-column flex-md-row gap-3">
          <div class="flex-grow-1">
            <label for="province" class="form-label">Province:</label>
            <select
              id="province" name="region"
              class="form-select<?= invalid('region',$reg_errors) ?>"
              aria-invalid="<?= ariaInvalid('region',$reg_errors) ?>"
              required
              data-old="<?= old('region',$reg_old) ?>"
            >
              <option value="">Select Province</option>
            </select>
            <div class="error-message"><?= errText('region',$reg_errors) ?></div>
          </div>
          <div class="flex-grow-1">
            <label for="city" class="form-label">City:</label>
            <select
              id="city" name="city"
              class="form-select<?= invalid('city',$reg_errors) ?>"
              aria-invalid="<?= ariaInvalid('city',$reg_errors) ?>"
              required
              data-old="<?= old('city',$reg_old) ?>"
            >
              <option value="">Select City</option>
            </select>
            <div class="error-message"><?= errText('city',$reg_errors) ?></div>
          </div>
          <div class="flex-grow-1">
            <label for="barangay" class="form-label">Barangay:</label>
            <select
              id="barangay" name="barangay"
              class="form-select<?= invalid('barangay',$reg_errors) ?>"
              aria-invalid="<?= ariaInvalid('barangay',$reg_errors) ?>"
              required
              data-old="<?= old('barangay',$reg_old) ?>"
            >
              <option value="">Select Barangay</option>
            </select>
            <div class="error-message"><?= errText('barangay',$reg_errors) ?></div>
          </div>
        </div>

        <!-- Zip -->
        <div class="mb-3">
          <label for="zipCode" class="form-label">Zip Code:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-postcard input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('zip_code',$reg_errors) ?>"
              id="zipCode" name="zip_code"
              placeholder="1870" required readonly pattern="\d{4}" maxlength="4"
              aria-describedby="zipCodeError" aria-invalid="<?= ariaInvalid('zip_code',$reg_errors) ?>"
              value="<?= old('zip_code',$reg_old) ?>"
              inputmode="numeric"
            >
          </div>
          <div class="error-message" id="zipCodeError"><?= errText('zip_code',$reg_errors) ?></div>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label for="email" class="form-label">E-mail Address:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
            <input
              type="email"
              class="form-control<?= invalid('email',$reg_errors) ?>"
              id="email" name="email"
              placeholder="juan.delacruz@gmail.com"
              required pattern="^[^\s@]+@(yahoo|gmail)\.com$" maxlength="254"
              aria-describedby="emailError" aria-invalid="<?= ariaInvalid('email',$reg_errors) ?>"
              value="<?= old('email',$reg_old) ?>"
              autocomplete="email"
            >
          </div>
          <div class="error-message" id="emailError"><?= errText('email',$reg_errors) ?></div>
        </div>

        <!-- Home/Office -->
        <div class="mb-3">
          <label for="homeOfficeNumber" class="form-label">Home/Office Number:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-telephone input-icon" aria-hidden="true"></i>
            <input
              type="text"
              class="form-control<?= invalid('home_office_no',$reg_errors) ?>"
              id="homeOfficeNumber" name="home_office_no"
              placeholder="0281234567" pattern="\d{7,11}" maxlength="11"
              aria-describedby="homeOfficeNumberError" aria-invalid="<?= ariaInvalid('home_office_no',$reg_errors) ?>"
              value="<?= old('home_office_no',$reg_old) ?>"
              inputmode="numeric" autocomplete="tel"
            >
          </div>
          <div class="error-message" id="homeOfficeNumberError"><?= errText('home_office_no',$reg_errors) ?></div>
        </div>

        <!-- Cellphone -->
        <div class="mb-3">
          <label for="cellphoneNumber" class="form-label">Cellphone Number:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-phone input-icon" aria-hidden="true"></i>
            <input
              type="tel"
              class="form-control<?= invalid('cellphone_no',$reg_errors) ?>"
              id="cellphoneNumber" name="cellphone_no"
              placeholder="09171234567" required pattern="\d{7,11}" maxlength="11"
              aria-describedby="cellphoneNumberError" aria-invalid="<?= ariaInvalid('cellphone_no',$reg_errors) ?>"
              value="<?= old('cellphone_no',$reg_old) ?>"
              inputmode="numeric" autocomplete="tel-national"
            >
          </div>
          <div class="error-message" id="cellphoneNumberError"><?= errText('cellphone_no',$reg_errors) ?></div>
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label for="password" class="form-label">Password:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-lock input-icon" aria-hidden="true"></i>
            <input
              type="password"
              class="form-control<?= invalid('password',$reg_errors) ?>"
              id="password" name="password"
              placeholder="8–12 chars, 1 upper, 1 lower, 1 digit, 1 symbol"
              required minlength="8" maxlength="12"
              pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^\w\s]).{8,12}"
              aria-describedby="passwordError" aria-invalid="<?= ariaInvalid('password',$reg_errors) ?>"
            >
            <button type="button" class="toggle-password" id="togglePassword1" aria-label="Show password" aria-pressed="false" title="Show/Hide password">
              <i class="bi bi-eye-slash" aria-hidden="true"></i>
            </button>
          </div>
          <div class="error-message" id="passwordError"><?= errText('password',$reg_errors) ?></div>
        </div>

        <!-- Confirm -->
        <div class="mb-3">
          <label for="confirmPassword" class="form-label">Confirm Password:</label>
          <div class="input-field-wrapper">
            <i class="bi bi-lock input-icon" aria-hidden="true"></i>
            <input
              type="password"
              class="form-control<?= invalid('confirm_password',$reg_errors) ?>"
              id="confirmPassword" name="confirm_password"
              placeholder="Re-enter your password"
              required minlength="8" maxlength="12"
              aria-describedby="confirmPasswordError" aria-invalid="<?= ariaInvalid('confirm_password',$reg_errors) ?>"
            >
            <button type="button" class="toggle-password" id="togglePassword2" aria-label="Show password" aria-pressed="false" title="Show/Hide password">
              <i class="bi bi-eye-slash" aria-hidden="true"></i>
            </button>
          </div>
          <div class="error-message" id="confirmPasswordError"><?= errText('confirm_password',$reg_errors) ?></div>
        </div>

        <!-- Privacy -->
        <div class="privacy-agreement form-check mb-2">
          <input
            type="checkbox"
            class="form-check-input<?= invalid('agreed_to_terms',$reg_errors) ?>"
            id="agreePrivacy" name="agreed_to_terms"
            <?= (old('agreed_to_terms',$reg_old)==='1' ? 'checked' : '') ?>
            aria-invalid="<?= ariaInvalid('agreed_to_terms',$reg_errors) ?>"
            required
          >
          <label class="form-check-label" for="agreePrivacy">I agree with the <a href="privacypolicy.php" id="openPrivacy" target="_blank" class="link-text">Privacy Policy</a></label>
        </div>
        <div class="privacy-error" id="privacyError"><?= errText('agreed_to_terms',$reg_errors) ?></div>

        <button type="submit" class="btn btn-illustrative-2d w-100 mt-3">
          <i class="bi bi-person-plus me-1"></i>Register
        </button>

        <p class="text-center mt-4 mb-0">
          <span class="link-text">Already have an account? </span>
          <a href="login.php" class="link-text fw-semibold"><i class="bi bi-box-arrow-in-right me-1"></i>Login Here</a>
        </p>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="cbz.js"></script>
  <script>
    // ---------- Restore-old values for selects after cbz.js populates options ----------
    function setSelectValue(selectEl, value) {
      if (!selectEl || !value) return false;
      const opt = Array.from(selectEl.options).find(o => o.value == value);
      if (opt) {
        selectEl.value = value;
        // fire change so cbz.js can cascade (province -> city -> barangay -> zip)
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
        return true;
      }
      return false;
    }
    function restoreLocationSelections() {
      const province  = document.getElementById('province');
      const city      = document.getElementById('city');
      const barangay  = document.getElementById('barangay');

      const wantedRegion   = province?.dataset.old   || '';
      const wantedCity     = city?.dataset.old       || '';
      const wantedBarangay = barangay?.dataset.old   || '';

      if (!wantedRegion && !wantedCity && !wantedBarangay) return;

      let tries = 0;
      const MAX_TRIES = 40; // ~2s (40 * 50ms)
      const timer = setInterval(() => {
        tries++;

        const okRegion = setSelectValue(province, wantedRegion);
        const okCity   = setSelectValue(city, wantedCity);
        const okBrgy   = setSelectValue(barangay, wantedBarangay);

        if ((okRegion || !wantedRegion) &&
            (okCity   || !wantedCity)   &&
            (okBrgy   || !wantedBarangay)) {
          clearInterval(timer);
        } else if (tries >= MAX_TRIES) {
          clearInterval(timer);
        }
      }, 50);
    }

    // ---------- Input filters you requested ----------
    function titleCaseWords(str) {
      // Lowercase then capitalize first letter of each word (space or hyphen separated)
      str = str.toLowerCase();
      // capitalize after start or after space/hyphen
      return str.replace(/(^|[ -])([a-z])/g, (m, p1, p2) => p1 + p2.toUpperCase());
    }

    function bindNameAutoFormat(input) {
      if (!input) return;
      input.addEventListener('input', () => {
        // block numbers while typing and keep letters, space, dot, hyphen only
        const raw = input.value;
        const cleaned = raw.replace(/[^A-Za-z.\- ]+/g, '');
        input.value = titleCaseWords(cleaned);
      });
      // optional: on blur, trim spaces
      input.addEventListener('blur', () => {
        input.value = input.value.trim().replace(/\s+/g,' ');
      });
    }

    function bindNumericOnly(input, maxLen) {
      if (!input) return;
      input.addEventListener('input', () => {
        let v = input.value.replace(/\D+/g, '');
        if (typeof maxLen === 'number') v = v.slice(0, maxLen);
        input.value = v;
      });
      input.addEventListener('paste', (e) => {
        e.preventDefault();
        let text = (e.clipboardData || window.clipboardData).getData('text');
        text = text.replace(/\D+/g, '');
        if (typeof maxLen === 'number') text = text.slice(0, maxLen);
        document.execCommand('insertText', false, text);
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      // Focus first invalid field or Last Name by default
      const firstInvalid = document.querySelector('.is-invalid');
      if (firstInvalid) {
        firstInvalid.focus({preventScroll:true});
        firstInvalid.scrollIntoView({behavior:'smooth', block:'center'});
      } else {
        document.getElementById('lastName')?.focus();
      }

      // Middle initial: restrict to 1 uppercase letter
      const mi = document.getElementById('middleInitial');
      mi?.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '').slice(0, 1);
      });

      // Show/Hide Passwords
      [{btn:'togglePassword1', field:'password'}, {btn:'togglePassword2', field:'confirmPassword'}].forEach(({btn,field})=>{
        const b=document.getElementById(btn), f=document.getElementById(field);
        if(b&&f){ b.addEventListener('click',function(){
          const show = f.getAttribute('type') !== 'text';
          f.setAttribute('type', show?'text':'password');
          const icon=this.querySelector('i');
          icon.classList.toggle('bi-eye', show);
          icon.classList.toggle('bi-eye-slash', !show);
          this.setAttribute('aria-pressed', String(show));
          this.setAttribute('aria-label', show?'Hide password':'Show password');
        });}
      });

      // Restore Province/City/Barangay from previous submission
      restoreLocationSelections();

      // === Apply your requested validations ===
      bindNameAutoFormat(document.getElementById('firstName'));
      bindNameAutoFormat(document.getElementById('lastName'));

      // Home number: digits only (max 10 per maxlength)
      bindNumericOnly(document.getElementById('buildingNumber'), 10);

      // Home/Office number: digits only (max 11)
      bindNumericOnly(document.getElementById('homeOfficeNumber'), 11);

      // Cellphone number: digits only (max 11)
      bindNumericOnly(document.getElementById('cellphoneNumber'), 11);
    });
  </script>

  <!-- Privacy Policy Modal -->
<div id="ppModal" class="pp-modal" aria-hidden="true">
  <div class="pp-modal__backdrop" data-close="true"></div>

  <div class="pp-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="ppModalTitle">
    <header class="pp-modal__header">
      <h3 id="ppModalTitle" class="pp-modal__title">
        <!-- file-contract icon -->
        <svg class="pp-icon" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M7 2h8l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
          <path d="M15 2v4h4M8 9h8M8 13h8M8 17h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        Privacy Policy
      </h3>
      <button type="button" class="pp-modal__close" id="ppCloseBtn" aria-label="Close privacy policy">
        &times;
      </button>
    </header>

    <div class="pp-modal__body">
      <iframe id="ppFrame" class="pp-modal__frame" title="Privacy Policy"
              src="about:blank" loading="lazy" referrerpolicy="no-referrer"></iframe>
    </div>
  </div>
</div>

<script>
  (function () {
    const link      = document.getElementById('openPrivacy');
    const modal     = document.getElementById('ppModal');
    const iframe    = document.getElementById('ppFrame');
    const closeBtn  = document.getElementById('ppCloseBtn');
    let lastFocus   = null;

    function openModal(e){
      if (e) e.preventDefault();
      lastFocus = document.activeElement;
      iframe.src = 'privacy_policy_embed.php'
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden','false');
      // wait a tick then focus the title for screen readers
      setTimeout(()=> closeBtn.focus(), 50);
      document.body.style.overflow = 'hidden';
    }
    function closeModal(){
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden','true');
      document.body.style.overflow = '';
      // unload document to stop background network/JS
      iframe.src = 'about:blank';
      if (lastFocus) lastFocus.focus();
    }

    if (link){
      link.addEventListener('click', openModal);
      link.addEventListener('keydown', (e)=> {
        if (e.key === 'Enter' || e.key === ' ') { openModal(e); }
      });
    }
    closeBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e)=> {
      if (e.target.dataset.close === 'true') closeModal();
    });
    window.addEventListener('keydown', (e)=> {
      if (modal.classList.contains('is-open') && e.key === 'Escape') closeModal();
    });
  })();
</script>

</body>
</html>
