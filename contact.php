<?php
session_start();
include 'db.php';
$message_status = "";

// PHP Server-Side Validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $dob      = trim($_POST['dob']);
    $country  = trim($_POST['country']);
    $state    = trim($_POST['state'] ?? '');
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $issues_array = $_POST['issues'] ?? [];
    $issues = implode(", ", (array)$issues_array);

    // Validation chain
    if (empty($fullname) || empty($email) || empty($phone) || empty($dob) || empty($country) || empty($password)) {
        $message_status = "<p class='msg error'>All compulsory fields are required!</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_status = "<p class='msg error'>Invalid email format!</p>";
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $message_status = "<p class='msg error'>Phone number must be exactly 10 digits!</p>";
    } elseif ($password !== $confirm) {
        $message_status = "<p class='msg error'>Passwords do not match!</p>";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?`~])[^\s]{8,}$/', $password)) {
        $message_status = "<p class='msg error'>Password must be at least 8 characters, include uppercase, lowercase, a digit, a special character, and no spaces!</p>";
    } else {
        // Check if email already registered
        $check = $conn->prepare("SELECT id FROM members WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $message_status = "<p class='msg error'>Email is already registered. <a href='login.php'>Login here</a>.</p>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO members (fullname, email, password, phone, dob, country, state, issues) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $fullname, $email, $hashed, $phone, $dob, $country, $state, $issues);
            if ($stmt->execute()) {
                // Auto-login after registration
                $_SESSION['member_id']   = $stmt->insert_id;
                $_SESSION['member_name'] = $fullname;
                $_SESSION['member_email']= $email;
                header("Location: dashboard.php");
                exit;
            } else {
                $message_status = "<p class='msg error'>Registration failed. Please try again.</p>";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<?php include 'header.php'; ?>
<style>
    .msg { padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; }
    .msg.error   { background: #fdecea; color: #c0392b; border: 1px solid #e74c3c; }
    .msg.success { background: #eafaf1; color: #1e8449; border: 1px solid #27ae60; }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .form-grid input, .form-grid select {
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    .form-group-full { grid-column: span 2; }
    @media (max-width: 600px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-group-full { grid-column: span 1; }
    }
    .checkbox-group { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 5px; }
    .checkbox-item {
        background: #f1f8f5; padding: 8px 12px; border-radius: 4px;
        border: 1px solid #d0e8dd; display: flex; align-items: center;
        gap: 5px; cursor: pointer;
    }
    .checkbox-item:hover { background: #e0f2e9; }
    .pw-rules { font-size: 0.8rem; color: #666; margin-top: 5px; list-style: none; padding: 0; }
    .pw-rules li { padding: 2px 0; }
    .pw-rules li.valid { color: #27ae60; }
    .pw-rules li.invalid { color: #e74c3c; }
    .pw-toggle { position: relative; }
    .pw-toggle input { padding-right: 40px; }
    .pw-toggle .eye-btn {
        position: absolute; right: 10px; top: 50%;
        transform: translateY(-50%); background: none;
        border: none; cursor: pointer; font-size: 1rem; color: #666;
    }
    small.field-hint { font-size: 0.78rem; color: #888; }
    .age-badge {
        display: inline-block; background: #eafaf1; border: 1px solid #27ae60;
        color: #1e8449; border-radius: 20px; padding: 2px 12px;
        font-size: 0.82rem; font-weight: 600; margin-top: 5px;
    }
</style>


<div class="container">
    <h2 style="text-align:center;">Join Our Organization</h2>
    <p style="text-align:center;">Become an official member of EcoAware. Together we create a greener future!</p>

    <?php echo $message_status; ?>

    <div style="background:white; padding:2rem; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1); max-width:860px; margin:auto;">
        <form id="joinForm" method="POST" action="contact.php" onsubmit="return validateForm()">
            <div class="form-grid">

                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullname">Full Name <span style="color:red">*</span></label>
                    <input type="text" id="fullname" name="fullname" required placeholder="e.g. Jane Doe"
                           value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
                    <small id="nameError" style="color:red; display:none;">Name must be at least 3 characters.</small>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email Address <span style="color:red">*</span></label>
                    <input type="email" id="email" name="email" required placeholder="you@example.com"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <small id="emailError" style="color:red; display:none;">Please enter a valid email.</small>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone Number <span style="color:red">*</span></label>
                    <input type="tel" id="phone" name="phone" required pattern="\d{10}"
                           title="Exactly 10 digits, no spaces" placeholder="e.g. 9876543210"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    <small id="phoneError" style="color:red; display:none;">Enter exactly 10 digits.</small>
                </div>

                <!-- DOB -->
                <div class="form-group">
                    <label for="dob">Date of Birth <span style="color:red">*</span></label>
                    <input type="date" id="dob" name="dob" required
                           value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : ''; ?>">
                    <span id="age-badge" class="age-badge" style="display:none;"></span>
                </div>

                <!-- Country -->
                <div class="form-group">
                    <label for="country">Country <span style="color:red">*</span></label>
                    <select id="country" name="country" required style="width:100%;box-sizing:border-box;padding:10px;border:1px solid #ccc;border-radius:4px;">
                        <option value="">Select a country...</option>
                        <option value="India"          <?php echo (($_POST['country'] ?? '') === 'India')          ? 'selected' : ''; ?>>India</option>
                        <option value="United States"  <?php echo (($_POST['country'] ?? '') === 'United States')  ? 'selected' : ''; ?>>United States</option>
                        <option value="United Kingdom" <?php echo (($_POST['country'] ?? '') === 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom</option>
                        <option value="Canada"         <?php echo (($_POST['country'] ?? '') === 'Canada')         ? 'selected' : ''; ?>>Canada</option>
                        <option value="Australia"      <?php echo (($_POST['country'] ?? '') === 'Australia')      ? 'selected' : ''; ?>>Australia</option>
                        <option value="Germany"        <?php echo (($_POST['country'] ?? '') === 'Germany')        ? 'selected' : ''; ?>>Germany</option>
                        <option value="France"         <?php echo (($_POST['country'] ?? '') === 'France')         ? 'selected' : ''; ?>>France</option>
                        <option value="Brazil"         <?php echo (($_POST['country'] ?? '') === 'Brazil')         ? 'selected' : ''; ?>>Brazil</option>
                        <option value="Japan"          <?php echo (($_POST['country'] ?? '') === 'Japan')          ? 'selected' : ''; ?>>Japan</option>
                        <option value="South Africa"   <?php echo (($_POST['country'] ?? '') === 'South Africa')   ? 'selected' : ''; ?>>South Africa</option>
                        <option value="Other"          <?php echo (($_POST['country'] ?? '') === 'Other')          ? 'selected' : ''; ?>>Other</option>
                    </select>
                    <small id="countryError" style="color:red; display:none;">Please select a country.</small>
                </div>

                <!-- State -->
                <div class="form-group">
                    <label for="state">State / Province <span style="color:gray;">(Optional)</span></label>
                    <input type="text" id="state" name="state" placeholder="e.g. Maharashtra"
                           value="<?php echo isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>">
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password <span style="color:red">*</span></label>
                    <div class="pw-toggle">
                        <input type="password" id="password" name="password" required
                               placeholder="Create a strong password" autocomplete="new-password">
                        <button type="button" class="eye-btn" onclick="togglePw('password', this)">&#128065;</button>
                    </div>
                    <ul class="pw-rules" id="pw-rules">
                        <li id="rule-len"   class="invalid">&#x2715; At least 8 characters</li>
                        <li id="rule-upper" class="invalid">&#x2715; 1 uppercase letter</li>
                        <li id="rule-lower" class="invalid">&#x2715; 1 lowercase letter</li>
                        <li id="rule-digit" class="invalid">&#x2715; 1 digit</li>
                        <li id="rule-spec"  class="invalid">&#x2715; 1 special character</li>
                        <li id="rule-space" class="invalid">&#x2715; No spaces allowed</li>
                    </ul>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirm_password">Confirm Password <span style="color:red">*</span></label>
                    <div class="pw-toggle">
                        <input type="password" id="confirm_password" name="confirm_password" required
                               placeholder="Re-enter your password" autocomplete="new-password">
                        <button type="button" class="eye-btn" onclick="togglePw('confirm_password', this)">&#128065;</button>
                    </div>
                    <small id="confirmError" style="color:red; display:none;">Passwords do not match.</small>
                </div>

                <!-- Issues -->
                <div class="form-group-full">
                    <label>Issues Interested In <span style="color:gray;">(Optional — select all that apply)</span></label>
                    <div class="checkbox-group">
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Climate Change"> Climate Change</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Deforestation"> Deforestation</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Water Conservation"> Water Conservation</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Wildlife Protection"> Wildlife Protection</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Recycling"> Recycling</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Renewable Energy"> Renewable Energy</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Ocean Pollution"> Ocean Pollution</label>
                        <label class="checkbox-item"><input type="checkbox" name="issues[]" value="Air Quality"> Air Quality</label>
                    </div>
                </div>

            </div><!-- end form-grid -->

            <div style="margin-top:20px;">
                <button type="submit" class="btn btn-primary" style="width:100%;font-size:1.05em;padding:12px;">
                    Create My Account
                </button>
                <p style="text-align:center;margin-top:12px;font-size:0.9rem;">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </div>
        </form>
    </div>
</div>

<script>
// ── Show/hide password ───────────────────────────────
function togglePw(fieldId, btn) {
    const input = document.getElementById(fieldId);
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '&#128064;';
    } else {
        input.type = 'password';
        btn.innerHTML = '&#128065;';
    }
}

// ── Live password strength checker ──────────────────
document.getElementById('password').addEventListener('input', function () {
    const v = this.value;
    setRule('rule-len',   v.length >= 8);
    setRule('rule-upper', /[A-Z]/.test(v));
    setRule('rule-lower', /[a-z]/.test(v));
    setRule('rule-digit', /\d/.test(v));
    setRule('rule-spec',  /[!@#$%^&*()\-_=+\[\]{};':"\\|,.<>\/?`~]/.test(v));
    setRule('rule-space', !/\s/.test(v));
});

function setRule(id, valid) {
    const el = document.getElementById(id);
    if (valid) {
        el.className = 'valid';
        el.innerHTML = '&#x2713; ' + el.innerHTML.substring(2);
    } else {
        el.className = 'invalid';
        el.innerHTML = '&#x2715; ' + el.innerHTML.substring(2);
    }
}

// ── Live confirm match ───────────────────────────────
document.getElementById('confirm_password').addEventListener('input', function () {
    const pw = document.getElementById('password').value;
    const err = document.getElementById('confirmError');
    err.style.display = (this.value !== pw && this.value.length > 0) ? 'block' : 'none';
});

// ── DOB → age display ───────────────────────────────
document.getElementById('dob').addEventListener('change', function () {
    if (!this.value) return;
    const dob = new Date(this.value);
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    if (today.getMonth() < dob.getMonth() || (today.getMonth() === dob.getMonth() && today.getDate() < dob.getDate())) age--;
    const badge = document.getElementById('age-badge');
    badge.textContent = 'Age: ' + age + ' years';
    badge.style.display = 'inline-block';
});

// ── Form validation before submit ───────────────────
function validateForm() {
    let ok = true;

    // Name
    const name = document.getElementById('fullname').value.trim();
    const nameErr = document.getElementById('nameError');
    if (name.length < 3) { nameErr.style.display = 'block'; ok = false; }
    else nameErr.style.display = 'none';

    // Email
    const email = document.getElementById('email').value.trim();
    const emailErr = document.getElementById('emailError');
    const emailRe = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailRe.test(email)) { emailErr.style.display = 'block'; ok = false; }
    else emailErr.style.display = 'none';

    // Phone
    const phone = document.getElementById('phone').value.trim();
    const phoneErr = document.getElementById('phoneError');
    if (!/^\d{10}$/.test(phone)) { phoneErr.style.display = 'block'; ok = false; }
    else phoneErr.style.display = 'none';

    // Country
    const country = document.getElementById('country').value;
    const countryErr = document.getElementById('countryError');
    if (!country) { countryErr.style.display = 'block'; ok = false; }
    else countryErr.style.display = 'none';

    // Password rules
    const pw = document.getElementById('password').value;
    const pwRe = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()\-_=+\[\]{};':"\\|,.<>\/?`~])[^\s]{8,}$/;
    if (!pwRe.test(pw)) { alert('Password does not meet requirements.'); ok = false; }

    // Confirm
    const confirm = document.getElementById('confirm_password').value;
    const confirmErr = document.getElementById('confirmError');
    if (pw !== confirm) { confirmErr.style.display = 'block'; ok = false; }
    else confirmErr.style.display = 'none';

    return ok;
}
</script>

<?php include 'footer.php'; ?>
