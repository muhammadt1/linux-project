<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<h1>
  FileZilla Theatre
</h1>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

<a href="employees.php"><button>Employees at FileZilla Theatre</button></a>

<a href="logout.php"><button>Logout</button></a><br><br>

<?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
<a href="admin.php"><button>Admin Panel</button></a>
<?php endif; ?>

<p>
  <!-- width="300" height="500" split if need -->
  <img src = "assets/spiderman.jpg" width="300" height="500">
  <img src = "assets/gru.jpg" width="300" height="500" >
  <img src = "assets/Borat.jpg" width="300" height="500" >
  <img src = "assets/DDBORNAGAIn.jpg"  width="300" height="500">
  <img src = "assets/lego.jpg"  width="300" height="500">
  <img src = "assets/shrek1.jpg"  width="300" height="500">
  <img src = "assets/shrek2.jpg"  width="300" height="500">
  <img src = "assets/openheimer.jpg"  width="300" height="500">

</p>