<?php
session_start();
if (!isset($_SESSION['musteri_id'])) {
    header("Location: giris.php");
    exit;
}

require 'db_baglanti.php';
$mesaj = ''; 
$musteri_id = $_SESSION['musteri_id'];

// Berberleri ve Fiyatları(Hizmetleri) çekiyoruz
$personeller = $db->query("SELECT * FROM personeller")->fetchAll(PDO::FETCH_ASSOC);
$fiyatlar = $db->query("SELECT * FROM fiyatlar")->fetchAll(PDO::FETCH_ASSOC);

// Randevuları çekerken artık hizmet adını da birleştirip (JOIN) çekiyoruz
$randevu_sorgu = $db->prepare("
    SELECT r.randevu_tarihi, r.randevu_saati, p.personel_ad, f.hizmet_adi 
    FROM randevular r 
    JOIN personeller p ON r.personel_id = p.id 
    JOIN fiyatlar f ON r.hizmet_id = f.id
    WHERE r.musteri_id = ? 
    ORDER BY r.randevu_tarihi DESC, r.randevu_saati DESC
");
$randevu_sorgu->execute([$musteri_id]);
$randevularim = $randevu_sorgu->fetchAll(PDO::FETCH_ASSOC);

// javascriptte ayarlamak için verileri çekiyoruz
$dolu_saatler_sorgu = $db->query("SELECT personel_id, randevu_tarihi, DATE_FORMAT(randevu_saati, '%H:%i') as randevu_saati FROM randevular WHERE randevu_tarihi >= CURDATE()");
$tum_dolu_randevular = $dolu_saatler_sorgu->fetchAll(PDO::FETCH_ASSOC);

// Randevu Kaydetme
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $personel_id = $_POST['personel_id'];
    $hizmet_id = $_POST['hizmet_id']; // Yeni eklenen hizmet verisi
    $tarih = $_POST['randevu_tarihi'];
    $saat = $_POST['randevu_saati'];

    $kontrol = $db->prepare("SELECT * FROM randevular WHERE personel_id = ? AND randevu_tarihi = ? AND randevu_saati = ?");
    $kontrol->execute([$personel_id, $tarih, $saat]);
    
    if ($kontrol->rowCount() > 0) {
        $mesaj = "<div class='hata'>Seçtiğiniz saat dolu. Lütfen başka bir saat seçin.</div>";
    } else {
        // SQL ekleme komutuna hizmet_id de dahil edildi
        $ekle = $db->prepare("INSERT INTO randevular (musteri_id, personel_id, hizmet_id, randevu_tarihi, randevu_saati) VALUES (?, ?, ?, ?, ?)");
        if ($ekle->execute([$musteri_id, $personel_id, $hizmet_id, $tarih, $saat])) {
            $mesaj = "<div class='basari'>Randevunuz başarıyla oluşturuldu!</div>";
            header("Refresh: 2"); 
        }
    }
}

// Türkçe Gün Hesaplaması
$gunler = [];
$gun_isimleri = ['Mon' => 'Pzt', 'Tue' => 'Sal', 'Wed' => 'Çar', 'Thu' => 'Per', 'Fri' => 'Cum', 'Sat' => 'Cmt', 'Sun' => 'Paz'];

for ($i = 0; $i < 6; $i++) {
    $tarih_deger = date('Y-m-d', strtotime("+$i days"));
    $tarih_gosterim = date('d.m', strtotime("+$i days"));
    $ing_gun = date('D', strtotime("+$i days"));
    $gunler[] = ['deger' => $tarih_deger, 'gosterim' => $tarih_gosterim . ' ' . $gun_isimleri[$ing_gun]];
}

$saatler = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Berber Randevu - VIP Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">✂️ Berber VIP</a>
    <div>
        Hoş geldin, <b><?= htmlspecialchars($_SESSION['ad_soyad']) ?></b>
        <a href="cikis.php" class="logout-btn">Çıkış Yap</a>
    </div>
</div>

<div class="main-container">
    
    <div class="left-column">
        <div class="card">
            <h2>Hızlı Randevu Oluştur</h2>
            <?= $mesaj ?>
            
            <form action="index.php" method="POST">
                
                <label>Berber Seçimi</label>
                <div class="radio-grid">
                    <?php foreach ($personeller as $berber): ?>
                        <input type="radio" id="b_<?= $berber['id'] ?>" name="personel_id" value="<?= $berber['id'] ?>" required>
                        <label class="kutu" for="b_<?= $berber['id'] ?>"><?= htmlspecialchars($berber['personel_ad']) ?></label>
                    <?php endforeach; ?>
                </div>

                <label>Hizmet Seçimi</label>
                <div class="radio-grid">
                    <?php foreach ($fiyatlar as $hizmet): ?>
                        <input type="radio" id="h_<?= $hizmet['id'] ?>" name="hizmet_id" value="<?= $hizmet['id'] ?>" required>
                        <label class="kutu" for="h_<?= $hizmet['id'] ?>"><?= htmlspecialchars($hizmet['hizmet_adi'] . ' (' . $hizmet['fiyat'] . ' ₺)') ?></label>
                    <?php endforeach; ?>
                </div>

                <label>Tarih Seçimi (Önümüzdeki 6 Gün)</label>
                <div class="radio-grid">
                    <?php foreach ($gunler as $gun): ?>
                        <input type="radio" id="t_<?= $gun['deger'] ?>" name="randevu_tarihi" value="<?= $gun['deger'] ?>" required>
                        <label class="kutu" for="t_<?= $gun['deger'] ?>"><?= $gun['gosterim'] ?></label>
                    <?php endforeach; ?>
                </div>

                <label>Saat Seçimi</label>
                <div class="radio-grid">
                    <?php foreach ($saatler as $saat): ?>
                        <input type="radio" id="s_<?= $saat ?>" name="randevu_saati" value="<?= $saat ?>" required>
                        <label class="kutu" for="s_<?= $saat ?>"><?= $saat ?></label>
                    <?php endforeach; ?>
                </div>

                <button type="submit">Randevuyu Onayla</button>
            </form>
        </div>
    </div>

    <div class="right-column">
        
        <div class="card">
            <h2>Fiyat Listemiz</h2>
            <table>
                <tr><th>Hizmet</th><th>Fiyat</th></tr>
                <?php foreach ($fiyatlar as $fiyat): ?>
                <tr>
                    <td><?= htmlspecialchars($fiyat['hizmet_adi']) ?></td>
                    <td><?= htmlspecialchars($fiyat['fiyat']) ?> ₺</td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="card">
            <h2>Randevularım</h2>
            <?php if (count($randevularim) > 0): ?>
                <table>
                    <tr><th>Tarih</th><th>Saat</th><th>Hizmet</th><th>Berber</th></tr>
                    <?php foreach ($randevularim as $randevu): ?>
                    <tr>
                        <td><?= date("d.m.Y", strtotime($randevu['randevu_tarihi'])) ?></td>
                        <td><?= date("H:i", strtotime($randevu['randevu_saati'])) ?></td>
                        <td><?= htmlspecialchars($randevu['hizmet_adi']) ?></td>
                        <td><?= htmlspecialchars($randevu['personel_ad']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p style="color: #888;">Henüz alınmış bir randevunuz bulunmamaktadır.</p>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
    const doluRandevular = <?= json_encode($tum_dolu_randevular) ?>;

    const personelRadyolari = document.querySelectorAll('input[name="personel_id"]');
    const tarihRadyolari = document.querySelectorAll('input[name="randevu_tarihi"]');
    const saatRadyolari = document.querySelectorAll('input[name="randevu_saati"]');

    function saatleriKontrolEt() {
        let seciliPersonel = document.querySelector('input[name="personel_id"]:checked')?.value;
        let seciliTarih = document.querySelector('input[name="randevu_tarihi"]:checked')?.value;

        // Form her değiştiğinde önce tüm saatleri aktif et ve hover yazılarını temizle
        saatRadyolari.forEach(radio => {
            radio.disabled = false;
            let label = document.querySelector(`label[for="${radio.id}"]`);
            if(label) label.title = ""; // Başlığı temizle
        });

        if (seciliPersonel && seciliTarih) {
            doluRandevular.forEach(randevu => {
                if (randevu.personel_id == seciliPersonel && randevu.randevu_tarihi == seciliTarih) {
                    let doluSaatButonu = document.querySelector(`input[name="randevu_saati"][value="${randevu.randevu_saati}"]`);
                    
                    if (doluSaatButonu) {
                        doluSaatButonu.disabled = true;
                        if(doluSaatButonu.checked) doluSaatButonu.checked = false;
                        
                        // eğer dolu saatin üstüne gelinirse bir yazı çıkartma işlemi
                        let label = document.querySelector(`label[for="${doluSaatButonu.id}"]`);
                        if(label) label.title = "Bu saat dolu, lütfen başka bir saat seçin.";
                    }
                }
            });
        }
    }

    personelRadyolari.forEach(r => r.addEventListener('change', saatleriKontrolEt));
    tarihRadyolari.forEach(r => r.addEventListener('change', saatleriKontrolEt));
</script>

</body>
</html>