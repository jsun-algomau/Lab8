<?php
$title = "Delete Record";
require_once './includes/header.php';
require_once './db/conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $client_id = $_POST['client_id'];

   $sql = "DELETE FROM client_info WHERE client_id = '$client_id'";


    if (mysqli_query($conn, $sql)) {
        echo "<p>Record deleted successfully!</p>";
    } else {
        echo "<p>Error deleting record: " . mysqli_error($conn) . "</p>";
    }
}
?>

<br>
<a href="viewrecords.php">Back to View Records</a>

<?php require_once './includes/footer.php'; ?>
