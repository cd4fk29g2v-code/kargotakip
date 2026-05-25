<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$mesaj = "";
$basarili = "";

if(isset($_POST['ekle'])){

    $ad = trim($_POST['ad_soyad']);
    $kadi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);
    $rol = trim($_POST['rol']);

    if(empty($ad) || empty($kadi) || empty($sifre)){

        $mesaj = "Tüm alanları doldurunuz.";

    }else{

        $stmt = mysqli_prepare($conn,
        "SELECT id FROM kullanicilar WHERE kullanici_adi=?");
        mysqli_stmt_bind_param($stmt,"s",$kadi);
        mysqli_stmt_execute($stmt);
        $r = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($r)>0){

            $mesaj = "Bu kullanıcı adı zaten kayıtlı.";

        }else{

            $stmt = mysqli_prepare($conn,
            "INSERT INTO kullanicilar(ad_soyad,kullanici_adi,sifre,rol) VALUES(?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"ssss",$ad,$kadi,$sifre,$rol);

            if(mysqli_stmt_execute($stmt)){
                $basarili = "Kullanıcı eklendi.";
            }else{
                $mesaj = "Hata oluştu.";
            }
        }
    }
}

if(isset($_GET['sil'])){

    $sid = (int)$_GET['sil'];

    if($sid==$_SESSION['kullanici_id']){
        $mesaj = "Kendi hesabınızı silemezsiniz.";
    }else{
        mysqli_query($conn,"DELETE FROM kullanicilar WHERE id=$sid");
        $basarili = "Kullanıcı silindi.";
    }
}

$kullanicilar = mysqli_query($conn,
"SELECT * FROM kullanicilar ORDER BY rol,ad_soyad");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kullanıcı Yönetimi</title>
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

<h1>Kullanıcı Yönetimi</h1>

<?php if($basarili!=""){ ?>
<p class="basarili"><?php echo $basarili; ?></p>
<?php } ?>

<?php if($mesaj!=""){ ?>
<p class="hata"><?php echo $mesaj; ?></p>
<?php } ?>

<h2>Yeni Kullanıcı Ekle</h2>

<form method="POST">

<input type="text" name="ad_soyad" placeholder="Ad Soyad">
<input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı">
<input type="text" name="sifre" placeholder="Şifre">
<select name="rol">
<option value="kullanici">Kullanıcı</option>
<option value="admin">Admin</option>
</select>
<button type="submit" name="ekle">Ekle</button>

</form>

<h2>Kayıtlı Kullanıcılar</h2>

<table>
<tr>
<th>ID</th>
<th>Ad Soyad</th>
<th>Kullanıcı Adı</th>
<th>Rol</th>
<th>Kayıt Tarihi</th>
<th>İşlem</th>
</tr>

<?php while($u = mysqli_fetch_assoc($kullanicilar)){ ?>
<tr>
<td><?php echo $u['id']; ?></td>
<td><?php echo $u['ad_soyad']; ?></td>
<td><?php echo $u['kullanici_adi']; ?></td>
<td><b><?php echo $u['rol']; ?></b></td>
<td><?php echo $u['olusturma_tarihi']; ?></td>
<td>
<?php if($u['id']!=$_SESSION['kullanici_id']){ ?>
<a class="buton kirmizi" href="?sil=<?php echo $u['id']; ?>"
onclick="return confirm('Kullanıcıyı silmek istediğinize emin misiniz?');">Sil</a>
<?php }else{ ?>
(Mevcut Admin)
<?php } ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
