<?php
$host = 'database';
$db   = 'app_data';
$user = 'root';
$pass = 'strong_root_password';

try {
    
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

   
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->execute([$_POST['n'], $_POST['e']]);
    }

   
    $users = $conn->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2 style='color:green'>✅ Връзката е супер!</h2>";

} catch(PDOException $e) {
    echo "<h2 style='color:red'>❌ Грешка: " . $e->getMessage() . "</h2>";
}
?>

<form method="POST">
    <input name="n" placeholder="Name" required>
    <input name="e" placeholder="Email" required>
    <button type="submit">Запази</button>
</form>

<hr>
<ul>
    <?php foreach($users as $u): ?>
        <li><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)</li>
    <?php endforeach; ?>
</ul>