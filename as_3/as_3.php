<?php
$host = "localhost";
$dbname = "as_3";
$user = "root";
$pass = "";

$name = "";
$results = [];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die("Database connection failed");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"] ?? "";

    $stmt = $pdo->prepare("SELECT username, email FROM users WHERE username = ?");
    $stmt->execute([$name]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Demo</title>
</head>
<body>

<h2>بحث عن مستخدم</h2>

<form method="POST">
    <input type="text" name="name" placeholder="ادخل اسم المستخدم" required>
    <button type="submit">Search</button>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <h3>نتيجة البحث:</h3>

    <?php if (count($results) > 0): ?>
        <ul>
            <?php foreach ($results as $row): ?>
                <li>
                    Username: <?= htmlspecialchars($row["username"]) ?> |
                    Email: <?= htmlspecialchars($row["email"]) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>لا يوجد نتائج</p>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>
