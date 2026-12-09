CREATE TABLE products (
    id int PRIMARY KEY AUTO_INCREMENT,
    price float NOT NULL,
    ...
    ...
);

INSERT INTO products (..., ...) VALUES ('...', '...');

SELECT ..., ... FROM products WHERE ...;

UPDATE products SET price=... WHERE price=...;