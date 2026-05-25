<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php");
    exit;
}

if($_SESSION['rol']=='admin'){
    header("Location: admin.php");
    exit;
}

$kid = $_SESSION['kullanici_id'];

$stmt = mysqli_prepare($conn,
"SELECT * FROM kargolar WHERE kullanici_id=? ORDER BY olusturma_tarihi DESC");
mysqli_stmt_bind_param($stmt,"i",$kid);
mysqli_stmt_execute($stmt);
$kargolar = mysqli_stmt_get_result($stmt);

$okunmamis = 0;
$r = mysqli_query($conn,"SELECT COUNT(*) as say FROM bildirimler WHERE kullanici_id=$kid AND okundu=0");
if($r){
    $okunmamis = mysqli_fetch_assoc($r)['say'];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Panelim</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="panel.php">Panelim</a>
<a href="bildirimler.php">Bildirimler (<?php echo $okunmamis; ?>)</a>
<a href="index.php">Kargo Sorgula</a>
<span class="cikis">
Hoşgeldin, <?php echo $_SESSION['ad_soyad']; ?>
<a href="cikis.php">Çıkış</a>
</span>
</div>

<div class="container">

<h1>Kargolarım</h1>

<p>Aşağıda size atanmış kargolar listelenmiştir.</p>

<?php if(mysqli_num_rows($kargolar)==0){ ?>

<p class="hata">Henüz size atanmış kargo bulunmamaktadır.</p>

<?php }else{ ?>

<table>
<tr>
<th>Takip No</th>
<th>Gönderici</th>
<th>Adres</th>
<th>Durum</th>
<th>Oluşturma</th>
<th>Detay</th>
</tr>

<?php while($k = mysqli_fetch_assoc($kargolar)){

$renk = "#6c757d";
if($k['durum']=="Teslim Edildi") $renk = "#28a745";
if($k['durum']=="Teslim Edilemedi") $renk = "#dc3545";
if($k['durum']=="Yolda") $renk = "#ffc107";
if($k['durum']=="Dagitimda") $renk = "#fd7e14";

?>
<tr>
<td><?php echo $k['takip_no']; ?></td>
<td><?php echo $k['gonderici']; ?></td>
<td><?php echo $k['adres']; ?></td>
<td>
<span class="durum" style="background:<?php echo $renk; ?>;">
<?php echo $k['durum']; ?>
</span>
</td>
<td><?php echo $k['olusturma_tarihi']; ?></td>
<td><a class="buton" href="kargo_detay.php?id=<?php echo $k['id']; ?>">Detay</a></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>
