<?php
include("baglanti.php");

if(!isset($_SESSION['kullanici_id']) || $_SESSION['rol']!='admin'){
    header("Location: giris.php");
    exit;
}

$arama = "";
$durum = "";
$siralama = "olusturma_desc";

if(isset($_GET['arama'])) $arama = trim($_GET['arama']);
if(isset($_GET['durum'])) $durum = trim($_GET['durum']);
if(isset($_GET['siralama'])) $siralama = $_GET['siralama'];

$arama_temiz = mysqli_real_escape_string($conn,$arama);
$durum_temiz = mysqli_real_escape_string($conn,$durum);

$sql = "SELECT * FROM kargolar WHERE 1=1";

if($arama!=""){
    $sql .= " AND (takip_no LIKE '%$arama_temiz%' OR gonderici LIKE '%$arama_temiz%' OR alici LIKE '%$arama_temiz%' OR telefon LIKE '%$arama_temiz%' OR adres LIKE '%$arama_temiz%')";
}

if($durum!=""){
    $sql .= " AND durum='$durum_temiz'";
}

if($siralama=="takip_asc"){
    $sql .= " ORDER BY takip_no ASC";
}else if($siralama=="alici_asc"){
    $sql .= " ORDER BY alici ASC";
}else if($siralama=="durum_asc"){
    $sql .= " ORDER BY durum ASC";
}else if($siralama=="teslim_desc"){
    $sql .= " ORDER BY teslim_tarihi DESC";
}else{
    $sql .= " ORDER BY olusturma_tarihi DESC";
}

$kargolar = mysqli_query($conn,$sql);

$durumListesi = array(
    "Hazirlaniyor","Kargoya Verildi","Yolda","Dagitimda",
    "Teslim Edildi","Teslim Edilemedi","Subede Bekliyor",
    "Yeniden Dagitima Cikti","Iade Surecinde","Iade Edildi"
);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kargo Listesi</title>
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

<h1>Kargo Listesi</h1>

<div class="filtre">

<form method="GET">

<input type="text" name="arama" placeholder="Arama (takip no, alıcı, telefon, adres...)"
value="<?php echo $arama; ?>" style="width:300px;">

<select name="durum">
<option value="">-- Tüm Durumlar --</option>
<?php foreach($durumListesi as $d){ ?>
<option value="<?php echo $d; ?>" <?php if($durum==$d) echo "selected"; ?>>
<?php echo $d; ?>
</option>
<?php } ?>
</select>

<select name="siralama">
<option value="olusturma_desc" <?php if($siralama=="olusturma_desc") echo "selected"; ?>>Oluşturma Tarihi (Yeniden Eskiye)</option>
<option value="takip_asc" <?php if($siralama=="takip_asc") echo "selected"; ?>>Takip No (A-Z)</option>
<option value="alici_asc" <?php if($siralama=="alici_asc") echo "selected"; ?>>Alıcı Adı (A-Z)</option>
<option value="durum_asc" <?php if($siralama=="durum_asc") echo "selected"; ?>>Duruma Göre</option>
<option value="teslim_desc" <?php if($siralama=="teslim_desc") echo "selected"; ?>>Teslim Tarihi (Yeniden Eskiye)</option>
</select>

<button type="submit">Uygula</button>
<a class="buton" href="liste.php" style="background:gray;">Temizle</a>

</form>

</div>

<p>Toplam <b><?php echo mysqli_num_rows($kargolar); ?></b> kayıt bulundu.</p>

<table>
<tr>
<th>Takip No</th>
<th>Gönderici</th>
<th>Alıcı</th>
<th>Telefon</th>
<th>Adres</th>
<th>Durum</th>
<th>Oluşturma</th>
<th>İşlemler</th>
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
<td><?php echo $k['alici']; ?></td>
<td><?php echo $k['telefon']; ?></td>
<td><?php echo $k['adres']; ?></td>
<td>
<span class="durum" style="background:<?php echo $renk; ?>;">
<?php echo $k['durum']; ?>
</span>
</td>
<td><?php echo $k['olusturma_tarihi']; ?></td>
<td>
<a class="buton" href="kargo_detay.php?id=<?php echo $k['id']; ?>">Detay</a>
<a class="buton" href="kargo_duzenle.php?id=<?php echo $k['id']; ?>">Güncelle</a>
<a class="buton kirmizi" href="kargo_sil.php?id=<?php echo $k['id']; ?>"
onclick="return confirm('Bu kargo silinecek, emin misiniz?');">Sil</a>
</td>
</tr>
<?php } ?>

</table>

<?php if(mysqli_num_rows($kargolar)==0){ ?>
<p class="hata">Filtreye uygun kayıt bulunamadı.</p>
<?php } ?>

</div>

</body>
</html>
