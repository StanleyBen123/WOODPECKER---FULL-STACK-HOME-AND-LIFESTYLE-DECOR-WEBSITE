CREATE DATABASE IF NOT EXISTS woodpecker CHARACTER SET utf8mb4;
USE woodpecker;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) NOT NULL,email VARCHAR(120) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,phone VARCHAR(20) DEFAULT '',address TEXT,role ENUM('user','admin') DEFAULT 'user',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(60) NOT NULL,slug VARCHAR(80) NOT NULL UNIQUE);
CREATE TABLE products(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NULL,name VARCHAR(140) NOT NULL,description TEXT,price DECIMAL(10,2) NOT NULL,stock INT NOT NULL DEFAULT 0,image VARCHAR(160) DEFAULT '',emoji VARCHAR(8) DEFAULT '🪑',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(category_id),INDEX(price),INDEX(created_at),FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL);
CREATE TABLE cart(user_id INT,product_id INT,qty INT NOT NULL DEFAULT 1,PRIMARY KEY(user_id,product_id),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE);
CREATE TABLE wishlist(user_id INT,product_id INT,PRIMARY KEY(user_id,product_id),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE);
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,total DECIMAL(10,2) NOT NULL,status ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',name VARCHAR(80),phone VARCHAR(20),address TEXT,payment VARCHAR(30) DEFAULT 'COD',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(user_id),INDEX(created_at),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE order_items(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,product_id INT NULL,name VARCHAR(140),price DECIMAL(10,2),qty INT,INDEX(order_id),FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE);
CREATE TABLE reviews(id INT AUTO_INCREMENT PRIMARY KEY,product_id INT NOT NULL,user_id INT NOT NULL,rating TINYINT NOT NULL,comment TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE(product_id,user_id),FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);

-- Admin login: admin@woodpecker.com / admin123
INSERT INTO users(name,email,password,role) VALUES('Admin','admin@woodpecker.com','$2y$10$ENrFzZUpxKKytKCmDPD9se5URwoDUhkuzCwt9R0DOAWvR9.iIoqsW','admin');
INSERT INTO categories(name,slug) VALUES('Furniture','furniture'),('Lighting','lighting'),('Decor','decor'),('Kitchen & Dining','kitchen-dining');
INSERT INTO products(category_id,name,description,price,stock,emoji) VALUES
(1,'Oak Lounge Chair','Solid oak frame with a soft linen cushion. Comfortable for reading corners and living rooms.',8999,12,'🪑'),
(1,'Walnut Coffee Table','Minimal walnut-finish coffee table with hidden storage shelf.',6499,8,'🛋️'),
(1,'Teak Bookshelf','Five-tier teak bookshelf, sturdy and easy to assemble.',12499,5,'📚'),
(1,'Queen Size Wooden Bed','Rubberwood queen bed with a tall headboard.',24999,3,'🛏️'),
(2,'Brass Table Lamp','Warm brass base with a fabric shade.',2199,25,'💡'),
(2,'Rattan Pendant Light','Handwoven rattan pendant for dining areas.',3299,15,'🏮'),
(2,'Floor Arc Lamp','Modern arc lamp with adjustable height.',4599,9,'🕯️'),
(3,'Ceramic Vase Set','Set of 3 matte ceramic vases.',1299,40,'🏺'),
(3,'Jute Area Rug','Natural jute rug, 5x7 ft.',3799,14,'🧶'),
(3,'Wall Mirror Round','Round mirror with wooden frame, 60 cm.',2799,18,'🪞'),
(4,'Acacia Serving Board','Hand-finished acacia wood serving board.',899,60,'🍽️'),
(4,'Stoneware Dinner Set','16-piece stoneware dinner set, microwave safe.',3499,20,'🍲');
