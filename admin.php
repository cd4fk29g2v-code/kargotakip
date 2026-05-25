<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$toplam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar"))['s'];
$bugun = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE DATE(olusturma_tarihi)=CURDATE()"))['s'];
$teslim = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Teslim Edildi'"))['s'];
$yolda = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Yolda' OR durum='Dagitimda'"))['s'];
$edilemedi = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Teslim Edilemedi'"))['s'];
$kullaniciSayi = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kullanicilar"))['s'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Admin Paneli</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="admin.php">Anasayfa</a>
<a href="liste.php">Kargo Listesi</a>
<a href="kargo_ekle.php">Kargo Ekle</a>
<a href="teslim_edilemeyen.php">Teslim Edilemeyen</a>
<a href="rapor.php">Raporlama</a>
<a href="kullanici_yonetim.php">Kullanıcılar</a>
<span class="cikis">
Admin: <?php echo $_SESSION['ad_soyad']; ?>
<a href="cikis.php">Çıkış</a>
</span>
</div>

<div class="container">

<h1>Admin Paneli</h1>

<p>Hoşgeldin <b><?php echo $_SESSION['ad_soyad']; ?></b>. Kargo takip sisteminin yönetim ekranındasın.</p>

<h2>Genel Bakış</h2>

<div class="istatistik">
<div class="sayi"><?php echo $toplam; ?></div>
<div>Toplam Kargo</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $bugun; ?></div>
<div>Bugün Oluşturulan</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $teslim; ?></div>
<div>Teslim Edilen</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $yolda; ?></div>
<div>Yolda / Dağıtımda</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $edilemedi; ?></div>
<div>Teslim Edilemeyen</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $kullaniciSayi; ?></div>
<div>Kayıtlı Kullanıcı</div>
</div>

<h2>Hızlı İşlemler</h2>

<a class="buton" href="kargo_ekle.php">Yeni Kargo Ekle</a>
<a class="buton" href="liste.php">Tüm Kargoları Gör</a>
<a class="buton" href="rapor.php">Detaylı Raporlar</a>
<a class="buton" href="teslim_edilemeyen.php">Teslim Edilemeyenler</a>

</div>

</body>
</html>
