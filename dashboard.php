<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
<a href="create.php">Add Record</a> | <a href="logout.php">Logout</a>
<?php include 'read.php'; ?>
</body>
</html>
