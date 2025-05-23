<?php
session_start(); 

$ogrenci_no_kismı = 'g231210087'; 
$beklenen_kullanici_adi = $ogrenci_no_kismı . '@sakarya.edu.tr';
$beklenen_sifre = $ogrenci_no_kismı;

$hata_mesaji = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kullanici_adi = isset($_POST['username']) ? trim($_POST['username']) : '';
    $sifre = isset($_POST['password']) ? $_POST['password'] : ''; 

    if (empty($kullanici_adi) || empty($sifre)) {
        $hata_mesaji = 'Kullanıcı adı ve şifre alanları boş bırakılamaz.';
        header("Location: login.html?error=" . urlencode($hata_mesaji));
        exit();
    }

    if (!filter_var($kullanici_adi, FILTER_VALIDATE_EMAIL)) {
        $hata_mesaji = 'Kullanıcı adı geçerli bir e-posta formatında olmalıdır.';
        header("Location: login.html?error=" . urlencode($hata_mesaji));
        exit();
    }


    if ($kullanici_adi === $beklenen_kullanici_adi && $sifre === $beklenen_sifre) {

        $_SESSION['loggedin_user_id'] = $ogrenci_no_kismı;
        $_SESSION['loggedin_user_email'] = $kullanici_adi;

        echo "<!DOCTYPE html>";
        echo "<html lang='tr'>";
        echo "<head>";
        echo "    <meta charset='UTF-8'>";
        echo "    <meta name='viewport' content='width=device-width, initial-scale=1.0'>";
        echo "    <title>Giriş Başarılı - Hoş Geldiniz</title>";
        echo "    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
        echo "    <style>";
        echo "        body { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; background-color: #e9ecef; text-align: center; font-family: Arial, sans-serif; }";
        echo "        .welcome-card { max-width: 500px; width: 100%; padding: 2rem; background-color: #fff; border-radius: .75rem; box-shadow: 0 .5rem 1rem rgba(0,0,0,.15); }";
        echo "        .welcome-card h1 { color: #198754; }"; 
        echo "        .welcome-card strong { color: #0d6efd; }"; 
        echo "    </style>";
        echo "</head>";
        echo "<body>";
        echo "    <div class='welcome-card'>";
        echo "        <h1 class='display-5 mb-3'>Giriş Başarılı!</h1>";
        echo "        <p class='lead fs-4'>Hoş Geldiniz, <strong class='fw-bold'>" . htmlspecialchars($ogrenci_no_kismı) . "</strong>!</p>";
        echo "        <hr class='my-4'>";
        echo "        <p>Proje sayfalarını keşfetmeye devam edebilirsiniz.</p>";
        echo "        <a href='index.html' class='btn btn-primary btn-lg mt-3'>Ana Sayfaya Git</a>";
        echo "    </div>";
        echo "    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>";
        echo "</body>";
        echo "</html>";
        exit(); 

    } else {
        $hata_mesaji = 'Kullanıcı adı veya şifre hatalı. Lütfen tekrar deneyin.';
        header("Location: login.html?error=" . urlencode($hata_mesaji));
        exit();
    }

} else {
    header("Location: login.html");
    exit();
}
?>