USE woodpecker;
-- Run ONCE (after the earlier .sql files). Adds coupons, login protection, order discount info.
CREATE TABLE coupons(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(30) NOT NULL UNIQUE,percent TINYINT NOT NULL,min_amount DECIMAL(10,2) DEFAULT 0,active TINYINT DEFAULT 1,expires DATE NULL);
CREATE TABLE login_attempts(id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(120),ip VARCHAR(45),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(email,created_at));
ALTER TABLE orders ADD COLUMN discount DECIMAL(10,2) NOT NULL DEFAULT 0, ADD COLUMN coupon VARCHAR(30) NULL;
INSERT INTO coupons(code,percent,min_amount) VALUES('WELCOME10',10,0),('FESTIVE15',15,2000);
