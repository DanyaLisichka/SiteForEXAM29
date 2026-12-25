SET NAMES utf8mb4;
CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    brand VARCHAR(60) NOT NULL,
    INDEX (brand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE warranties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL UNIQUE,
    purchased_on DATE NOT NULL,
    duration_months SMALLINT UNSIGNED NOT NULL CHECK (duration_months BETWEEN 1 AND 120),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO products (id, name, brand) VALUES
(1,'Смартфон Galaxy S24','Samsung'),
(2,'Наушники WH-1000XM5','Sony'),
(3,'Ноутбук MacBook Air M3','Apple'),
(4,'Монитор Odyssey G5','Samsung'),
(5,'Камера Alpha 7 IV','Sony'),
(6,'Планшет iPad Air','Apple');

INSERT INTO warranties (product_id, purchased_on, duration_months) VALUES
(1,'2026-01-31',24),(2,'2025-03-20',12),(3,'2026-10-12',12),
(4,'2025-06-15',36),(5,'2024-02-29',24),(6,'2026-11-02',12);
