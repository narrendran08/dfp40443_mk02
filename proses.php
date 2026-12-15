<?php
session_start();

$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'no_kp' => trim($_POST['no_kp'] ?? ''),
    'emel' => trim($_POST['emel'] ?? ''),
    'tarikh' => trim($_POST['tarikh'] ?? ''),
    'sebab' => trim($_POST['sebab'] ?? '')
];

$ralat = [];

if ($data['nama'] == '') {
    $ralat['nama'] = 'Sila isi nama penuh';
}

if ($data['no_kp'] == '') {
    $ralat['no_kp'] = 'Sila isi nombor kad pengenalan';
} elseif (!ctype_digit($data['no_kp'])) {
    $ralat['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata';
} elseif (strlen($data['no_kp']) != 12) {
    $ralat['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit';
}

if ($data['emel'] == '') {
    $ralat['emel'] = 'Sila isi e-mel';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $ralat['emel'] = 'E-mel anda tidak lengkap';
}

if ($data['tarikh'] == '') {
    $ralat['tarikh'] = 'Sila pilih tarikh cuti';
}

if ($data['sebab'] == '') {
    $ralat['sebab'] = 'Sila isi sebab permohonan';
}

if (count($ralat) > 0) {
    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama'] = $data;
    header('Location: index.php');
    exit;
}

$_SESSION['data'] = $data;

setcookie('data', json_encode($data), time() + 120, '/');

$sambung = new mysqli('localhost', 'root', '', 'dfp40443_mk02');

$semak = $sambung->query('SELECT id FROM permohonan WHERE id = 1');

if ($semak->num_rows == 0) {
    $sql = $sambung->prepare('INSERT INTO permohonan (id, nama, no_kp, emel, tarikh, sebab) VALUES (1, ?, ?, ?, ?, ?)');
} else {
    $sql = $sambung->prepare('UPDATE permohonan SET nama = ?, no_kp = ?, emel = ?, tarikh = ?, sebab = ? WHERE id = 1');
}

$sql->bind_param('sssss', $data['nama'], $data['no_kp'], $data['emel'], $data['tarikh'], $data['sebab']);
$sql->execute();

header('Location: index.php?sumber=session');
exit;