<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$mesaj = "";
$basarili = "";

$kullanicilar = mysqli_query($conn,
"SELECT id,ad_soyad,kullanici_adi FROM kullanicilar WHERE rol='kullanici' ORDER BY ad_soyad");

if(isset($_POST['ekle'])){

    $takip = trim($_POST['takip_no']);
    $gonderici = trim($_POST['gonderici']);
    $alici = trim($_POST['alici']);
    $telefon = trim($_POST['telefon']);
    $adres = trim($_POST['adres']);
    $kid = (int)$_POST['kullanici_id'];

    if(empty($takip) || empty($gonderici) || empty($alici) || empty($adres)){

        $mesaj = "Lütfen tüm alanları doldurunuz.";

    }else if(strlen($takip)<5){

        $mesaj = "Takip numarası en az 5 karakter olmalıdır.";

    }else{

        $stmt = mysqli_prepare($conn,
        "SELECT id FROM kargolar WHERE takip_no=?");
        mysqli_stmt_bind_param($stmt,"s",$takip);
        mysqli_stmt_execute($stmt);
        $sorgu = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($sorgu)>0){

            $mesaj = "Bu takip numarası zaten mevcut.";

        }else{

            $durum = "Hazirlaniyor";

            $stmt = mysqli_prepare($conn,
            "INSERT INTO kargolar(takip_no,gonderici,alici,telefon,adres,durum,kullanici_id)
            VALUES(?,?,?,?,?,?,?)");

            mysqli_stmt_bind_param($stmt,"ssssssi",
            $takip,$gonderici,$alici,$telefon,$adres,$durum,$kid);

            if(mysqli_stmt_execute($stmt)){

                if($kid>0){
                    $msg = "Yeni kargonuz oluşturuldu. Takip No: ".$takip;
                    $b = mysqli_prepare($conn,
                    "INSERT INTO bildirimler(kullanici_id,mesaj) VALUES(?,?)");
                    mysqli_stmt_bind_param($b,"is",$kid,$msg);
                    mysqli_stmt_execute($b);
                }

                $basarili = "Kargo başarıyla eklendi.";

            }else{

                $mesaj = "Bir hata oluştu, tekrar deneyin.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kargo Ekle</title>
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

<h1>Yeni Kargo Ekle</h1>

<?php if($basarili!=""){ ?>
<p class="basarili"><?php echo $basarili; ?></p>
<?php } ?>

<?php if($mesaj!=""){ ?>
<p class="hata"><?php echo $mesaj; ?></p>
<?php } ?>

<form method="POST">

<p>
<label>Takip Numarası:</label><br>
<input type="text" name="takip_no" placeholder="Örnek: KR55555">
</p>

<p>
<label>Gönderici Adı:</label><br>
<input type="text" name="gonderici" placeholder="Gönderici">
</p>

<p>
<label>Alıcı Adı:</label><br>
<input type="text" name="alici" placeholder="Alıcı">
</p>

<p>
<label>Telefon:</label><br>
<input type="text" name="telefon" placeholder="05XXXXXXXXX">
</p>

<p>
<label>Adres:</label><br>
<textarea name="adres" rows="3" placeholder="Teslimat adresi"></textarea>
</p>

<p>
<label>Atanacak Kullanıcı (opsiyonel):</label><br>
<select name="kullanici_id">
<option value="0">-- Seçilmedi --</option>
<?php while($u = mysqli_fetch_assoc($kullanicilar)){ ?>
<option value="<?php echo $u['id']; ?>">
<?php echo $u['ad_soyad']; ?> (<?php echo $u['kullanici_adi']; ?>)
</option>
<?php } ?>
</select>
</p>

<button type="submit" name="ekle">Kargoyu Kaydet</button>
<a class="buton" href="liste.php" style="background:gray;">İptal</a>

</form>

</div>

</body>
</html>
