CREATE DATABASE IF NOT EXISTS campus_corner_361 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE campus_corner_361;

CREATE TABLE IF NOT EXISTS market_members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(80) NOT NULL,
    email_address VARCHAR(100) NOT NULL UNIQUE,
    pass_word VARCHAR(255) NOT NULL,
    joined_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS shelf_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_title VARCHAR(100) NOT NULL,
    item_group VARCHAR(50) NOT NULL,
    item_price DECIMAL(8,2) NOT NULL,
    item_photo VARCHAR(150) NOT NULL,
    item_note TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS basket_lines (
    line_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    item_id INT NOT NULL,
    amount INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_basket_member FOREIGN KEY (member_id) REFERENCES market_members(member_id) ON DELETE CASCADE,
    CONSTRAINT fk_basket_item FOREIGN KEY (item_id) REFERENCES shelf_items(item_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS buy_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    order_total DECIMAL(8,2) NOT NULL,
    order_status VARCHAR(40) DEFAULT 'Placed',
    ordered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_member FOREIGN KEY (member_id) REFERENCES market_members(member_id) ON DELETE CASCADE
);

INSERT INTO shelf_items (item_title, item_group, item_price, item_photo, item_note)
SELECT 'Class Notebook Pack', 'Study Items', 18.50, 'images/notebook.jpg', 'Simple notebooks for daily lecture notes.'
WHERE NOT EXISTS (SELECT 1 FROM shelf_items WHERE item_title = 'Class Notebook Pack');

INSERT INTO shelf_items (item_title, item_group, item_price, item_photo, item_note)
SELECT 'Soft Headphones', 'Electronics', 75.00, 'images/headphones.jpg', 'Basic headphones useful for study videos and music.'
WHERE NOT EXISTS (SELECT 1 FROM shelf_items WHERE item_title = 'Soft Headphones');

INSERT INTO shelf_items (item_title, item_group, item_price, item_photo, item_note)
SELECT 'Daily Campus Backpack', 'Bags', 95.00, 'images/backpack.jpg', 'Light backpack with enough space for books and laptop.'
WHERE NOT EXISTS (SELECT 1 FROM shelf_items WHERE item_title = 'Daily Campus Backpack');

INSERT INTO shelf_items (item_title, item_group, item_price, item_photo, item_note)
SELECT 'Coffee Mug', 'Desk Items', 22.00, 'images/mug.jpg', 'A small mug for coffee during study time.'
WHERE NOT EXISTS (SELECT 1 FROM shelf_items WHERE item_title = 'Coffee Mug');

INSERT INTO shelf_items (item_title, item_group, item_price, item_photo, item_note)
SELECT 'Mini Keyboard', 'Electronics', 65.00, 'images/keyboard.jpg', 'Compact keyboard for desk or laptop use.'
WHERE NOT EXISTS (SELECT 1 FROM shelf_items WHERE item_title = 'Mini Keyboard');
