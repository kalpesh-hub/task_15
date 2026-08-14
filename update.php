<?php
include 'config.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM records WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sql = "UPDATE records SET name='$name', email='$email' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<form method="POST">
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>
