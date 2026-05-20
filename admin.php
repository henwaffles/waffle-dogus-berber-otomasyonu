<?php
session_start();
require 'db_baglanti.php';
$mesaj = '';

// Eğer zaten giriş yapmışsa direkt admin panele at
if (isset($_SESSION['admin_id'])) {
    header("Location: panel.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kadi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    $kontrol = $db->prepare("SELECT * FROM admin WHERE kullanici_adi = ? AND sifre = ?");
    $kontrol->execute([$kadi, $sifre]);
    $admin = $kontrol->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        // yonetici için ozel oturum oluşturuyoruz
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_kadi'] = $admin['kullanici_adi'];
        header("Location: panel.php");
        exit;
    } else {
        $mesaj = "<div class='hata'>Hatalı kullanıcı adı veya şifre!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetici Girişi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- yönetici giriş formu -->
<div class="auth-container">
    <h2>Yönetici Girişi</h2>
    <?= $mesaj ?>
    <form method="POST">
        <label>Kullanıcı Adı:</label> 
        <input type="text" name="kullanici_adi" required>
        
        <label>Şifre:</label> 
        <input type="password" name="sifre" required>
        
        <button type="submit">Sisteme Gir</button>
    </form>
    <a href="giris.php" class="auth-link">Müşteri Girişine Dön</a>
</div>
</body>
</html>