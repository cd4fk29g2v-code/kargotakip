<?php
include("baglanti.php");

$sonuc = "";
$kargo = null;

if(isset($_POST['ara'])){

    $takip = trim($_POST['takip_no']);

    if(empty($takip)){

        $sonuc = "Lütfen takip numarası giriniz.";

    }else{

        $stmt = mysqli_prepare($conn,
        "SELECT * FROM kargolar WHERE takip_no=?");

        mysqli_stmt_bind_param($stmt,"s",$takip);

        mysqli_stmt_execute($stmt);

        $sorgu = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($sorgu)>0){

            $kargo = mysqli_fetch_assoc($sorgu);

        }else{

            $sonuc = "Kargo bulunamadı.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kargo Takip</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="index.php">Anasayfa</a>
<a href="giris.php">Giriş Yap</a>
<a href="kayit.php">Kayıt Ol</a>

<?php if(isset($_SESSION['kullanici_id'])){ ?>
<span class="cikis">
<a href="<?php if($_SESSION['rol']=='admin'){echo 'admin.php';}else{echo 'panel.php';} ?>">Panelim</a>
<a href="cikis.php">Çıkış</a>
</span>
<?php } ?>
</div>

<div class="kutu">

<h1>Kargo Takip Sistemi</h1>

<p>Takip numaranızı yazarak kargonuzun durumunu sorgulayabilirsiniz.</p>

<form method="POST">

<input type="text" name="takip_no" placeholder="Takip Numarası (örnek: KR12345)">

<button type="submit" name="ara">Sorgula</button>

</form>

<?php if($sonuc!=""){ ?>
<p class="hata"><?php echo $sonuc; ?></p>
<?php } ?>

<?php if($kargo){

$renk = "#6c757d";
if($kargo['durum']=="Teslim Edildi") $renk = "#28a745";
if($kargo['durum']=="Teslim Edilemedi") $renk = "#dc3545";
if($kargo['durum']=="Yolda") $renk = "#ffc107";
if($kargo['durum']=="Dagitimda") $renk = "#fd7e14";

?>
<div class="kart" style="text-align:left;">
<p><b>Takip No:</b> <?php echo $kargo['takip_no']; ?></p>
<p><b>Gönderici:</b> <?php echo $kargo['gonderici']; ?></p>
<p><b>Alıcı:</b> <?php echo $kargo['alici']; ?></p>
<p><b>Adres:</b> <?php echo $kargo['adres']; ?></p>
<p><b>Durum:</b>
<span class="durum" style="background:<?php echo $renk; ?>;">
<?php echo $kargo['durum']; ?>
</span>
</p>
<p><b>Oluşturma:</b> <?php echo $kargo['olusturma_tarihi']; ?></p>
<?php if($kargo['teslim_tarihi']!=""){ ?>
<p><b>Teslim Tarihi:</b> <?php echo $kargo['teslim_tarihi']; ?></p>
<?php } ?>
<?php if($kargo['teslim_nedeni']!=""){ ?>
<p><b>Teslim Notu:</b> <?php echo $kargo['teslim_nedeni']; ?></p>
<?php } ?>
</div>
<?php } ?>

</div>

</body>
</html>
