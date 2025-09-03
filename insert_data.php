
<?php include('dbcon.php') ?>
<?php
if (isset($_POST['add_student'])) {
    // echo "jhjjjjh";
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];

    $errors = [];

    if (empty($fname)) {
        $errors[] = "First Name is required.";
    }
    if (empty($lname)) {
        $errors[] = "Last Name is required.";
    }
    if (empty($age) || !is_numeric($age) || $age <= 0) {
        $errors[] = "Valid Age is required.";
    }

    if (count($errors) > 0) {
        foreach ($errors as $e) {
            echo "<p style='color:red;'>$e</p>";
        }
    } else {
        // yahan apka database insert query chalega
        $sql = "insert into `students`(`first_name`,`last_name`,`age` )values('$fname','$lname','$age')";
        if ($conn->query($sql) === TRUE) {
            $successMsg = "New record created successfully!";
            header('location:index.php');
        } else {
            $successMsg = "Error: " . $conn->error;
        }
        echo "<p style='color:green;'>Student added successfully!</p>";
    }
}
