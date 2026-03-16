<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login – Sample Form</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">

</head>
<body>

<!-- Brand Panel -->
<div class="brand-panel">
  <div class="brand-logo">
    <div class="brand-icon"><i class="fas fa-file-alt"></i></div>
    <div>
      <!-- <div class="brand-name">Sample Form</div>
      <div class="brand-sub">Online Assessment Platform</div> -->
    </div>
  </div>

  <div class="brand-body">
    <<!-- h1>Manage your<br><span>assessments</span><br>with ease.</h1>
    <p>A flexible platform designed for all types of online assessments and applicant management.</p> -->
    <div class="brand-features">
      <!-- <div class="feat-item"><div class="feat-dot"></div><span class="feat-text">Works for any form or assessment type</span></div>
      <div class="feat-item"><div class="feat-dot"></div><span class="feat-text">State & District dynamic dropdowns</span></div>
      <div class="feat-item"><div class="feat-dot"></div><span class="feat-text">Photo upload & applicant tracking</span></div>
      <div class="feat-item"><div class="feat-dot"></div><span class="feat-text">Session-protected admin access</span></div> -->
    </div>
  </div>

<!--   <div class="brand-footer">© {{ date('Y') }} Sample Form. All rights reserved.</div>
 --></div>

<!-- Form Panel -->
<div class="form-panel">
  <div class="form-box">
    <div class="form-head">
      <h2>Welcome back</h2>
      <p>Sign in to your admin account to continue</p>
    </div>

    <div id="alertBox" style="display:none"></div>

    <form id="loginForm">
      @csrf

      <div class="field">
        <label>Email Address</label>
        <div class="input-wrap">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" name="email" id="email" placeholder="admin@example.com">
        </div>
        <div class="field-error" id="email_error" style="display:none">
          <i class="fas fa-exclamation-circle"></i><span></span>
        </div>
      </div>

      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password" id="password" placeholder="Enter your password">
          <button type="button" class="eye-btn" id="eyeBtn">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
        <div class="field-error" id="password_error" style="display:none">
          <i class="fas fa-exclamation-circle"></i><span></span>
        </div>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <span id="btnText">Sign In</span>
        <i class="fas fa-arrow-right" id="btnIcon"></i>
      </button>
    </form>
  </div>
</div>

<script>
// Toggle password visibility
$('#eyeBtn').on('click', function () {
  const input = $('#password');
  const icon  = $('#eyeIcon');
  const isPwd = input.attr('type') === 'password';
  input.attr('type', isPwd ? 'text' : 'password');
  icon.toggleClass('fa-eye fa-eye-slash');
});

function showAlert(message, type) {
  const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
  $('#alertBox')
    .removeClass('alert-success alert-error')
    .addClass(type === 'success' ? 'alert-success' : 'alert-error')
    .html(`<i class="fas ${icon}"></i> ${message}`)
    .addClass('alert-box')
    .show();
}

function clearErrors() {
  $('.field-error').hide().find('span').text('');
  $('input').removeClass('is-invalid');
  $('#alertBox').hide();
}

function showFieldError(field, message) {
  $(`#${field}`).addClass('is-invalid');
  $(`#${field}_error`).show().find('span').text(message);
}

function setLoading(loading) {
  const btn = $('#loginBtn');
  btn.prop('disabled', loading);
  if (loading) {
    $('#btnText').text('Signing in...');
    $('#btnIcon').removeClass('fa-arrow-right').addClass('fa-spinner fa-spin');
  } else {
    $('#btnText').text('Sign In');
    $('#btnIcon').removeClass('fa-spinner fa-spin').addClass('fa-arrow-right');
  }
}

$('#loginForm').on('submit', function (e) {
  e.preventDefault();
  clearErrors();

  // Basic client-side check
  const email    = $('#email').val().trim();
  const password = $('#password').val();
  let hasError   = false;

  if (!email)    { showFieldError('email', 'Email is required.');    hasError = true; }
  if (!password) { showFieldError('password', 'Password is required.'); hasError = true; }
  if (hasError) return;

  setLoading(true);

  $.ajax({
    url: "{{ route('login.post') }}",
    type: 'POST',
    data: $(this).serialize(),
    success: function (res) {
      if (res.status === 'success') {
        showAlert(res.message, 'success');
        setTimeout(() => window.location.href = res.redirect, 900);
      } else {
        setLoading(false);
        showAlert(res.message, 'error');
      }
    },
    error: function (xhr) {
      setLoading(false);
      if (xhr.status === 422) {
        $.each(xhr.responseJSON.errors, function (field, messages) {
          showFieldError(field, messages[0]);
        });
      } else {
        showAlert('Something went wrong. Please try again.', 'error');
      }
    }
  });
});
</script>
</body>
</html>
