<?php include('header.php') ?>
<?php include('dbcon.php') ?>

<?php
$id = $_GET['id'];
$sql = "DELETE FROM students WHERE id='$id'";
if ($conn->query($sql) == TRUE) {
    header("location:index.php");
} else {
    echo "Error:" . $conn->error;
}


?>

<?php include('footer.php') ?>