<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit; }
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>HealthFit — Login / Signup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/styles.css" />
</head>
<body class="auth-bg">
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card auth-card shadow-lg p-4" style="max-width:560px;width:100%">
      <?php if($flash): ?>
        <div class="alert alert-warning py-2"><?php echo htmlspecialchars($flash); ?></div>
      <?php endif; ?>
      <ul class="nav nav-pills mb-3" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login" type="button">Login</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#signup" type="button">Sign up</button></li>
      </ul>

      <div class="tab-content">
        <!-- Login -->
        <div class="tab-pane fade show active" id="login">
          <form method="post" action="../server/login_action.php" class="needs-validation" novalidate>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required />
              <div class="invalid-feedback">Enter a valid email.</div>
            </div>
            <div class="mb-2 position-relative">
              <label class="form-label">Password</label>
              <div class="password-wrap">
                <input type="password" name="password" class="form-control" minlength="6" required />
                <button type="button" class="toggle-pass" aria-label="Show/Hide password">👁</button>
              </div>
              <div class="invalid-feedback">Password is required.</div>
            </div>
            <button class="btn btn-primary w-100 mt-2">Login</button>
          </form>
        </div>

        <!-- Sign up -->
        <div class="tab-pane fade" id="signup">
          <form method="post" action="../server/register.php" class="needs-validation" novalidate>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label">First name</label>
                <input type="text" name="first_name" class="form-control" required />
              </div>
              <div class="col-6">
                <label class="form-label">Last name</label>
                <input type="text" name="last_name" class="form-control" required />
              </div>
            </div>
            <div class="mb-2 mt-2">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required />
            </div>
            <div class="mb-2">
              <label class="form-label">Password</label>
              <div class="password-wrap">
                <input id="signupPass" type="password" name="password" class="form-control" minlength="6" required />
                <button type="button" class="toggle-pass" aria-label="Show/Hide password">👁</button>
              </div>
              <div id="passStrength" class="form-text small">Strength: —</div>
            </div>
            <div class="mb-2">
              <label class="form-label">Confirm Password</label>
              <input id="signupPass2" type="password" class="form-control" minlength="6" required />
              <div class="invalid-feedback">Passwords must match.</div>
            </div>
            <div class="form-check mb-3">
              <input id="agree" class="form-check-input" type="checkbox" required>
              <label class="form-check-label" for="agree">I agree to the Terms</label>
              <div class="invalid-feedback">Please agree to continue.</div>
            </div>
            <button class="btn btn-success w-100">Create account</button>
          </form>
        </div>
      </div>

      <div class="text-center mt-3">
        <a href="index.html" class="small">← Back to site</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show/Hide password
    document.querySelectorAll('.toggle-pass').forEach(btn=>{
      btn.addEventListener('click', ()=>{
        const input = btn.previousElementSibling;
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    });

    // Strength meter (very simple)
    const pass = document.getElementById('signupPass');
    const pass2 = document.getElementById('signupPass2');
    const meter = document.getElementById('passStrength');
    function strength(t){
      let s = 0;
      if (t.length >= 8) s++;
      if (/[A-Z]/.test(t)) s++;
      if (/\d/.test(t)) s++;
      if (/[^A-Za-z0-9]/.test(t)) s++;
      return ['Weak','Okay','Good','Strong'][Math.max(0,s-1)] || '—';
    }
    pass && pass.addEventListener('input', ()=> meter.textContent = 'Strength: ' + strength(pass.value));
    pass2 && pass2.addEventListener('input', ()=>{
      pass2.setCustomValidity(pass2.value === pass.value ? '' : 'Mismatch');
    });

    // Bootstrap validation
    (function(){
      'use strict';
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(form=>{
        form.addEventListener('submit', (e)=>{
          if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  </script>
</body>
</html>
