<?php
session_start();
if (isset($_SESSION['member_id'])) {
    header("Location: dashboard.php");
    exit;
}
include 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } else {
        $stmt = $conn->prepare("SELECT id, fullname, email, password FROM members WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['member_id']    = $user['id'];
                $_SESSION['member_name']  = $user['fullname'];
                $_SESSION['member_email'] = $user['email'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email.";
        }
        $stmt->close();
    }
}
?>
<?php include 'header.php'; ?>
<style>
    .login-wrapper {
        min-height: calc(100vh - 140px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    .login-card {
        background: white;
        padding: 2.5rem;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        width: 100%;
        max-width: 420px;
    }
    .login-card h2 {
        text-align: center;
        color: #2b6a4a;
        margin-bottom: 0.3rem;
    }
    .login-card .subtitle {
        text-align: center;
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 1.8rem;
    }
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
    .form-group input {
        width: 100%; padding: 10px 12px; border: 1px solid #ccc;
        border-radius: 5px; font-size: 1rem; box-sizing: border-box;
        transition: border-color 0.2s;
    }
    .form-group input:focus { border-color: #2b6a4a; outline: none; }
    .pw-toggle { position: relative; }
    .pw-toggle input { padding-right: 42px; }
    .eye-btn {
        position: absolute; right: 10px; top: 50%;
        transform: translateY(-50%); background: none;
        border: none; cursor: pointer; font-size: 1rem; color: #666;
    }
    .msg { padding: 10px 14px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9rem; }
    .msg.error { background:#fdecea; color:#c0392b; border:1px solid #e74c3c; }
    .btn-login {
        width: 100%; padding: 11px; background: #2b6a4a; color: white;
        border: none; border-radius: 5px; font-size: 1rem; font-weight: bold;
        cursor: pointer; transition: background 0.2s;
    }
    .btn-login:hover { background: #1e4d35; }
    .footer-links { text-align: center; margin-top: 1.2rem; font-size: 0.88rem; color: #555; }
    .footer-links a { color: #2b6a4a; font-weight: 600; }
</style>


<div class="login-wrapper">
    <div class="login-card">
        <h2>Welcome Back</h2>
        <p class="subtitle">Login to your EcoAware account</p>

        <?php if ($error): ?>
            <div class="msg error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="you@example.com"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="pw-toggle">
                    <input type="password" id="password" name="password" required placeholder="Your password">
                    <button type="button" class="eye-btn" onclick="togglePw()">&#128065;</button>
                </div>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        <div class="footer-links">
            Don't have an account? <a href="contact.php">Join Us</a>
        </div>
    </div>
</div>

<script>
function togglePw() {
    const input = document.getElementById('password');
    const btn   = document.querySelector('.eye-btn');
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '&#128064;';
    } else {
        input.type = 'password';
        btn.innerHTML = '&#128065;';
    }
}
</script>

<?php include 'footer.php'; ?>
