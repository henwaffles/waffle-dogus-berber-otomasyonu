<?php
require 'db_baglanti.php';
$mesaj = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // değişkenleri burda tanımlıyoruz trim de tıraşlamak anlamına geliyor yani mesela 
    // "Ahmet     " şeklinde yazılırsa kullanıcı adını direkt Ahmet diye almak için tıraşlıyoruz
    $ad = trim($_POST['ad_soyad']);
    $tel = trim($_POST['telefon']);
    $kadi = trim($_POST['kullanici_adi']);
    $sifre = $_POST['sifre'];
    // burada şifre-kullanıcı adı veya ad soyad bilgilerinde girildigidnfe hata olması durmumunda çıkacak hata yazılarını yazıyoruz
    // kontrol ederken de strlen kullanıyoruz bu stringlenghtin kısaltmasıdır stringin uzunlugunu ifade eder 
    // if bloklarıyla bunu kontrol ediyoruz

    if (strlen($sifre) < 8) {
        $mesaj = "<div class='hata'>Şifreniz en az 8 karakter olmalıdır!</div>";
    } elseif (!preg_match('/^0[0-9]{10}$/', $tel)) {
        $mesaj = "<div class='hata'>Telefon 0 ile başlamalı ve 11 haneli olmalıdır.</div>";
    } elseif (strlen($kadi) < 3 || strlen($kadi) > 50) {
        $mesaj = "<div class='hata'>Kullanıcı adı 3-50 karakter arası olmalıdır!</div>";
    } elseif (strlen($ad) < 3 || strlen($ad) > 100) {
        $mesaj = "<div class='hata'>Lütfen geçerli bir ad soyad giriniz!</div>";
    } else {
        $kontrol = $db->prepare("SELECT * FROM musteriler WHERE kullanici_adi = ? OR telefon = ?");
        $kontrol->execute([$kadi, $tel]);
        
        if ($kontrol->rowCount() > 0) {
            $mesaj = "<div class='hata'>Kullanıcı adı veya telefon zaten kayıtlı!</div>";
        } else {
            $ekle = $db->prepare("INSERT INTO musteriler (ad_soyad, telefon, kullanici_adi, sifre) VALUES (?, ?, ?, ?)");
            if ($ekle->execute([$ad, $tel, $kadi, $sifre])) {
                // kayit basarili olduysa giriş sayfasına yönlendiriyopruz
                header("Location: giris.php?durum=basarili");
                exit;
            } else {
                // kayit sirasında oluşabilecek hatalar için hata mesajı
                $mesaj = "<div class='hata'>Kayıt sırasında bir hata oluştu.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Berber Sistem - Kayıt Ol</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <h2>Müşteri Kayıt</h2>
    <?= $mesaj ?>
    <!-- auth için form açıyoruz burada kayıt olma sayfasının html kısmını hallediyoruz -->
    <form method="POST">
        <label>Ad Soyad:</label> 
        <input type="text" name="ad_soyad" minlength="3" maxlength="100" required>
        
        <label>Telefon:</label> 
        <input type="tel" name="telefon" placeholder="05XXXXXXXXX" required>
        
        <label>Kullanıcı Adı:</label> 
        <input type="text" name="kullanici_adi" minlength="3" maxlength="50" required>
        
        <label>Şifre:</label> 
        <input type="password" name="sifre" minlength="8" required>
        
        <button type="submit">Kayıt Ol</button>
    </form>
    <a href="giris.php" class="auth-link">Zaten hesabın var mı? Giriş Yap</a>
</div>
<script>
    // bunun amacı tamamen telefon numarası doğru yazıldı mı kontrol etmek
    // normalde javascript kullanabiliyor muyduk bilmiyorum ama bunu başka şekilde çözemedim
    // kodun çalışma mantığı da 0 - 9 rakamları haricinde (^ hariç demektir) her şeyi sil
    // yani kullanıcı telefon numarasında rakam harici bir şey girerse onu girmesini engelliyoruz
    const telKutu = document.querySelector('input[name="telefon"]');
    telKutu.addEventListener('input', function (e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
</body>
</html>