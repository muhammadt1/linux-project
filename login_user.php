<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=mydb", "root", "Staae567?");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM User WHERE Username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && $password === $user['Password']) {
    // Check if email is verified
    if (!$user['email_verified']) {
        echo "<h2>Email Not Verified</h2>";
        echo "<p>Please check your email and click the confirmation link to verify your account before logging in.</p>";
        echo "<p><a href='index.php'>Back to login</a></p>";
        exit;
    }
    
    $_SESSION['username'] = $user['Username'];
    $_SESSION['is_admin'] = ($user['Username'] === 'admin'); // Set admin flag
    
    header("Location: movies.php"); 
    exit;
} else {
    echo "Invalid username or password. <a href='index.php'>Try again</a>";
}
?>