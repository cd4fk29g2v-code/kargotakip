<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($conn,
"SELECT k.*, u.ad_soyad as kullanici_ad FROM kargolar k
LEFT JOIN kullanicilar u ON k.kullanici_id=u.id
WHERE k.id=?");

mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$sorgu = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($sorgu)==0){
    echo "Kargo bulunamadı.";
    exit;
}

$k = mysqli_fetch_assoc($sorgu);

if($_SESSION['rol']!='admin' && $k['kullanici_id']!=$_SESSION['kullanici_id']){
    echo "Bu kargoya erişim yetkiniz yok.";
    exit;
}

$renk = "#6c757d";
if($k['durum']=="Teslim Edildi") $renk = "#28a745";
if($k['durum']=="Teslim Edilemedi") $renk = "#dc3545";
if($k['durum']=="Yolda") $renk = "#ffc107";
if($k['durum']=="Dagitimda") $renk = "#fd7e14";
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kargo Detayı</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<?php if($_SESSION['rol']=='admin'){ ?>
<a href="admin.php">Anasayfa</a>
<a href="liste.php">Kargo Listesi</a>
<a href="kargo_ekle.php">Kargo Ekle</a>
<a href="teslim_edilemeyen.php">Teslim Edilemeyen</a>
<a href="rapor.php">Raporlama</a>
<a href="kullanici_yonetim.php">Kullanıcılar</a>
<?php }else{ ?>
<a href="panel.php">Panelim</a>
<a href="bildirimler.php">Bildirimler</a>
<a href="index.php">Kargo Sorgula</a>
<?php } ?>
<span class="cikis">
<a href="cikis.php">Çıkış</a>
</span>
</div>

<div class="container">

<h1>Kargo Detayı</h1>

<div class="kart">

<p><b>Takip No:</b> <?php echo $k['takip_no']; ?></p>

<p><b>Durum:</b>
<span class="durum" style="background:<?php echo $renk; ?>;">
<?php echo $k['durum']; ?>
</span>
</p>

<p><b>Gönderici:</b> <?php echo $k['gonderici']; ?></p>

<p><b>Alıcı:</b> <?php echo $k['alici']; ?></p>

<p><b>Telefon:</b> <?php echo $k['telefon']; ?></p>

<p><b>Adres:</b> <?php echo $k['adres']; ?></p>

<p><b>Oluşturma Tarihi:</b> <?php echo $k['olusturma_tarihi']; ?></p>

<?php if($k['teslim_tarihi']!=""){ ?>
<p><b>Teslim Tarihi:</b> <?php echo $k['teslim_tarihi']; ?></p>
<?php } ?>

<?php if($k['teslim_nedeni']!=""){ ?>
<p><b>Teslim Notu:</b> <?php echo $k['teslim_nedeni']; ?></p>
<?php } ?>

<?php if($k['kullanici_ad']!=""){ ?>
<p><b>Atanan Kullanıcı:</b> <?php echo $k['kullanici_ad']; ?></p>
<?php } ?>

</div>

<?php if($_SESSION['rol']=='admin'){ ?>
<a class="buton" href="kargo_duzenle.php?id=<?php echo $k['id']; ?>">Güncelle</a>
<a class="buton kirmizi" href="kargo_sil.php?id=<?php echo $k['id']; ?>"
onclick="return confirm('Bu kargo silinecek, emin misiniz?');">Sil</a>
<a class="buton" href="liste.php" style="background:gray;">Geri</a>
<?php }else{ ?>
<a class="buton" href="panel.php" style="background:gray;">Geri</a>
<?php } ?>

</div>

</body>
</html>
