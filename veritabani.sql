CREATE DATABASE IF NOT EXISTS kargo_takip CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE kargo_takip;

CREATE TABLE kullanicilar(

id INT AUTO_INCREMENT PRIMARY KEY,

ad_soyad VARCHAR(100) NOT NULL,

kullanici_adi VARCHAR(50) NOT NULL UNIQUE,

sifre VARCHAR(100) NOT NULL,

rol VARCHAR(20) NOT NULL DEFAULT 'kullanici',

olusturma_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE kargolar(

id INT AUTO_INCREMENT PRIMARY KEY,

takip_no VARCHAR(50) NOT NULL UNIQUE,

gonderici VARCHAR(100) NOT NULL,

alici VARCHAR(100) NOT NULL,

telefon VARCHAR(20),

adres VARCHAR(255) NOT NULL,

durum VARCHAR(50) NOT NULL DEFAULT 'Hazirlaniyor',

teslim_nedeni VARCHAR(255) DEFAULT NULL,

olusturma_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP,

teslim_tarihi DATETIME DEFAULT NULL,

kullanici_id INT DEFAULT NULL

);

CREATE TABLE bildirimler(

id INT AUTO_INCREMENT PRIMARY KEY,

kullanici_id INT NOT NULL,

mesaj VARCHAR(255) NOT NULL,

okundu TINYINT(1) DEFAULT 0,

tarih DATETIME DEFAULT CURRENT_TIMESTAMP

);

INSERT INTO kullanicilar(ad_soyad,kullanici_adi,sifre,rol) VALUES
('Semina Misra Eren','admin','admin123','admin'),
('Ahmet Yilmaz','ahmet','12345','kullanici'),
('Ayse Demir','ayse','12345','kullanici');

INSERT INTO kargolar(takip_no,gonderici,alici,telefon,adres,durum,kullanici_id) VALUES
('KR12345','Mehmet Kara','Ahmet Yilmaz','05551112233','Istanbul Kadikoy Moda Mah.','Yolda',2),
('KR67890','Zeynep Ak','Ayse Demir','05552223344','Ankara Cankaya Kizilay','Teslim Edildi',3),
('KR11111','Ali Veli','Ahmet Yilmaz','05551112233','Izmir Konak Alsancak','Dagitimda',2),
('KR22222','Selin Yurt','Ayse Demir','05552223344','Bursa Nilufer Beskardesler','Hazirlaniyor',3),
('KR33333','Mert Demir','Ahmet Yilmaz','05551112233','Antalya Muratpasa Lara','Teslim Edilemedi',2),
('KR44444','Ece Sari','Ayse Demir','05552223344','Eskisehir Tepebasi','Kargoya Verildi',3);

INSERT INTO bildirimler(kullanici_id,mesaj) VALUES
(2,'Kargonuz KR12345 yolda.'),
(2,'Kargonuz KR11111 dagitima cikarildi.'),
(3,'Kargonuz KR67890 teslim edildi.');
