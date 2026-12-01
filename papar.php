<?php
session_start();
$biodata = $_SESSION['biodata'] ?? null;
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata Pelajar</title>
</head>
<body>
    <h2>Maklumat Biodata Pelajar</h2>

    <?php if ($biodata): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Nama Penuh</th>
                <td><?= $biodata['nama'] ?></td>
            </tr>
            <tr>
                <th>No. Matrik</th>
                <td><?= $biodata['no_matrik'] ?></td>
            </tr>
            <tr>
                <th>Program / Kursus</th>
                <td><?= $biodata['program'] ?></td>
            </tr>
            <tr>
                <th>Jantina</th>
                <td><?= $biodata['jantina'] ?></td>
            </tr>
            <tr>
                <th>No. Telefon</th>
                <td><?= $biodata['telefon'] ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?= nl2br($biodata['alamat']) ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p>Tiada data biodata dijumpai. Sila isi borang terlebih dahulu.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Kembali ke Borang</a>
</body>
</html>