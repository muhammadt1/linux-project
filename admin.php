<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=mydb", "root", "Staae567?");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    $stmt = $pdo->prepare("DELETE FROM User WHERE id = ?");
    $stmt->execute([$user_id]);
    echo "<p>User deleted successfully!</p>";
}

if (isset($_POST['update_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = $_POST['new_password'];
    $stmt = $pdo->prepare("UPDATE User SET Password = ? WHERE id = ?");
    $stmt->execute([$new_password, $user_id]);
    echo "<p>Password updated successfully!</p>";
}

$stmt = $pdo->query("SELECT id, Username, Email, email_verified FROM User");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Administrator Dashboard</h1>

<a href="movies.php"><button>Back to Movies</button></a>
<a href="logout.php"><button>Logout</button></a>

<h3>All Users</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?php echo $user['id']; ?></td>
        <td><?php echo htmlspecialchars($user['Username']); ?></td>
        <td><?php echo htmlspecialchars($user['Email']); ?></td>
        <td>
            <form action="admin.php" method="POST" style="display: inline;">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <input type="password" name="new_password" placeholder="New password" required>
                <input type="submit" name="update_password" value="Update Password">
            </form>
            
            <form action="admin.php" method="POST" style="display: inline;">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <input type="submit" name="delete_user" value="Delete">
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>