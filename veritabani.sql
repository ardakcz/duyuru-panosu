CREATE TABLE duyurular (
  id INT AUTO_INCREMENT PRIMARY KEY,
  baslik VARCHAR(160) NOT NULL,
  kategori ENUM('Genel','Sinav','Etkinlik','Acil') DEFAULT 'Genel',
  icerik TEXT NOT NULL,
  tarih TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO duyurular (baslik, kategori, icerik) VALUES
('Dönem Projesi Teslim Tarihi','Sinav','Projelerin GitHub depoları 29 Aralık saat 16:15e kadar teslim edilmelidir.'),
('Cumalıkızık Fotoğraf Gezisi','Etkinlik','Hafta sonu fotoğraf kulübü gezisi saat 09:00da başlayacaktır.'),
('Sistem Bakım Bildirimi','Genel','Pazar gecesi 02:00-03:00 arası sunucu bakımı yapılacaktır.');
