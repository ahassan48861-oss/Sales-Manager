<?php include 'config.php'; 
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900">
    <!-- Sidebar -->
    <div class="w-72 bg-white border-r border-slate-200 h-screen flex flex-col fixed shadow-sm">
        <div class="p-6 border-b flex items-center gap-2">
            <div class="w-9 h-9 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl">📊</div>
            <h1 class="text-3xl font-semibold">Sales Manager</h1>
        </div>
        
        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
            <a href="dashboard.php" class="sidebar-link <?= $current_page === 'dashboard' ? 'active' : '' ?> flex items-center gap-3 px-6 py-4 rounded-3xl text-base font-medium">
                <i class="fa-solid fa-gauge-high w-5"></i> Dashboard
            </a>
            <a href="sales.php" class="sidebar-link <?= $current_page === 'sales' ? 'active' : '' ?> flex items-center gap-3 px-6 py-4 rounded-3xl text-base font-medium">
                <i class="fa-solid fa-cart-shopping w-5"></i> Sales
            </a>
            <a href="customers.php" class="sidebar-link <?= $current_page === 'customers' ? 'active' : '' ?> flex items-center gap-3 px-6 py-4 rounded-3xl text-base font-medium">
                <i class="fa-solid fa-users w-5"></i> Customers
            </a>
            <a href="inventory.php" class="sidebar-link <?= $current_page === 'inventory' ? 'active' : '' ?> flex items-center gap-3 px-6 py-4 rounded-3xl text-base font-medium">
                <i class="fa-solid fa-box w-5"></i> Inventory
            </a>
            <a href="expenses.php" class="sidebar-link <?= $current_page === 'expenses' ? 'active' : '' ?> flex items-center gap-3 px-6 py-4 rounded-3xl text-base font-medium">
                <i class="fa-solid fa-receipt w-5"></i> Expenses
            </a>
            <a href="reports.php" class="sidebar-link <?= $current_page === 'reports' ? 'active' : '' ?> flex items-center gap-3 px-6 py-4 rounded-3xl text-base font-medium">
                <i class="fa-solid fa-file-chart-column w-5"></i> Report
            </a>
        </nav>
        
        <div class="p-6 border-t">
            <a href="logout.php" class="flex items-center gap-3 text-red-600 hover:bg-red-50 px-6 py-4 rounded-3xl">
                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
            </a>
        </div>
    </div>