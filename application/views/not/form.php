<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Öğrenci Not Hesaplama</title>
</head>
<body>

<h2>Öğrenci Not Hesaplama</h2>

<?php if(isset($_GET["basarili"])): ?>
    <p style="color:green;">Kayıt Başarılı! Geçme Notu: <b><?=$_GET["not"]?></b></p>
<?php endif; ?>

<form action="<?= base_url('not/kaydet') ?>" method="POST">

    <label>Öğrenci Adı:</label><br>
    <input type="text" name="ogrenci_adi" required><br><br>

    <label>Ders Seçiniz:</label><br>
    <select name="ders_adi" required>
        <option value="Matematik">Matematik</option>
        <option value="Fizik">Fizik</option>
        <option value="Programlama">Programlama</option>
        <option value="Veritabanı">Veritabanı</option>
    </select><br><br>

    <label>Vize Notu (%40):</label><br>
    <input type="number" name="vize" min="0" max="100" required><br><br>

    <label>Final Notu (%60):</label><br>
    <input type="number" name="final" min="0" max="100" required><br><br>

    <button type="submit">Kaydet</button>

</form>

<hr>