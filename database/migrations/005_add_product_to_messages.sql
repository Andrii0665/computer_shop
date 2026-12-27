ALTER TABLE messages
    ADD COLUMN product_id INT NULL AFTER id,
    ADD FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL;
