<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';

$sql = "SELECT * FROM client_info";
$result = mysqli_query($conn, $sql);

echo "<h1 class='mb-4'>All Records</h1>";

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo $row["client_id"] . " ";
            echo $row["email"] . " ";
            echo $row["address"] . " ";
            echo $row["city"] . " ";
            echo $row["province"] . " ";
            echo $row["postalcode"] . "<br>";
        }
    } else {
        echo "No records found<br>";
    }
}
?>

<div class="mt-4">
    <button class="btn w-100"
            style="background-color:#d4edda; color:#155724; border:1px solid #c3e6cb;">
        Primary Key
    </button>
</div>

<h3 class="mt-4">Delete a Record</h3>

<form method="post" action="delete.php" class="row g-3">

    <div class="col-md-4">
        <input type="number" name="client_id" class="form-control"
               placeholder="Enter ID to delete">
    </div>

    <div class="col-md-4">
        <button type="submit" class="btn w-100"
                style="background-color:#dc3545; border-color:#dc3545; color:white;">
            Delete
        </button>
    </div>

</form>

<div class="mt-3">
    <a href="index.php" class="btn btn-secondary w-100">Back to Form</a>
</div>

<?php require_once './includes/footer.php'; ?>
