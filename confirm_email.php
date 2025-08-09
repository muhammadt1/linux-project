<?php
$pdo = new PDO("mysql:host=localhost;dbname=mydb", "root", "Staae567?");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    $stmt = $pdo->prepare("SELECT * FROM User WHERE confirmation_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $stmt = $pdo->prepare("UPDATE User SET email_verified = TRUE, confirmation_token = NULL  WHERE confirmation_token = ?");
        $stmt->execute([$token]);
        
        echo "<h2>Email Confirmed!</h2>";
        echo "<p>Your email has been successfully confirmed. You can now <a href='index.php'>login to your account</a>.</p>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>