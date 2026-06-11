-- Создание базы данных
CREATE DATABASE IF NOT EXISTS cs2arena;
USE cs2arena;

-- ==================== ТАБЛИЦЫ ====================

-- Пользователи
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    avatar VARCHAR(255),
    role ENUM('user', 'admin', 'moderator') DEFAULT 'user',
    balance DECIMAL(10, 2) DEFAULT 0.00,
    remember_token VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
);

-- Категории товаров
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    sort_order INT DEFAULT 0
);

-- Товары
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    category_id INT,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    quality VARCHAR(50),
    image_url VARCHAR(255),
    in_stock BOOLEAN DEFAULT TRUE,
    is_hit BOOLEAN DEFAULT FALSE,
    rating DECIMAL(3, 2) DEFAULT 0,
    reviews_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Корзина
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Заказы
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Товары в заказе
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Команды
CREATE TABLE IF NOT EXISTS teams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    tag VARCHAR(10),
    country VARCHAR(50),
    logo_url VARCHAR(255),
    ranking INT DEFAULT 0,
    points INT DEFAULT 0,
    titles INT DEFAULT 0,
    win_rate DECIMAL(5, 2) DEFAULT 0
);

-- Игроки
CREATE TABLE IF NOT EXISTS players (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nickname VARCHAR(50) NOT NULL,
    full_name VARCHAR(100),
    team_id INT,
    country VARCHAR(50),
    role ENUM('AWPer', 'Rifler', 'IGL', 'Support') DEFAULT 'Rifler',
    rating DECIMAL(4, 2) DEFAULT 0,
    kd_ratio DECIMAL(4, 2) DEFAULT 0,
    hs_percentage DECIMAL(5, 2) DEFAULT 0,
    adr DECIMAL(5, 2) DEFAULT 0,
    maps_played INT DEFAULT 0,
    avatar_url VARCHAR(255),
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL
);

-- Турниры
CREATE TABLE IF NOT EXISTS tournaments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    prize_pool DECIMAL(12, 2),
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    location VARCHAR(100),
    image_url VARCHAR(255),
    status ENUM('upcoming', 'live', 'completed') DEFAULT 'upcoming'
);

-- Матчи
CREATE TABLE IF NOT EXISTS matches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tournament_id INT,
    team1_id INT,
    team2_id INT,
    team1_score INT DEFAULT 0,
    team2_score INT DEFAULT 0,
    stage VARCHAR(50),
    map_name VARCHAR(50),
    status ENUM('upcoming', 'live', 'completed') DEFAULT 'upcoming',
    scheduled_time DATETIME NOT NULL,
    winner_id INT,
    FOREIGN KEY (tournament_id) REFERENCES tournaments(id),
    FOREIGN KEY (team1_id) REFERENCES teams(id),
    FOREIGN KEY (team2_id) REFERENCES teams(id),
    FOREIGN KEY (winner_id) REFERENCES teams(id)
);

-- Новости
CREATE TABLE IF NOT EXISTS news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    category VARCHAR(50),
    image_url VARCHAR(255),
    author_id INT,
    views INT DEFAULT 0,
    is_published BOOLEAN DEFAULT TRUE,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id)
);

-- ==================== НАЧАЛЬНЫЕ ДАННЫЕ ====================

-- Категории
INSERT INTO categories (name, slug, sort_order) VALUES
('Оружие', 'weapons', 1),
('Ножи', 'knives', 2),
('Перчатки', 'gloves', 3),
('Аксессуары', 'accessories', 4);

-- Админ (пароль: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name, role) VALUES
('admin', 'admin@cs2arena.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'CS2Arena', 'admin');

-- Команды
INSERT INTO teams (name, tag, country, ranking, points, titles, win_rate) VALUES
('Natus Vincere', 'Na\'Vi', 'Ukraine', 1, 3450, 3, 78.5),
('FaZe Clan', 'FaZe', 'Europe', 2, 3280, 2, 75.2),
('Team Vitality', 'VIT', 'France', 3, 3150, 1, 72.8),
('G2 Esports', 'G2', 'Europe', 4, 2980, 1, 70.5),
('Team Liquid', 'TL', 'USA', 5, 2850, 1, 68.3),
('Cloud9', 'C9', 'Russia', 6, 2720, 0, 65.7);

-- Игроки
INSERT INTO players (nickname, full_name, team_id, country, role, rating, kd_ratio, hs_percentage, adr, maps_played) VALUES
('s1mple', 'Oleksandr Kostyliev', 1, 'Ukraine', 'AWPer', 1.42, 1.35, 42.5, 87.6, 245),
('ZywOo', 'Mathieu Herbaut', 3, 'France', 'AWPer', 1.38, 1.32, 38.7, 85.2, 231),
('NiKo', 'Nikola Kovač', 4, 'Bosnia', 'Rifler', 1.25, 1.18, 45.2, 82.4, 218),
('sh1ro', 'Dmitriy Sokolov', 6, 'Russia', 'AWPer', 1.22, 1.25, 36.8, 79.8, 204),
('ropz', 'Robin Kool', 2, 'Estonia', 'Rifler', 1.19, 1.15, 41.3, 78.6, 195),
('m0NESY', 'Ilya Osipov', 4, 'Russia', 'AWPer', 1.17, 1.12, 39.5, 76.9, 187);

-- Турниры
INSERT INTO tournaments (name, slug, prize_pool, start_date, end_date, location, status) VALUES
('IEM Katowice 2025', 'iem-katowice-2025', 1000000, '2025-02-15', '2025-02-25', 'Katowice, Poland', 'upcoming'),
('ESL Pro League Season 19', 'esl-pro-league-19', 850000, '2025-03-01', '2025-03-20', 'Malta', 'upcoming');

-- Товары
INSERT INTO products (name, slug, category_id, price, quality, image_url, in_stock, is_hit, rating, reviews_count) VALUES
('AK-47 | Redline', 'ak-47-redline', 1, 245.99, 'Field-Tested', 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91', TRUE, TRUE, 4.8, 128),
('M4A4 | Howl', 'm4a4-howl', 1, 1250.00, 'Minimal Wear', 'https://images.unsplash.com/photo-1588347818122-c6c8e7a4fba0', TRUE, FALSE, 4.9, 89),
('Karambit | Fade', 'karambit-fade', 2, 2800.00, 'Factory New', 'https://images.unsplash.com/photo-1544531586-fde5298cdd40', TRUE, TRUE, 5.0, 67),
('AWP | Dragon Lore', 'awp-dragon-lore', 1, 4500.00, 'Factory New', 'https://images.unsplash.com/photo-1558618047-3c8c76ca7d13', TRUE, TRUE, 4.9, 42);

-- Новости
INSERT INTO news (title, slug, content, excerpt, category, author_id, is_published) VALUES
('Natus Vincere выигрывают IEM Katowice', 'navi-win-iem', 'Полный текст новости...', 'В захватывающем финале Na`Vi смогли вернуться с 0-2', 'Турниры', 1, TRUE),
('Valve анонсировали обновление оружия', 'valve-update', 'Полный текст новости...', 'Разработчики представили список изменений', 'Обновления', 1, TRUE);