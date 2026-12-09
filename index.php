<?php
session_start();

$pilih = $_GET['papar'] ?? 'session';
if (!in_array($pilih, ['session', 'cookies', 'mysql'])) {
    $pilih = 'session';
}

$ralat = $_SESSION['ralat'] ?? [];
$data  = [];

if ($ralat) {
    // Ada ralat: papar semula input lama + mesej ralat / 有错误：显示旧输入和错误信息
    $data = $_SESSION['lama'] ?? [];
    unset($_SESSION['ralat'], $_SESSION['lama']);
} elseif ($pilih === 'session') {
    $data = $_SESSION['data'] ?? [];
} elseif ($pilih === 'cookies') {
    if (isset($_COOKIE['data'])) {
        $data = json_decode($_COOKIE['data'], true) ?: [];
    }
} else {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        $data = $pdo->query('SELECT nama, nokp, emel, tarikh, masa, sebab FROM permohonan WHERE id = 1')
                    ->fetch(PDO::FETCH_ASSOC) ?: [];
        if ($data) {
            $data['masa'] = substr($data['masa'], 0, 5); // 05:30:00 -> 05:30
        }
    } catch (PDOException $e) {
        $data = [];
    }
}

$medan = [
    'nama'   => ['Nama Penuh', 'text', true],
    'nokp'   => ['No. Kad Pengenalan', 'text', true],
    'emel'   => ['E-mel', 'email', true],
    'tarikh' => ['Tarikh Hari Cuti', 'date', true],
    'masa'   => ['Masa Bangun', 'time', true],
    'sebab'  => ['Sebab Permohonan', 'textarea', false],
];

require 'borang.view.php';