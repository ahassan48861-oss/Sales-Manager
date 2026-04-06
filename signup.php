<?php 
include 'config.php';
if (isset($_SESSION['user_id'])) header("Location: dashboard.php");

$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed]);
            
            // Auto login after signup
            $user_id = $pdo->lastInsertId();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            
            header("Location: dashboard.php");
            exit;
        } catch(PDOException $e) {
            $error = "Username or email already exists. Please choose different ones.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Manager • Sign Up</title>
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
        
        <h2 class="text-center text-2xl mb-2">Create your account</h2>
        <p class="text-center text-slate-500 mb-8">Start managing your business today</p>
        
        <?php if($error) echo "<p class='bg-red-100 text-red-600 text-center p-3 rounded-2xl mb-6'>$error</p>"; ?>
        
        <form method="POST" class="space-y-6">
            <input name="username" placeholder="Choose username" required class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
            <input name="email" type="email" placeholder="Email address" required class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
            <input name="password" type="password" placeholder="Create password (min 6 chars)" required class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-3xl font-semibold text-lg">
                Create Account
            </button>
        </form>
        
        <p class="text-center text-sm text-slate-500 mt-8">
            Already have an account? <a href="login.php" class="text-blue-600">Login here</a>
        </p>
    </div>
</body>
</html>