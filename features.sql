USE woodpecker;
-- Run ONCE. Adds sale prices and password reset support.
ALTER TABLE products ADD COLUMN old_price DECIMAL(10,2) NULL;
ALTER TABLE users ADD COLUMN reset_token CHAR(64) NULL, ADD COLUMN reset_expires DATETIME NULL;
-- put some products on sale (about 20% and 29% off)
UPDATE products SET old_price=ROUND(price*1.25/10)*10 WHERE MOD(id,3)=0;
UPDATE products SET old_price=ROUND(price*1.4/10)*10 WHERE MOD(id,5)=0 AND old_price IS NULL;
