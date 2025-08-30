-- データベースの文字コードをutf8mb4_unicode_ciに設定
ALTER DATABASE my_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- テーブルが既に存在する場合は削除
DROP TABLE IF EXISTS users;

-- usersテーブルの作成
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; -- テーブルの文字コード指定

-- サンプルデータの挿入
INSERT INTO users (name, email, age) VALUES
('山田 太郎', 'yamada.taro@example.com', 30),
('鈴木 花子', 'suzuki.hanako@example.com', 25),
('田中 次郎', 'tanaka.jiro@example.com', 35),
('佐藤 美咲', 'sato.misaki@example.com', 28);