<?php
include("baglanti.php");

$mesaj = "";

if(isset($_SESSION['kullanici_id'])){

    if($_SESSION['rol']=='admin'){
        header("Location: admin.php");
    }else{
        header("Location: panel.php");
    }
    exit;
}

if(isset($_POST['giris'])){

    $kadi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    if(empty($kadi) || empty($sifre)){

        $mesaj = "Lütfen tüm alanları doldurunuz.";

    }else{

        $stmt = mysqli_prepare($conn,
        "SELECT * FROM kullanicilar WHERE kullanici_adi=? AND sifre=?");

        mysqli_stmt_bind_param($stmt,"ss",$kadi,$sifre);

        mysqli_stmt_execute($stmt);

        $sorgu = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($sorgu)>0){

            $kullanici = mysqli_fetch_assoc($sorgu);

            $_SESSION['kullanici_id'] = $kullanici['id'];
            $_SESSION['ad_soyad'] = $kullanici['ad_soyad'];
            $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
            $_SESSION['rol'] = $kullanici['rol'];

            if($kullanici['rol']=='admin'){
                header("Location: admin.php");
            }else{
                header("Location: panel.php");
            }
            exit;

        }else{

            $mesaj = "Kullanıcı adı veya şifre hatalı.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Giriş Yap</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="index.php">Anasayfa</a>
<a href="giris.php">Giriş Yap</a>
<a href="kayit.php">Kayıt Ol</a>
</div>

<div class="kutu">

<h1>Giriş Yap</h1>

<form method="POST">

<input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı">

<input type="password" name="sifre" placeholder="Şifre">

<button type="submit" name="giris">Giriş</button>

</form>

<?php if($mesaj!=""){ ?>
<p class="hata"><?php echo $mesaj; ?></p>
<?php } ?>

<p>Hesabın yok mu? <a href="kayit.php">Kayıt ol</a></p>

<p style="font-size:12px;color:gray;">
Test: admin / admin123<br>
Test: ahmet / 12345
</p>

</div>

</body>
</html>
