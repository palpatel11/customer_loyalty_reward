CREATE DATABASE IF NOT EXISTS customer_loyalty_rewards CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE customer_loyalty_rewards;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(25) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 points_per_box INT UNSIGNED NOT NULL DEFAULT 10,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE product_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_id BIGINT UNSIGNED NOT NULL,
 code_hash CHAR(64) NOT NULL UNIQUE,
 code_hint CHAR(4) NOT NULL,
 points INT UNSIGNED NOT NULL,
 status ENUM('unused','redeemed','revoked') NOT NULL DEFAULT 'unused',
 redeemed_by BIGINT UNSIGNED NULL,
 redeemed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_code_product FOREIGN KEY(product_id) REFERENCES products(id),
 CONSTRAINT fk_code_user FOREIGN KEY(redeemed_by) REFERENCES users(id),
 INDEX idx_code_status(status)
) ENGINE=InnoDB;

CREATE TABLE point_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 points INT NOT NULL,
 type ENUM('earn','redeem','adjustment') NOT NULL,
 description VARCHAR(255) NOT NULL,
 reference_id BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_tx_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_tx_user_date(user_id,created_at)
) ENGINE=InnoDB;

CREATE TABLE rewards (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT NULL,
 points_cost INT UNSIGNED NOT NULL,
 stock INT UNSIGNED NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 reward_id BIGINT UNSIGNED NOT NULL,
 points_spent INT UNSIGNED NOT NULL,
 status ENUM('approved','fulfilled','cancelled') NOT NULL DEFAULT 'approved',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_red_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_red_reward FOREIGN KEY(reward_id) REFERENCES rewards(id)
) ENGINE=InnoDB;

CREATE TABLE fraud_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 code_hint CHAR(4) NOT NULL,
 reason VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_fraud_user FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT INTO rewards(name,description,points_cost,stock) VALUES
('₹50 Factory Voucher','A sample voucher reward. Owner must honour it according to programme policy.',100,100),
('₹100 Factory Voucher','A higher-value sample voucher reward.',200,50),
('Gift Pack','A sample product gift pack. Contact the factory to claim.',350,25);


CREATE TABLE site_settings (
 setting_key VARCHAR(100) PRIMARY KEY,
 setting_value TEXT NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE site_pages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 page_key VARCHAR(60) NOT NULL UNIQUE,
 title VARCHAR(180) NOT NULL,
 content MEDIUMTEXT NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL,
 subject VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 status ENUM('new','in_progress','closed') NOT NULL DEFAULT 'new',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_message_status(status,created_at)
) ENGINE=InnoDB;

INSERT INTO site_settings(setting_key,setting_value) VALUES
('site_name','LoyaltyHub'),
('support_email','support@example.com'),
('support_phone','+91 00000 00000'),
('announcement','Welcome! Earn points on eligible products.'),
('footer_text','Customer Loyalty Rewards Programme')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

INSERT INTO site_pages(page_key,title,content) VALUES
('about','About our rewards programme','We help customers get more value from eligible purchases. Buy participating products, find the unique reward code inside the box, enter it in your account and collect points. Points can be exchanged for rewards listed in the rewards catalogue.\n\nThis is a demonstration factory programme. The factory owner should replace this text with its verified company story, product range, eligibility rules and customer support policy.'),
('faq','Frequently asked questions','Q: Where can I find my code?\nA: Look inside the eligible product box or under the scratch panel.\n\nQ: Can I use a code twice?\nA: No. Each code can be redeemed once only.\n\nQ: Why was my code rejected?\nA: It may be mistyped, invalid, revoked or already redeemed. Contact support and keep your product packaging.\n\nQ: When will I receive my reward?\nA: Your points appear after successful verification. Physical reward fulfilment is coordinated by the factory.\n\nQ: Can I transfer points?\nA: Points are linked to your account and are not transferable in this demo programme.')
ON DUPLICATE KEY UPDATE title=VALUES(title);
