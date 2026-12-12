CREATE DATABASE IF NOT EXISTS db_ecommerce_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ecommerce_sekolah;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(160) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('admin','user') NOT NULL DEFAULT 'user',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL UNIQUE,description TEXT,icon VARCHAR(20) DEFAULT '✦') ENGINE=InnoDB;
CREATE TABLE products(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NOT NULL,name VARCHAR(180) NOT NULL,description TEXT,price DECIMAL(12,2) NOT NULL DEFAULT 0,stock INT NOT NULL DEFAULT 0,image VARCHAR(500),is_active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(category_id) REFERENCES categories(id) ON UPDATE CASCADE) ENGINE=InnoDB;
CREATE TABLE carts(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL UNIQUE,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE cart_items(id INT AUTO_INCREMENT PRIMARY KEY,cart_id INT NOT NULL,product_id INT NOT NULL,quantity INT NOT NULL DEFAULT 1,UNIQUE KEY uq_cart_product(cart_id,product_id),FOREIGN KEY(cart_id) REFERENCES carts(id) ON DELETE CASCADE,FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,total DECIMAL(12,2) NOT NULL,status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') DEFAULT 'Menunggu',address TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id)) ENGINE=InnoDB;
CREATE TABLE order_items(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,product_id INT NOT NULL,quantity INT NOT NULL,price DECIMAL(12,2) NOT NULL,FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,FOREIGN KEY(product_id) REFERENCES products(id)) ENGINE=InnoDB;
INSERT INTO categories(name,description,icon) VALUES
('TKR - Hiasan dari Besi','Kerajinan dan dekorasi berbahan besi.','⚙️'),
('DKV - Printing DTF Kaos','Kaos custom dengan teknik printing DTF.','🎨'),
('TITL - Mesin Pencacah Rumput','Mesin pencacah untuk kebutuhan pertanian dan peternakan.','🔧');
INSERT INTO products(category_id,name,description,price,stock,image) VALUES
(1,'Hiasan Dinding Besi','Hiasan dinding dekoratif berbahan besi, dibuat dengan pengerjaan siswa.',85000,10,'assets/img/placeholder.svg'),
(2,'Kaos Custom DTF','Kaos custom dengan desain pilihan. Hubungi admin untuk konfirmasi desain dan ukuran.',95000,20,'assets/img/placeholder.svg'),
(3,'Mesin Pencacah Rumput','Mesin pencacah rumput karya siswa TITL. Spesifikasi dan ketersediaan dapat dikonfirmasi kepada admin.',2500000,2,'assets/img/placeholder.svg');
-- Buat hash admin dengan PHP: echo password_hash('Admin123!', PASSWORD_DEFAULT);
-- Ganti HASH_ADMIN di bawah dengan hasil hash tersebut.
INSERT INTO users(name,email,password,role) VALUES('Administrator','admin@karyaku.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','admin');
