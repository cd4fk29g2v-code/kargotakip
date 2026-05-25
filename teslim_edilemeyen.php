<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$mesaj = "";

if(isset($_POST['iade'])){

    $id = (int)$_POST['id'];

    $stmt = mysqli_prepare($conn,"SELECT * FROM kargolar WHERE id=?");
    mysqli_stmt_bind_param($stmt,"i",$id);
    mysqli_stmt_execute($stmt);
    $k = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if($k){
        $yeni = "Iade Surecinde";
        $stmt = mysqli_prepare($conn,"UPDATE kargolar SET durum=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,"si",$yeni,$id);
        mysqli_stmt_execute($stmt);

        if($k['kullanici_id']!=""){
            $msg = "Kargonuz (".$k['takip_no'].") iade sürecine alındı.";
            $b = mysqli_prepare($conn,
            "INSERT INTO bildirimler(kullanici_id,mesaj) VALUES(?,?)");
            $kid = $k['kullanici_id'];
            mysqli_stmt_bind_param($b,"is",$kid,$msg);
            mysqli_stmt_execute($b);
        }

        $mesaj = "Kargo iade sürecine alındı.";
    }
}

if(isset($_POST['yeniden'])){

    $id = (int)$_POST['id'];

    $stmt = mysqli_prepare($conn,"SELECT * FROM kargolar WHERE id=?");
    mysqli_stmt_bind_param($stmt,"i",$id);
    mysqli_stmt_execute($stmt);
    $k = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if($k){
        $yeni = "Yeniden Dagitima Cikti";
        $stmt = mysqli_prepare($conn,"UPDATE kargolar SET durum=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,"si",$yeni,$id);
        mysqli_stmt_execute($stmt);

        if($k['kullanici_id']!=""){
            $msg = "Kargonuz (".$k['takip_no'].") yeniden dağıtıma çıktı.";
            $b = mysqli_prepare($conn,
            "INSERT INTO bildirimler(kullanici_id,mesaj) VALUES(?,?)");
            $kid = $k['kullanici_id'];
            mysqli_stmt_bind_param($b,"is",$kid,$msg);
            mysqli_stmt_execute($b);
        }

        $mesaj = "Kargo yeniden dağıtıma alındı.";
    }
}

$liste = mysqli_query($conn,
"SELECT * FROM kargolar
WHERE durum='Teslim Edilemedi' OR durum='Subede Bekliyor' OR durum='Iade Surecinde' OR durum='Iade Edildi'
ORDER BY olusturma_tarihi DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Teslim Edilemeyen Kargolar</title>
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

<h1>Teslim Edilemeyen / İade Kargolar</h1>

<?php if($mesaj!=""){ ?>
<p class="basarili"><?php echo $mesaj; ?></p>
<?php } ?>

<p>Bu ekranda teslim edilemeyen, şubede bekleyen ve iade sürecindeki kargolar yönetilir.</p>

<?php if(mysqli_num_rows($liste)==0){ ?>

<p class="basarili">Sistemde teslim edilemeyen kargo bulunmamaktadır.</p>

<?php }else{ ?>

<table>
<tr>
<th>Takip No</th>
<th>Alıcı</th>
<th>Telefon</th>
<th>Adres</th>
<th>Durum</th>
<th>Sebep</th>
<th>İşlemler</th>
</tr>

<?php while($k = mysqli_fetch_assoc($liste)){

$renk = "#dc3545";
if($k['durum']=="Subede Bekliyor") $renk = "#17a2b8";
if($k['durum']=="Iade Surecinde") $renk = "#6f42c1";
if($k['durum']=="Iade Edildi") $renk = "#6f42c1";

?>
<tr>
<td><?php echo $k['takip_no']; ?></td>
<td><?php echo $k['alici']; ?></td>
<td><?php echo $k['telefon']; ?></td>
<td><?php echo $k['adres']; ?></td>
<td>
<span class="durum" style="background:<?php echo $renk; ?>;">
<?php echo $k['durum']; ?>
</span>
</td>
<td><?php echo $k['teslim_nedeni']; ?></td>
<td>
<a class="buton" href="kargo_duzenle.php?id=<?php echo $k['id']; ?>">Detaylı Güncelle</a>

<?php if($k['durum']=="Teslim Edilemedi" || $k['durum']=="Subede Bekliyor"){ ?>

<form method="POST" style="display:inline;">
<input type="hidden" name="id" value="<?php echo $k['id']; ?>">
<button type="submit" name="yeniden" class="yesil">Yeniden Dağıt</button>
</form>

<form method="POST" style="display:inline;">
<input type="hidden" name="id" value="<?php echo $k['id']; ?>">
<button type="submit" name="iade" class="kirmizi">İade Başlat</button>
</form>

<?php } ?>

</td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>
