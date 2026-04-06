<?php 
$page_title = "Report";
$current_page = 'reports';
include 'header.php'; 

$user_id = $_SESSION['user_id'];

// Simple summary for last month (you can expand this later)
$total_sales = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM sales WHERE user_id = ?");
$total_sales->execute([$user_id]);
$total_sales = $total_sales->fetchColumn();

$total_expenses = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE user_id = ?");
$total_expenses->execute([$user_id]);
$total_expenses = $total_expenses->fetchColumn();
?>
<div class="flex-1 ml-72 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-semibold mb-8">Last Month Report</h1>
        
        <div class="bg-white rounded-3xl shadow p-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <p class="text-slate-500">Total Sales</p>
                    <p class="text-5xl font-semibold text-emerald-600 mt-2">₹<?= number_format($total_sales, 2) ?></p>
                </div>
                <div class="text-center">
                    <p class="text-slate-500">Total Expenses</p>
                    <p class="text-5xl font-semibold text-red-600 mt-2">₹<?= number_format($total_expenses, 2) ?></p>
                </div>
                <div class="text-center">
                    <p class="text-slate-500">Net Profit</p>
                    <p class="text-5xl font-semibold text-blue-600 mt-2">₹<?= number_format($total_sales - $total_expenses, 2) ?></p>
                </div>
            </div>
            
            <div class="mt-12">
                <h3 class="font-semibold text-lg mb-6">Revenue vs Expenses Trend</h3>
                <canvas id="reportChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="js/app.js"></script>
<script>
    new Chart(document.getElementById('reportChart'), {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [
                { label: 'Sales', data: [45000, 62000, 38000, 71000], backgroundColor: '#10b981' },
                { label: 'Expenses', data: [18000, 25000, 22000, 31000], backgroundColor: '#ef4444' }
            ]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
</script>
</body>
</html>