


CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL,
  role ENUM('admin','kasir') NOT NULL
);

CREATE TABLE unit_ps (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_unit VARCHAR(50) NOT NULL,
  jenis_ps ENUM('PS3','PS4','PS5') NOT NULL,
  tarif_per_jam INT NOT NULL,
  status ENUM('tersedia','disewa') NOT NULL DEFAULT 'tersedia',
  gambar VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  alamat TEXT
);

CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT NOT NULL,
  id_unit INT NOT NULL,
  waktu_mulai DATETIME NOT NULL,
  waktu_selesai DATETIME NULL,
  durasi_jam INT NOT NULL DEFAULT 0,
  tarif_per_jam INT NOT NULL,
  total_biaya INT NOT NULL DEFAULT 0,
  status ENUM('berjalan','selesai') NOT NULL DEFAULT 'berjalan',
  tanggal_transaksi DATE NOT NULL,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id),
  FOREIGN KEY (id_unit) REFERENCES unit_ps(id)
);

INSERT INTO users (username,password,role) VALUES
('admin',MD5('admin123'),'admin'),
('kasir',MD5('kasir123'),'kasir');

INSERT INTO unit_ps (nama_unit,jenis_ps,tarif_per_jam) VALUES
('PS3 - 01','PS3',4000),('PS3 - 02','PS3',4000),
('PS4 - 01','PS4',5000),('PS4 - 02','PS4',5000),
('PS5 - 01','PS5',8000),('PS5 - 02','PS5',8000);

INSERT INTO pelanggan (nama,no_hp,alamat) VALUES
('Budi Santoso','081234567890','Purwokerto'),
('Siti Aminah','085712345678','Banyumas'),
('Rizky Pratama','082198765432','Sokaraja');
