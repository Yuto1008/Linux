
DROP TABLE IF EXISTS users;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO users (name, email, age) VALUES
('山田 太郎', 'yamada.taro@example.com', 30),
('鈴木 花子', 'suzuki.hanako@example.com', 25),
('田中 次郎', 'tanaka.jiro@example.com', 35),
('佐藤 美咲', 'sato.misaki@example.com', 28);