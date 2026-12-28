<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['item_id'])) {
    header('Location: /public/menu.php');
    exit;
}

$itemId = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
if (!$itemId || $itemId < 1) {
    header('Location: /public/menu.php');
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$_SESSION['cart'][$itemId] = ($_SESSION['cart'][$itemId] ?? 0) + 1;

header('Location: /user/cart.php');
exit;
