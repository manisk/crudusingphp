<?php include('header.php') ?>
<?php include('dbcon.php') ?>

<?php
$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];
    $sql = "UPDATE students SET first_name='$fname',last_name='$lname',age='$age' WHERE id='$id' ";

    if ($conn->query($sql) == TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

?>

<div class="update-box mb-3 row">
    <form method="POST">
        <div class="form-group">
            <label for="fname" class="form-label">First Name</label>
            <input type="text" name="fname" placeholder="Enter your first name" class="form-control " value="<?= $row['first_name'] ?>" />
            <label for="lname" class="form-label">Last Name</label>
            <input type="text" name="lname" class="form-control" placeholder="Enter your Last Name" value="<?= $row['last_name'] ?>" />
            <label for="age" class="form-label">Age</label>
            <input type="number" name="age" class="form-control" placeholder="Enter your Age" value="<?= $row['age'] ?>" />
        </div>
        <div class="row m-3">
            <button type="submit" class="btn btn-primary" name="update">Submit</button>
        </div>
    </form>
</div>


<?php include('footer.php') ?>