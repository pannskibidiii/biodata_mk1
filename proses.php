<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['biodata'] = [
        'nama'      => htmlspecialchars(trim($_POST['nama'] ?? '')),
        'no_matrik' => htmlspecialchars(trim($_POST['no_matrik'] ?? '')),
        'program'   => htmlspecialchars(trim($_POST['program'] ?? '')),
        'jantina'   => htmlspecialchars(trim($_POST['jantina'] ?? '')),
        'telefon'   => htmlspecialchars(trim($_POST['telefon'] ?? '')),
        'alamat'    => htmlspecialchars(trim($_POST['alamat'] ?? '')),
    ];

    header("Location: papar.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}