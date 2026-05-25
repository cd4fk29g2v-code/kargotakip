<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$toplam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar"))['s'];
$bugun = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE DATE(olusturma_tarihi)=CURDATE()"))['s'];
$teslim = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Teslim Edildi'"))['s'];
$edilemedi = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Teslim Edilemedi'"))['s'];
$yolda = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Yolda'"))['s'];
$dagitimda = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Dagitimda'"))['s'];
$iade = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as s FROM kargolar WHERE durum='Iade Edildi' OR durum='Iade Surecinde'"))['s'];

$yogunGun = "-";
$yogunSay = 0;

$yogun = mysqli_query($conn,
"SELECT DATE(olusturma_tarihi) as gun, COUNT(*) as say
FROM kargolar
GROUP BY DATE(olusturma_tarihi)
ORDER BY say DESC
LIMIT 1");

if($r = mysqli_fetch_assoc($yogun)){
    $yogunGun = $r['gun'];
    $yogunSay = $r['say'];
}

$durumDagilim = mysqli_query($conn,
"SELECT durum, COUNT(*) as say FROM kargolar GROUP BY durum ORDER BY say DESC");

$gunlukDagilim = mysqli_query($conn,
"SELECT DATE(olusturma_tarihi) as gun, COUNT(*) as say
FROM kargolar
GROUP BY DATE(olusturma_tarihi)
ORDER BY gun ASC
LIMIT 7");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Raporlama</title>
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
<a href="cikis.php">Çıkış</a>
</span>
</div>

<div class="container">

<h1>Raporlama ve İstatistikler</h1>

<h2>Genel Sayılar</h2>

<div class="istatistik">
<div class="sayi"><?php echo $toplam; ?></div>
<div>Toplam Kargo</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $bugun; ?></div>
<div>Bugünkü Kayıt</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $teslim; ?></div>
<div>Teslim Edilen</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $edilemedi; ?></div>
<div>Teslim Edilemeyen</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $yolda+$dagitimda; ?></div>
<div>Yolda Olanlar</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $iade; ?></div>
<div>İade</div>
</div>

<div class="istatistik">
<div class="sayi"><?php echo $yogunSay; ?></div>
<div>En Yoğun Gün (<?php echo $yogunGun; ?>)</div>
</div>

<h2>Kargo Durum Dağılımı</h2>

<p>Tüm kargoların durumlara göre dağılımı:</p>

<?php while($d = mysqli_fetch_assoc($durumDagilim)){

if($toplam>0){
    $oran = round(($d['say']/$toplam)*100,1);
}else{
    $oran = 0;
}

$genislik = $oran;
if($genislik<10) $genislik = 10;

?>

<div style="margin:8px 0;">
<div><b><?php echo $d['durum']; ?></b> - <?php echo $d['say']; ?> kargo (%<?php echo $oran; ?>)</div>
<div class="bar">
<div class="bar-dolu" style="width:<?php echo $genislik; ?>%;">
<?php echo $d['say']; ?>
</div>
</div>
</div>

<?php } ?>

<h2>Son 7 Gün Kargo Hareketi</h2>

<?php if(mysqli_num_rows($gunlukDagilim)==0){ ?>

<p>Henüz kayıt yok.</p>

<?php }else{ ?>

<?php while($g = mysqli_fetch_assoc($gunlukDagilim)){

$genislik = $g['say']*20;
if($genislik>100) $genislik=100;
if($genislik<10) $genislik=10;

?>

<div style="margin:8px 0;">
<div><b><?php echo $g['gun']; ?></b> - <?php echo $g['say']; ?> kargo</div>
<div class="bar">
<div class="bar-dolu" style="width:<?php echo $genislik; ?>%;">
<?php echo $g['say']; ?>
</div>
</div>
</div>

<?php } ?>

<?php } ?>

<h2>Teslimat Başarı Oranı</h2>

<?php
$bittiToplam = $teslim+$edilemedi;
if($bittiToplam>0){
    $basariOran = round(($teslim/$bittiToplam)*100,1);
    $hataOran = round(($edilemedi/$bittiToplam)*100,1);
}else{
    $basariOran = 0;
    $hataOran = 0;
}
?>

<div style="margin:8px 0;">
<div><b>Başarılı Teslimat</b> - <?php echo $teslim; ?> kargo (%<?php echo $basariOran; ?>)</div>
<div class="bar">
<div class="bar-dolu" style="width:<?php echo $basariOran; ?>%;background:#28a745;">
%<?php echo $basariOran; ?>
</div>
</div>
</div>

<div style="margin:8px 0;">
<div><b>Başarısız Teslimat</b> - <?php echo $edilemedi; ?> kargo (%<?php echo $hataOran; ?>)</div>
<div class="bar">
<div class="bar-dolu" style="width:<?php echo $hataOran; ?>%;background:#dc3545;">
%<?php echo $hataOran; ?>
</div>
</div>
</div>

</div>

</body>
</html>
