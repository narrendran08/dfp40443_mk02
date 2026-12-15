<?php
session_start();

$data = [];
$ralat = [];
$sumber = $_GET['sumber'] ?? 'session';

if (isset($_SESSION['ralat'])) {
    $ralat = $_SESSION['ralat'];
    $data = $_SESSION['lama'];
    unset($_SESSION['ralat']);
    unset($_SESSION['lama']);
} elseif ($sumber == 'session') {
    $data = $_SESSION['data'] ?? [];
} elseif ($sumber == 'cookies') {
    $data = json_decode($_COOKIE['data'] ?? '[]', true);
} elseif ($sumber == 'mysql') {
    $sambung = new mysqli('localhost', 'root', '', 'dfp40443_mk02');
    $hasil = $sambung->query('SELECT * FROM permohonan WHERE id = 1');
    $data = $hasil->fetch_assoc() ?? [];
}

require 'borang.view.php';