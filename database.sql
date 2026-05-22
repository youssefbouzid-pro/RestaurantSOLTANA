CREATE DATABASE IF NOT EXISTS sultana_restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sultana_restaurant;

CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
);
INSERT INTO roles (name) VALUES ('admin'), ('customer');

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role_id INT DEFAULT 2,
    avatar VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
);

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_ar VARCHAR(100) NOT NULL,
    name_fr VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    display_order INT DEFAULT 0
);

CREATE TABLE dishes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name_ar VARCHAR(100) NOT NULL,
    name_fr VARCHAR(100) NOT NULL,
    description_ar TEXT,
    description_fr TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    is_popular BOOLEAN DEFAULT FALSE,
    preparation_time INT DEFAULT 30,
    calories INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE daily_packs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_ar VARCHAR(100) NOT NULL,
    name_fr VARCHAR(100) NOT NULL,
    description_ar TEXT,
    description_fr TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    servings INT DEFAULT 1,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pack_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pack_id INT NOT NULL,
    dish_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (pack_id) REFERENCES daily_packs(id) ON DELETE CASCADE,
    FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','preparing','ready','delivered','cancelled') DEFAULT 'pending',
    payment_method ENUM('cash','card','online') DEFAULT 'cash',
    delivery_address TEXT,
    delivery_fee DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    delivered_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    dish_id INT,
    pack_id INT,
    item_type ENUM('dish','pack') NOT NULL,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    reservation_number VARCHAR(20) UNIQUE NOT NULL,
    guest_name VARCHAR(100) NOT NULL,
    guest_email VARCHAR(100) NOT NULL,
    guest_phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    number_of_guests INT NOT NULL,
    table_preference VARCHAR(50),
    special_requests TEXT,
    status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO categories (name_ar, name_fr, display_order) VALUES
('أطباق رئيسية','Plats Principaux',1),('مقبلات','Entrées',2),('حلويات','Desserts',3),('مشروبات','Boissons',4);

INSERT INTO dishes (category_id, name_ar, name_fr, description_ar, description_fr, price, is_popular) VALUES
(1,'عجة','Ojja','عجة تونسية باللحم المفروم','Ojja tunisienne',18.00,1),
(1,'مكرونة بالحم','Makrouna Bel7am','مكرونة تونسية باللحم','Pâtes à la viande',22.00,1),
(1,'دجاج محمر','Djeja Mhamra','دجاج محمر تونسي','Poulet rôti',28.00,1),
(1,'كسكسي','Couscous','كسكسي باللحم','Couscous viande',25.00,1),
(1,'شكشوكة','Chakchouka','شكشوكة تونسية','Chakchouka',15.00,1),
(2,'بريك','Brik','بريك بالبيض','Brik à l\'œuf',8.00,1),
(2,'سلطة مشوية','Slata Mechouia','سلطة مشوية','Salade grillée',10.00,0),
(2,'فريكاسي','Fricassé','فريكاسي تونسي','Fricassé',6.00,0),
(2,'مرقز','Merguez','مرقز تونسي','Merguez',12.00,1),
(3,'مقروض','Makroud','مقروض بالتمر','Makroud',5.00,1),
(3,'بقلاوة','Baklawa','بقلاوة تونسية','Baklawa',7.00,1),
(3,'بمبالوني','Bambalouni','بمبالوني بالسكر','Bambalouni',4.00,0),
(4,'شاي بالنعناع','Thé à la menthe','شاي بالنعناع','Thé menthe',3.00,1),
(4,'ليموناضة','Citronnade','ليموناضة طازجة','Citronnade',5.00,0),
(4,'عصير طبيعي','Jus frais','عصير فواكه','Jus frais',6.00,1);

INSERT INTO daily_packs (name_ar, name_fr, description_ar, description_fr, price, servings) VALUES
('قفة الصاجين','9offet E Sajin','قفة لشخصين','Pack 2 personnes',45.00,2),
('قفة الغربة','9offet L Ghorba','قفة للعائلة','Pack familial',85.00,4),
('وجبة المرحوم','Wajbet L Mar7oum','وجبة تقليدية','Repas complet',35.00,1),
('باك فطور تونسي','Pack Ftour Tounsi','فطور تونسي','Petit-déjeuner',25.00,1),
('باك عائلي','Pack Family','باك للعائلة','Grande famille',120.00,6),
('باك طالب','Pack Étudiant','باك اقتصادي','Économique',15.00,1);

INSERT INTO users (email, password, first_name, last_name, role_id) VALUES
('admin@sultana.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Sultana', 1);