<?php
session_start();
header('Content-Type: application/json');

$id     = $_POST['id'] ?? '';
$name   = $_POST['name'] ?? '';
$price  = isset($_POST['price']) ? (int)$_POST['price'] : 0;
$action = $_POST['action'] ?? 'add';
$delta  = isset($_POST['delta']) ? (int)$_POST['delta'] : 1;

if ($id) {
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

    if ($action === 'change') {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $delta;
            if ($_SESSION['cart'][$id]['qty'] < 1) {
                unset($_SESSION['cart'][$id]);
            }
        }
    } else {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
                'id'    => $id,
                'name'  => $name,
                'price' => $price,
                'qty'   => 1
            ];
        } else {
            $_SESSION['cart'][$id]['qty']++;
        }
    }
}

// PENTING: Jangan gunakan array_values()
echo json_encode($_SESSION['cart']);
exit;