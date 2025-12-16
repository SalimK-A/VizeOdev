<h2>Not Hesaplama Sonucu</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Öğrenci Adı</th>
        <td><?= $ogrenci ?></td>
    </tr>
    <tr>
        <th>Ders</th>
        <td><?= $ders ?></td>
    </tr>
    <tr>
        <th>Vize</th>
        <td><?= $vize ?></td>
    </tr>
    <tr>
        <th>Final</th>
        <td><?= $final ?></td>
    </tr>
    <tr>
        <th>Geçme Notu</th>
        <td><b><?= number_format($gecme, 2) ?></b></td>
    </tr>
</table>

<br>
<a href="<?= base_url('not/ekle') ?>">Yeni Kayıt Ekle</a>