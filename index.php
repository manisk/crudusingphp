<?php include('header.php') ?>
<?php include("dbcon.php") ?>
<div class="top_box">
    <h2>ALL STUDENTS</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">ADD STUDENTS</button>
</div>
<table class="table  table-hover table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Lase Name</th>
            <th>Age</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "select * from students";
        $result = $conn->query($sql);
        if (!$result) {
            die("connection failed");
        } else {
            // print_r($result);
            if ($result->num_rows > 0) {
                //data row by row fetch
                while ($row = $result->fetch_assoc()) {
        ?>
                    <tr>
                        <td><?php echo $row['id'] ?></td>
                        <td><?php echo $row['first_name'] ?></td>
                        <td><?php echo $row['last_name'] ?></td>
                        <td><?php echo $row['age'] ?></td>
                        <td><a href="update.php?id=<?php echo $row['id'] ?>" class="btn btn-success">Update</a></td>
                        <td><a href="delete.php?id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a></td>
                    </tr>
        <?php
                }
            }
        }
        ?>



        <!-- <tr>
            <td>2</td>
            <td>Anish</td>
            <td>Kumar</td>
            <td>21</td>
        </tr> -->
    </tbody>
</table>
<?php
if (isset($_GET['message'])) {
    echo "<h6 class='validation_text'>" . $_GET['message'] . "</h6>";
}
?>
<form action="insert_data.php" method="post">
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">ADD STUDENTS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="fname">First Name</label>
                        <input type="text" name="fname" class="form-control " />
                        <label for="lname">Last Name</label>
                        <input type="text" name="lname" class="form-control" />
                        <label for="age">Age</label>
                        <input type="number" name="age" class="form-control" />
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success" name="add_student" value="ADD">
                </div>
            </div>
        </div>
    </div>
    </div>
</form>
<?php include('footer.php') ?>