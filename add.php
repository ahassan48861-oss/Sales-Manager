<?php 
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';

    if ($type === 'sale') {
        $stmt = $pdo->prepare("INSERT INTO sales (user_id, date, customer, amount, status) VALUES (?, ?, ?, ?, 'Paid')");
        $stmt->execute([$user_id, $_POST['date'], $_POST['customer'], $_POST['amount']]);
    } 
    elseif ($type === 'expense') {
        $stmt = $pdo->prepare("INSERT INTO expenses (user_id, date, category, amount, note) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $_POST['date'], $_POST['category'], $_POST['amount'], $_POST['note'] ?? '']);
    }

    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'dashboard.php'));
    exit;
}
?>