-- Database update script for Skatemandu
-- Run this script to add missing columns to existing database

ALTER TABLE products ADD COLUMN regular_price_npr INT UNSIGNED DEFAULT NULL;
ALTER TABLE products ADD COLUMN discount_price_npr INT UNSIGNED DEFAULT NULL;
ALTER TABLE products ADD COLUMN main_image VARCHAR(255) DEFAULT NULL;
ALTER TABLE products ADD COLUMN brand VARCHAR(100) DEFAULT NULL;

-- Update existing products with sample data
UPDATE products SET 
    regular_price_npr = 6500,
    discount_price_npr = 5200,
    brand = 'Thamel Skate Co.'
WHERE id = 1;

UPDATE products SET 
    regular_price_npr = 9500,
    discount_price_npr = 7800,
    brand = 'Skatemandu'
WHERE id = 2;

UPDATE products SET 
    regular_price_npr = 7800,
    discount_price_npr = 6400,
    brand = 'Patan Boards'
WHERE id = 3;
