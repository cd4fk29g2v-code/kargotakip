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

$mesaj = "";
$basarili = "";

$durumListesi = array(
    "Hazirlaniyor","Kargoya Verildi","Yolda","Dagitimda",
    "Teslim Edildi","Teslim Edilemedi","Subede Bekliyor",
    "Yeniden Dagitima Cikti","Iade Surecinde","Iade Edildi"
);

if(isset($_POST['guncelle'])){

    $gonderici = trim($_POST['gonderici']);
    $alici = trim($_POST['alici']);
    $telefon = trim($_POST['telefon']);
    $adres = trim($_POST['adres']);
    $durum = trim($_POST['durum']);
    $teslim_nedeni = trim($_POST['teslim_nedeni']);

    if(empty($gonderici) || empty($alici) || empty($adres) || empty($durum)){

        $mesaj = "Zorunlu alanlar boş bırakılamaz.";

    }else{

        $eskiDurum = $k['durum'];

        $teslim_tarihi = $k['teslim_tarihi'];

        if($durum=="Teslim Edildi" && $teslim_tarihi==""){
            $teslim_tarihi = date("Y-m-d H:i:s");
        }

        $stmt = mysqli_prepare($conn,
        "UPDATE kargolar SET gonderici=?,alici=?,telefon=?,adres=?,durum=?,teslim_nedeni=?,teslim_tarihi=?
        WHERE id=?");

        mysqli_stmt_bind_param($stmt,"sssssssi",
        $gonderici,$alici,$telefon,$adres,$durum,$teslim_nedeni,$teslim_tarihi,$id);

        if(mysqli_stmt_execute($stmt)){

            if($eskiDurum!=$durum && $k['kullanici_id']!=""){
                $msg = "Kargonuz (".$k['takip_no'].") durumu değişti: ".$durum;
                $b = mysqli_prepare($conn,
                "INSERT INTO bildirimler(kullanici_id,mesaj) VALUES(?,?)");
                $kid = $k['kullanici_id'];
                mysqli_stmt_bind_param($b,"is",$kid,$msg);
                mysqli_stmt_execute($b);
            }

            $basarili = "Kargo başarıyla güncellendi.";

            $stmt = mysqli_prepare($conn,"SELECT * FROM kargolar WHERE id=?");
            mysqli_stmt_bind_param($stmt,"i",$id);
            mysqli_stmt_execute($stmt);
            $k = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        }else{

            $mesaj = "Güncelleme sırasında bir hata oluştu.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kargo Güncelle</title>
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

<h1>Kargo Güncelle (<?php echo $k['takip_no']; ?>)</h1>

<?php if($basarili!=""){ ?>
<p class="basarili"><?php echo $basarili; ?></p>
<?php } ?>

<?php if($mesaj!=""){ ?>
<p class="hata"><?php echo $mesaj; ?></p>
<?php } ?>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $k['id']; ?>">

<p>
<label>Takip Numarası:</label><br>
<input type="text" value="<?php echo $k['takip_no']; ?>" disabled>
</p>

<p>
<label>Gönderici:</label><br>
<input type="text" name="gonderici" value="<?php echo $k['gonderici']; ?>">
</p>

<p>
<label>Alıcı:</label><br>
<input type="text" name="alici" value="<?php echo $k['alici']; ?>">
</p>

<p>
<label>Telefon:</label><br>
<input type="text" name="telefon" value="<?php echo $k['telefon']; ?>">
</p>

<p>
<label>Adres:</label><br>
<textarea name="adres" rows="3"><?php echo $k['adres']; ?></textarea>
</p>

<p>
<label>Durum:</label><br>
<select name="durum">
<?php foreach($durumListesi as $d){ ?>
<option value="<?php echo $d; ?>" <?php if($d==$k['durum']) echo "selected"; ?>>
<?php echo $d; ?>
</option>
<?php } ?>
</select>
</p>

<p>
<label>Teslim Notu / Nedeni (opsiyonel):</label><br>
<textarea name="teslim_nedeni" rows="2" placeholder="Örnek: Alıcı adreste bulunamadı"><?php echo $k['teslim_nedeni']; ?></textarea>
</p>

<button type="submit" name="guncelle">Güncelle</button>
<a class="buton" href="liste.php" style="background:gray;">İptal</a>

</form>

</div>

</body>
</html>
