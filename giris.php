<?php
session_start();
require 'db_baglanti.php';
$mesaj = '';

// Kayıt sayfasından başarıyla yönlendirildiyse mesaji goster
if (isset($_GET['durum']) && $_GET['durum'] == 'basarili') {
    $mesaj = "<div class='basari'>Kayıt başarılı! Sisteme giriş yapabilirsiniz.</div>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kadi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    $kontrol = $db->prepare("SELECT * FROM musteriler WHERE kullanici_adi = ? AND sifre = ?");
    $kontrol->execute([$kadi, $sifre]);
    $kullanici = $kontrol->fetch(PDO::FETCH_ASSOC);
    
    if ($kullanici) {
        $_SESSION['musteri_id'] = $kullanici['id'];
        $_SESSION['ad_soyad'] = $kullanici['ad_soyad'];
        header("Location: index.php");
        exit;
    } else {
        $mesaj = "<div class='hata'>Yanlış kullanıcı adı veya şifre!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Berber Sistemi - Giriş Yap</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* sağ üstteki admin giriş butonu için css */
        .admin-link-btn {
            position: absolute;
            top: 25px;
            right: 30px;
            color: #d4af37;
            text-decoration: none;
            border: 2px solid #d4af37;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .admin-link-btn:hover {
            background-color: #d4af37;
            color: #121212;
        }
    </style>
</head>
<body>

<a href="admin.php" class="admin-link-btn">Yönetici Girişi</a>

<div class="auth-container">
    <h2>Müşteri Girişi</h2>
    <?= $mesaj ?>
    <form method="POST">
        <label>Kullanıcı Adı:</label> 
        <input type="text" name="kullanici_adi" required>
        
        <label>Şifre:</label> 
        <input type="password" name="sifre" required>
        
        <button type="submit">Giriş Yap</button>
    </form>
    <a href="kayit.php" class="auth-link">Hesabın yok mu? Kayıt Ol</a>
</div>

<div class="footer-text">
    Bu ödev Doğuş Üniversitesi Bilgisayar Programcılığı Bölümü İnternet Programcılığı dersi için proje ödevi olarak yapılmıştır.
    <strong>Hazırlayan Grup Üyeleri:</strong> <br>
    Yavuz Buğra Sorguç (202507012024) &bull; Mert Tunç Pervane (202507012049) &bull; Hasan Oğuz Uysal (202507012032)
</div>

</body>
</html>
</body>
</html>