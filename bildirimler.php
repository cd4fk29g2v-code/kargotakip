<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php");
    exit;
}

$kid = $_SESSION['kullanici_id'];

if(isset($_POST['okudum'])){
    mysqli_query($conn,"UPDATE bildirimler SET okundu=1 WHERE kullanici_id=$kid");
}

$bildirimler = mysqli_query($conn,
"SELECT * FROM bildirimler WHERE kullanici_id=$kid ORDER BY tarih DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Bildirimler</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<?php if($_SESSION['rol']=='admin'){ ?>
<a href="admin.php">Anasayfa</a>
<a href="liste.php">Kargo Listesi</a>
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

<h1>Bildirimlerim</h1>

<form method="POST" style="text-align:right;">
<button type="submit" name="okudum">Tümünü Okundu Yap</button>
</form>

<?php if(mysqli_num_rows($bildirimler)==0){ ?>

<p class="basarili">Henüz bildiriminiz bulunmamaktadır.</p>

<?php }else{ ?>

<?php while($b = mysqli_fetch_assoc($bildirimler)){ ?>

<div class="kart <?php if($b['okundu']==1) echo "okundu"; ?>">
<p><?php echo $b['mesaj']; ?></p>
<p style="font-size:11px;color:gray;">
<?php echo $b['tarih']; ?>
<?php if($b['okundu']==0) echo " - <b>YENİ</b>"; ?>
</p>
</div>

<?php } ?>

<?php } ?>

</div>

</body>
</html>
