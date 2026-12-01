USE customer_loyalty_rewards;

CREATE TABLE IF NOT EXISTS site_settings (
 setting_key VARCHAR(100) PRIMARY KEY,
 setting_value TEXT NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS site_pages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 page_key VARCHAR(60) NOT NULL UNIQUE,
 title VARCHAR(180) NOT NULL,
 content MEDIUMTEXT NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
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
