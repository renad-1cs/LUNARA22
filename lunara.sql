CREATE DATABASE IF NOT EXISTS lunara_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lunara_store;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(30) NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    material VARCHAR(100) NOT NULL,
    color VARCHAR(60) NOT NULL,
    size VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO products (id, name, description, category, price, image, material, color, size) VALUES
    ('1', 'Golden Heart Bracelet', 'A delicate gold-tone bracelet with a tiny heart charm. A sweet everyday piece.', 'Bracelets', '65.00', 'images/products/01-golden-heart-bracelet.svg', 'Stainless steel', 'Gold', 'Adjustable'),
    ('2', 'Pearl Charm Bracelet', 'A simple bracelet with a soft pearl-inspired charm for a classic touch.', 'Bracelets', '79.00', 'images/products/02-pearl-charm-bracelet.svg', 'Stainless steel and faux pearl', 'Gold / Ivory', 'Adjustable'),
    ('3', 'Rose Link Bracelet', 'Lightweight linked bracelet with a warm rose-gold finish.', 'Bracelets', '59.00', 'images/products/03-rose-link-bracelet.svg', 'Alloy', 'Rose Gold', '18 cm'),
    ('4', 'Twisted Cuff Bracelet', 'A clean twisted cuff design that pairs well with everyday outfits.', 'Bracelets', '89.00', 'images/products/04-twisted-cuff-bracelet.svg', 'Stainless steel', 'Gold', 'One Size'),
    ('5', 'Crystal Glow Ring', 'A gold-tone ring with a sparkling crystal-inspired detail.', 'Rings', '55.00', 'images/products/05-crystal-glow-ring.svg', 'Stainless steel and crystal', 'Gold', 'Size 7'),
    ('6', 'Minimal Gold Band', 'A smooth, simple band for an understated look.', 'Rings', '39.00', 'images/products/06-minimal-gold-band.svg', 'Stainless steel', 'Gold', 'Size 6'),
    ('7', 'Rose Stone Ring', 'A dainty ring with a small rose-colored stone in a polished setting.', 'Rings', '69.00', 'images/products/07-rose-stone-ring.svg', 'Alloy and glass stone', 'Rose Gold', 'Size 7'),
    ('8', 'Duo Stack Rings', 'A pair of elegant rings designed to be worn together or separately.', 'Rings', '75.00', 'images/products/08-duo-stack-rings.svg', 'Stainless steel', 'Gold', 'Adjustable'),
    ('9', 'Pearl Drop Earrings', 'Light and elegant drop earrings finished with pearl-inspired details.', 'Earrings', '59.00', 'images/products/09-pearl-drop-earrings.svg', 'Alloy and faux pearl', 'Gold / Ivory', 'One Size'),
    ('10', 'Golden Hoop Earrings', 'Classic gold-tone hoop earrings for simple daily styling.', 'Earrings', '49.00', 'images/products/10-golden-hoop-earrings.svg', 'Stainless steel', 'Gold', 'One Size'),
    ('11', 'Star Stud Earrings', 'Small star-shaped studs with a subtle shine.', 'Earrings', '35.00', 'images/products/11-star-stud-earrings.svg', 'Stainless steel', 'Gold', 'One Size'),
    ('12', 'Rose Petal Earrings', 'Soft rose-gold earrings with a pretty petal-inspired shape.', 'Earrings', '65.00', 'images/products/12-rose-petal-earrings.svg', 'Alloy', 'Rose Gold', 'One Size'),
    ('13', 'Heart Pendant Necklace', 'A delicate pendant necklace featuring a small heart charm.', 'Necklaces', '85.00', 'images/products/13-heart-pendant-necklace.svg', 'Stainless steel', 'Gold', '45 cm'),
    ('14', 'Moonlight Necklace', 'A graceful crescent-inspired necklace with a fine chain.', 'Necklaces', '95.00', 'images/products/14-moonlight-necklace.svg', 'Stainless steel', 'Gold', '45 cm'),
    ('15', 'Layered Chain Necklace', 'Two lightweight layers that add depth to a simple outfit.', 'Necklaces', '99.00', 'images/products/15-layered-chain-necklace.svg', 'Stainless steel', 'Gold', '40–45 cm'),
    ('16', 'Pearl Charm Necklace', 'A classic necklace with an ivory pearl-inspired charm.', 'Necklaces', '89.00', 'images/products/16-pearl-charm-necklace.svg', 'Alloy and faux pearl', 'Gold / Ivory', '42 cm'),
    ('17', 'Velvet Jewelry Box', 'A compact jewelry box to keep your favorite pieces organized.', 'Accessories', '69.00', 'images/products/17-velvet-jewelry-box.svg', 'Velvet and cardboard', 'Blush Beige', 'Small'),
    ('18', 'Gold Hair Clip', 'An elegant hair clip with a smooth gold-tone finish.', 'Accessories', '29.00', 'images/products/18-gold-hair-clip.svg', 'Alloy', 'Gold', 'One Size'),
    ('19', 'Satin Scrunchie Set', 'Soft satin scrunchies in neutral colors for daily styling.', 'Accessories', '35.00', 'images/products/19-satin-scrunchie-set.svg', 'Satin', 'Beige / Brown', 'Set of 3'),
    ('20', 'Travel Jewelry Case', 'A travel-friendly case designed for small jewelry essentials.', 'Accessories', '99.00', 'images/products/20-travel-jewelry-case.svg', 'PU leather', 'Cream', 'Medium');
