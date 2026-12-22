CREATE TABLE kullanicilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  eposta VARCHAR(150) NOT NULL UNIQUE,
  sifre_hash VARCHAR(255) NOT NULL
);
CREATE TABLE arabalar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  marka VARCHAR(80) NOT NULL,
  model VARCHAR(80) NOT NULL,
  yil INT NOT NULL,
  yakit ENUM('Benzin','Dizel','Hibrit','Elektrik') NOT NULL,
  fiyat INT NOT NULL,
  resim VARCHAR(255) DEFAULT ''
);
INSERT INTO arabalar (marka, model, yil, yakit, fiyat) VALUES
('Renault','Clio',2022,'Benzin',890000),
('Fiat','Egea',2023,'Dizel',960000),
('Toyota','Corolla',2024,'Hibrit',1450000),
('Togg','T10X',2024,'Elektrik',1680000),
('Volkswagen','Golf',2021,'Benzin',1240000),
('Hyundai','i20',2023,'Benzin',930000),
('Ford','Focus',2022,'Dizel',1190000);
