<?php
include("baglanti.php");

$mesaj = "";
$basarili = "";

if(isset($_POST['kayit'])){

    $ad = trim($_POST['ad_soyad']);
    $kadi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);
    $sifre2 = trim($_POST['sifre2']);

    if(empty($ad) || empty($kadi) || empty($sifre) || empty($sifre2)){

        $mesaj = "Lütfen tüm alanları doldurunuz.";

    }else if(strlen($sifre)<4){

        $mesaj = "Şifre en az 4 karakter olmalıdır.";

    }else if($sifre!=$sifre2){

        $mesaj = "Şifreler aynı değil.";

    }else{

        $stmt = mysqli_prepare($conn,
        "SELECT id FROM kullanicilar WHERE kullanici_adi=?");
        mysqli_stmt_bind_param($stmt,"s",$kadi);
        mysqli_stmt_execute($stmt);
        $sorgu = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($sorgu)>0){

            $mesaj = "Bu kullanıcı adı zaten alınmış.";

        }else{

            $stmt = mysqli_prepare($conn,
            "INSERT INTO kullanicilar(ad_soyad,kullanici_adi,sifre,rol)
            VALUES(?,?,?,'kullanici')");

            mysqli_stmt_bind_param($stmt,"sss",$ad,$kadi,$sifre);

            if(mysqli_stmt_execute($stmt)){

                $basarili = "Kayıt başarılı. Giriş yapabilirsiniz.";

            }else{

                $mesaj = "Kayıt sırasında bir hata oluştu.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kayıt Ol</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="index.php">Anasayfa</a>
<a href="giris.php">Giriş Yap</a>
<a href="kayit.php">Kayıt Ol</a>
</div>

<div class="kutu">

<h1>Kayıt Ol</h1>

<form method="POST">

<input type="text" name="ad_soyad" placeholder="Ad Soyad">

<input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı">

<input type="password" name="sifre" placeholder="Şifre">

<input type="password" name="sifre2" placeholder="Şifre (Tekrar)">

<button type="submit" name="kayit">Kayıt Ol</button>

</form>

<?php if($mesaj!=""){ ?>
<p class="hata"><?php echo $mesaj; ?></p>
<?php } ?>

<?php if($basarili!=""){ ?>
<p class="basarili"><?php echo $basarili; ?></p>
<?php } ?>

<p>Zaten hesabın var mı? <a href="giris.php">Giriş yap</a></p>

</div>

</body>
</html>
