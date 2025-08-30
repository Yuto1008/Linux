<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザーデータ一覧</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>登録ユーザー一覧</h1>

    <?php
    // データベース接続情報
    $host = 'db'; // docker-compose.ymlで定義したMySQLサービスのホスト名
    $db   = 'my_database'; // docker-compose.ymlで設定したデータベース名
    $user = 'my_user';     // docker-compose.ymlで設定したユーザー名
    $pass = 'my_password'; // docker-compose.ymlで設定したパスワード
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        echo "<p>データベースに接続しました！</p>";

        // usersテーブルからデータを取得
        $stmt = $pdo->query('SELECT id, name, email, age, created_at FROM users');
        $users = $stmt->fetchAll();

        if (count($users) > 0) {
            echo "<table>";
            echo "<thead><tr><th>ID</th><th>名前</th><th>メールアドレス</th><th>年齢</th><th>登録日時</th></tr></thead>";
            echo "<tbody>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                echo "<td>" . htmlspecialchars($user['name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['age']) . "</td>";
                echo "<td>" . htmlspecialchars($user['created_at']) . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p>ユーザーデータが見つかりませんでした。</p>";
        }

    } catch (\PDOException $e) {
        echo "<p>データベース接続エラー: " . htmlspecialchars($e->getMessage()) . "</p>";
        // エラー詳細をログに出力する際は注意（本番環境ではユーザーには見せない）
        // error_log("Database Error: " . $e->getMessage());
    }
    ?>
</body>
</html>