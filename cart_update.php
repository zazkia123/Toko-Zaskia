<?php
session_start();

// Menerima data JSON dari JavaScript
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data !== null) {
    // Memperbarui session cart dengan data terbaru (termasuk jika kosong/dihapus)
    $_SESSION['cart'] = $data;
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
}
?>