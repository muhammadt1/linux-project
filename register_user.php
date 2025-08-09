<?php
$pdo = new PDO("mysql:host=localhost;dbname=mydb", "root", "Staae567?");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Generate confirmation token
$token = bin2hex(random_bytes(32));

$stmt = $pdo->prepare("INSERT INTO User (Username, Email, Password, email_verified, confirmation_token) VALUES (?, ?, ?, FALSE, ?)");
try {
    $stmt->execute([$username, $email, $password, $token]);

    // Send confirmation email
    $confirmation_link = "https://tariqm.ursse.org/confirm_email.php?token=" . $token;
    $subject = "Confirm your FileZilla Theatre account";

    // HTML message
    $message = "<html><body>";
    $message .= "<p>Hello $username,</p>";
    $message .= "<p>Please click the following link to confirm your email address:</p>";
    $message .= "<p><a href='$confirmation_link'>$confirmation_link</a></p>";
    $message .= "<p>Best regards,<br>FileZilla Theatre Team</p>";
    $message .= "</body></html>";

    $headers = "From: muhammadtariq@tariqm.ursse.org\r\n";
    $headers .= "Reply-To: muhammadtariq@tariqm.ursse.org\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    mail($email, $subject, $message, $headers);

    echo "<h2>Registration Successful!</h2>";
    echo "<p>A confirmation email has been sent to $email. Please check your email and click the confirmation link to activate your account.</p>";
    echo "<p><a href='index.php'>Return to login page</a></p>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>