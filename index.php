<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>

    <form action="proses.php" method="POST">
        <p>
            <label>Nama Penuh:</label><br>
            <input type="text" name="nama" required>
        </p>
        <p>
            <label>No. Matrik:</label><br>
            <input type="text" name="no_matrik" required>
        </p>
        <p>
            <label>Program / Kursus:</label><br>
            <input type="text" name="program" required>
        </p>
        <p>
            <label>Jantina:</label><br>
            <select name="jantina" required>
                <option value="">-- Pilih --</option>
                <option value="Lelaki">Lelaki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </p>
        <p>
            <label>No. Telefon:</label><br>
            <input type="text" name="telefon" required>
        </p>
        <p>
            <label>Alamat:</label><br>
            <textarea name="alamat" rows="3" cols="30" required></textarea>
        </p>
        <button type="submit">Hantar</button>
    </form>
</body>
</html>