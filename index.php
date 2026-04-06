<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900">
    <nav class="bg-white border-b px-8 py-5 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl">📊</div>
            <h1 class="text-3xl font-semibold">Sales Manager</h1>
        </div>
        <div class="flex gap-4">
            <a href="login.php" class="px-6 py-3 rounded-2xl font-semibold">Login</a>
            <a href="signup.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-semibold">Create Free Account</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-6 py-16 text-center">
        <h1 class="text-6xl font-bold tracking-tighter">Run your business smarter</h1>
        <p class="text-2xl text-slate-600 mt-6">Track sales, expenses, customers & inventory in one place.<br>100% private data for every user.</p>
        
        <div class="mt-12">
            <a href="signup.php" class="inline-flex bg-blue-600 text-white text-xl px-10 py-5 rounded-3xl font-semibold items-center gap-3 hover:bg-blue-700">
                Create Your Account — It's Free
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</body>
</html>