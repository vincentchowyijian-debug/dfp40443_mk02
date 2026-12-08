<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$data = [
    'nama'   => trim($_POST['nama'] ?? ''),
    'nokp'   => trim($_POST['nokp'] ?? ''),
    'emel'   => trim($_POST['emel'] ?? ''),
    'tarikh' => trim($_POST['tarikh'] ?? ''),
    'masa'   => trim($_POST['masa'] ?? ''),
    'sebab'  => trim($_POST['sebab'] ?? ''),
];

$ralat = [];

if ($data['nama'] === '') {
    $ralat['nama'] = 'Sila isi nama penuh.';
}

if ($data['nokp'] === '') {
    $ralat['nokp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['nokp'])) {
    $ralat['nokp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['nokp']) !== 12) {
    $ralat['nokp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['emel'] === '') {
    $ralat['emel'] = 'Sila isi e-mel.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $ralat['emel'] = 'E-mel anda tidak lengkap.';
}

if ($data['tarikh'] === '') {
    $ralat['tarikh'] = 'Sila pilih tarikh hari cuti.';
} else {
    $d = DateTime::createFromFormat('Y-m-d', $data['tarikh']);
    if (!$d || $d->format('Y-m-d') !== $data['tarikh']) {
        $ralat['tarikh'] = 'Tarikh tidak sah.';
    }
}

if ($data['masa'] === '') {
    $ralat['masa'] = 'Sila pilih masa bangun.';
}

if (mb_strlen($data['sebab']) > 300) {
    $ralat['sebab'] = 'Sebab terlalu panjang (maksimum 300 aksara).';
}

if ($ralat) {
    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama']  = $data;
    header('Location: index.php');
    exit;
}

$_SESSION['data'] = $data;

setcookie('data', json_encode($data, JSON_UNESCAPED_UNICODE), time() + 120, '/');

$pdo = new PDO('mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$ada = $pdo->query('SELECT COUNT(*) FROM permohonan WHERE id = 1')->fetchColumn();

if ($ada == 0) {
    $sql = 'INSERT INTO permohonan (id, nama, nokp, emel, tarikh, masa, sebab)
            VALUES (1, :nama, :nokp, :emel, :tarikh, :masa, :sebab)';
} else {
    $sql = 'UPDATE permohonan
            SET nama = :nama, nokp = :nokp, emel = :emel, tarikh = :tarikh, masa = :masa, sebab = :sebab
            WHERE id = 1';
}
$pdo->prepare($sql)->execute($data);

header('Location: index.php');
exit;