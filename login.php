<?php 
include 'config.php';
if (isset($_SESSION['user_id'])) header("Location: dashboard.php");

$error = '';
if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        
        $stmt = $pdo->prepare("INSERT INTO otps (user_id, code, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], $otp, $expires]);
        
        // Send OTP email (same as before)
        $ip = $_SERVER['REMOTE_ADDR'];
        $location = "Lahore, PK";
        $time = date('d F Y, H:i T');
        
        $subject = "Verification code";
        $message = '
        <div style="background:#111827;color:#fff;font-family:Inter,sans-serif;padding:30px;max-width:600px;margin:0 auto;border-radius:12px">
            <h1 style="font-size:28px;font-weight:700;margin:0 0 20px">Verification code</h1>
            <p style="margin:0 0 10px">Enter the following verification code when prompted:</p>
            <h2 style="font-size:48px;letter-spacing:8px;font-weight:700;margin:20px 0;color:#fff">' . $otp . '</h2>
            <p style="margin:20px 0 30px;color:#cbd5e1">To protect your account, do not share this code.</p>
            <p style="font-weight:600;margin:30px 0 10px">Didn\'t request this?</p>
            <p style="color:#cbd5e1;line-height:1.6">
                This code was requested from ' . $ip . ', ' . $location . ' at ' . $time . '.<br>
                If you didn\'t make this request, you can safely ignore this email.
            </p>
            <hr style="border-color:#334155;margin:40px 0">
            <p style="text-align:center;color:#64748b;font-size:14px">© 2026 Sales Manager</p>
        </div>';
        
        $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: Sales Manager <no-reply@yourdomain.com>\r\n";
        mail($user['email'], $subject, $message, $headers);
        
        $_SESSION['temp_user_id'] = $user['id'];
        $_SESSION['temp_username'] = $user['username'];
        
        header("Location: verify.php");
        exit;
    } else {
        $error = "Invalid username/email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Manager • Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full mx-4 bg-white rounded-3xl shadow-xl p-8">
        <div class="flex justify-center mb-8">
            <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-3xl">📊</div>
            <h1 class="text-4xl font-bold ml-3">Sales Manager</h1>
        </div>
        
        <h2 class="text-center text-2xl mb-2">Welcome back</h2>
        <p class="text-center text-slate-500 mb-8">Sign in to your account</p>
        
        <?php if($error) echo "<p class='bg-red-100 text-red-600 text-center p-3 rounded-2xl mb-6'>$error</p>"; ?>
        
        <form method="POST" class="space-y-6">
            <input name="username" placeholder="Username or Email" required class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
            <input name="password" type="password" placeholder="Password" required class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-3xl font-semibold text-lg">Sign In</button>
        </form>
        
        <p class="text-center text-sm text-slate-500 mt-8">
            Don't have an account? <a href="signup.php" class="text-blue-600">Create one here</a>
        </p>
    </div>
</body>
</html>