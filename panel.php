<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit;
}

require 'db_baglanti.php';

// adminin bir randevuyu silebilmesi için silme işlemi
if (isset($_GET['sil'])) {
    $sil_id = $_GET['sil'];
    $sil_sorgu = $db->prepare("DELETE FROM randevular WHERE id = ?");
    if ($sil_sorgu->execute([$sil_id])) {
        header("Location: panel.php"); // silindikten sonra tekrar panel sayfasına yönlendirme
        exit;
    }
}

// tüm randevuları çekiyoruz. 
// burada randevuları r olarak alıyoruz kısatlma maksadıyla
$sorgu = $db->query("
    SELECT r.id, r.randevu_tarihi, r.randevu_saati, m.ad_soyad, m.telefon, p.personel_ad, f.hizmet_adi, f.fiyat 
    FROM randevular r 
    JOIN musteriler m ON r.musteri_id = m.id 
    JOIN personeller p ON r.personel_id = p.id 
    JOIN fiyatlar f ON r.hizmet_id = f.id
    ORDER BY r.randevu_tarihi ASC, r.randevu_saati ASC
");
$randevular = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        /* iptal butonu tasarımı */
        .sil-btn {
            color: #ff6b6b;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid #ff6b6b;
            padding: 5px 10px;
            border-radius: 5px;
            transition: 0.2s;
        }
        .sil-btn:hover {
            background-color: #ff6b6b;
            color: white;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="panel.php" class="logo">✂️ Berber Admin Panel</a>
    <div>
        Yetkili: <b><?= htmlspecialchars($_SESSION['admin_kadi']) ?></b>
        <a href="admin_cikis.php" class="logout-btn">Çıkış Yap</a>
    </div>
</div>

<div class="admin-container">
    <div class="card">
        <h2>Tüm Randevular</h2>
        <?php if (count($randevular) > 0): ?>
            <!-- düzenli dursun diye tablo şeklinde yapıyoruz -->
            <table>
                <tr>
                    <th>Tarih</th>
                    <th>Saat</th>
                    <th>Müşteri Adı</th>
                    <th>Telefon</th>
                    <th>Berber</th>
                    <th>Hizmet</th>
                    <th>Tutar</th>
                    <th>İslem</th>
                </tr>
                <!-- her randevu için (for each randevu gibi) o işlemleri yapmak için döngü kullanıyoruz -->
                <?php foreach ($randevular as $randevu): ?>
                <tr>
                    <td><?= date("d.m.Y", strtotime($randevu['randevu_tarihi'])) ?></td>
                    <td><?= date("H:i", strtotime($randevu['randevu_saati'])) ?></td>
                    <td style="color: #d4af37; font-weight: bold;"><?= htmlspecialchars($randevu['ad_soyad']) ?></td>
                    <td><?= htmlspecialchars($randevu['telefon']) ?></td>
                    <td><?= htmlspecialchars($randevu['personel_ad']) ?></td>
                    <td><?= htmlspecialchars($randevu['hizmet_adi']) ?></td>
                    <td><?= htmlspecialchars($randevu['fiyat']) ?> ₺</td>
                    <td>
                        <a href="?sil=<?= $randevu['id'] ?>" class="sil-btn" onclick="return confirm('Bu randevuyu iptal etmek istediğinize emin misiniz?');">İptal Et</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <!-- eğer sistemde randevu yoksa yazı çıkması için -->
            <p style="color: #888;">Sistemde henüz hiç randevu bulunmuyor.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>