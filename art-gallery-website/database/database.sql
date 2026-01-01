-- Create database
CREATE DATABASE IF NOT EXISTS art_gallery_db;
USE art_gallery_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Paintings table
CREATE TABLE paintings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    artist VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    image_path VARCHAR(255),
    stock INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    painting_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (painting_id) REFERENCES paintings(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    painting_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (painting_id) REFERENCES paintings(id)
);

-- Reviews table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    painting_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (painting_id) REFERENCES paintings(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample paintings
INSERT INTO paintings (title, artist, description, price, category, image_path, stock) VALUES
('Starry Night', 'Vincent van Gogh', 'A masterpiece of post-impressionist art depicting a night sky over a small town.', 2500.00, 'Impressionism', 'starry_night.jpg', 5),
('Mona Lisa', 'Leonardo da Vinci', 'The world''s most famous painting, known for her enigmatic smile.', 5000.00, 'Renaissance', 'mona_lisa.jpg', 2),
('The Persistence of Memory', 'Salvador Dali', 'Surrealist painting featuring melting clocks in a dreamlike landscape.', 3200.00, 'Surrealism', 'persistence_memory.jpg', 3),
('Girl with a Pearl Earring', 'Johannes Vermeer', 'Exquisite portrait of a young woman wearing a pearl earring.', 2800.00, 'Baroque', 'girl_pearl.jpg', 4),
('The Scream', 'Edvard Munch', 'Expressionist artwork depicting anxiety and human suffering.', 3500.00, 'Expressionism', 'scream.jpg', 2);

-- Create admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@artgallery.com', '$2y$10$YourHashedPasswordHere', 'Gallery Admin', 'admin');
-- Note: Use password_hash('admin123', PASSWORD_DEFAULT) to generate hash