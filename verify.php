<?php 
include 'config.php';
if (!isset($_SESSION['temp_user_id'])) header("Location: login.php");

if ($_POST) {
    $entered = $_POST['code'];
    
    $stmt = $pdo->prepare("SELECT * FROM otps WHERE user_id = ? AND code = ? AND expires_at > NOW() ORDER BY id DESC LIMIT 1");
    $stmt->execute([$_SESSION['temp_user_id'], $entered]);
    $otp = $stmt->fetch();
    
    if ($otp) {
        $_SESSION['user_id'] = $_SESSION['temp_user_id'];
        $_SESSION['username'] = $_SESSION['temp_username'];
        unset($_SESSION['temp_user_id'], $_SESSION['temp_username']);
        
        $pdo->prepare("DELETE FROM otps WHERE id = ?")->execute([$otp['id']]);
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid or expired code";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#111827] text-white min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4 bg-[#1f2937] rounded-3xl p-10 shadow-2xl">
        <h1 class="text-3xl font-bold text-center mb-2">Verification code</h1>
        <p class="text-center text-slate-300 mb-8">Enter the following verification code when prompted:</p>
        
        <div class="bg-[#0f172a] text-center py-8 rounded-2xl mb-8">
            <p class="text-6xl font-mono tracking-[12px] font-bold text-white">••••••</p>
        </div>
        
        <?php if(isset($error)) echo "<p class='text-red-400 text-center mb-6'>$error</p>"; ?>
        
        <form method="POST" class="space-y-6">
            <input name="code" type="text" maxlength="6" class="w-full text-center text-5xl font-mono bg-transparent border border-slate-600 focus:border-blue-400 rounded-2xl py-6 outline-none" placeholder="000000" required autofocus>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-5 rounded-3xl text-xl font-semibold">Verify Code</button>
        </form>
        
        <div class="mt-10 text-xs text-slate-400 text-center">
            <p>To protect your account, do not share this code.</p>
            <p class="mt-6">This code was requested from <span class="font-mono"><?= $_SERVER['REMOTE_ADDR'] ?></span>, Lahore, PK</p>
        </div>
    </div>
</body>
</html>