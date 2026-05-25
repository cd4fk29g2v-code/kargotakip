<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$id = 0;
if(isset($_GET['id'])) $id = (int)$_GET['id'];
if(isset($_POST['id'])) $id = (int)$_POST['id'];

$stmt = mysqli_prepare($conn,"SELECT * FROM kargolar WHERE id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$sorgu = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($sorgu)==0){
    echo "Kargo bulunamadı.";
    exit;
}

$k = mysqli_fetch_assoc($sorgu);

if(isset($_POST['sil'])){

    $stmt = mysqli_prepare($conn,"DELETE FROM kargolar WHERE id=?");
    mysqli_stmt_bind_param($stmt,"i",$id);

    if(mysqli_stmt_execute($stmt)){
        header("Location: liste.php");
        exit;
    }else{
        echo "Silme işlemi başarısız.";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kargo Sil</title>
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

<h1>Kargo Silme Onayı</h1>

<p class="hata">Aşağıdaki kargoyu silmek üzeresiniz. Bu işlem geri alınamaz.</p>

<div class="kart">

<p><b>Takip No:</b> <?php echo $k['takip_no']; ?></p>
<p><b>Gönderici:</b> <?php echo $k['gonderici']; ?></p>
<p><b>Alıcı:</b> <?php echo $k['alici']; ?></p>
<p><b>Adres:</b> <?php echo $k['adres']; ?></p>
<p><b>Durum:</b> <?php echo $k['durum']; ?></p>

</div>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $k['id']; ?>">

<button type="submit" name="sil" class="kirmizi">Evet, Sil</button>
<a class="buton" href="liste.php" style="background:gray;">İptal</a>

</form>

</div>

</body>
</html>
