<?php
session_start();

$pilih = $_GET['papar'] ?? 'session';
if (!in_array($pilih, ['session', 'cookies', 'mysql'])) {
    $pilih = 'session';
}

$ralat = $_SESSION['ralat'] ?? [];
$data  = [];

if ($ralat) {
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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permohonan Bangun Awal Di Hari Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-end gap-2 mb-3">
                <?php foreach (['session' => 'Session', 'cookies' => 'Cookies', 'mysql' => 'MySQL'] as $k => $t): ?>
                    <a href="?papar=<?= $k ?>" class="btn <?= $pilih === $k ? 'btn-primary' : 'btn-outline-primary' ?>"><?= $t ?></a>
                <?php endforeach; ?>
            </div>

            <h2 class="mb-4">Permohonan Bangun Awal Di Hari Cuti</h2>

            <form method="post" action="proses.php" novalidate>
                <?php foreach ($medan as $nama => [$label, $jenis, $wajib]): ?>
                    <?php $kelas = isset($ralat[$nama]) ? ' is-invalid' : ''; ?>
                    <div class="mb-3">
                        <label for="<?= $nama ?>" class="form-label">
                            <?= $label ?><?php if ($wajib): ?> <span class="text-danger">*</span><?php endif; ?>
                        </label>

                        <?php if ($jenis === 'textarea'): ?>
                            <textarea class="form-control<?= $kelas ?>" id="<?= $nama ?>" name="<?= $nama ?>" rows="3"><?= htmlspecialchars($data[$nama] ?? '') ?></textarea>
                        <?php else: ?>
                            <input type="<?= $jenis ?>" class="form-control<?= $kelas ?>" id="<?= $nama ?>" name="<?= $nama ?>" value="<?= htmlspecialchars($data[$nama] ?? '') ?>">
                        <?php endif; ?>

                        <?php if (isset($ralat[$nama])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($ralat[$nama]) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>

        </div>
    </div>
</div>
</body>
</html>