<?php
include("connection.php");


if (isset($_GET['cattle_id'])) {
    $cattle_id = $_GET['cattle_id'];

    
    $stmt = $conn->prepare("DELETE FROM details WHERE `Cattle Id` = ?");
    $stmt->bind_param("s", $cattle_id);

    if ($stmt->execute()) {
        echo "<p>Record with Cattle ID '$cattle_id' deleted successfully.</p>";
    } else {
        echo "<p>Error deleting record: " . $stmt->error . "</p>";
    }

    // Close the statement
    $stmt->close();
}


$stmt = $conn->prepare("SELECT `Cattle Id`, `Breed`, `Gender`, `Date Of Birth`, `Health Status`, `Vaccination Records` FROM details");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/dark.css">
    <title>Delete Record</title>
</head>
<body>
<h1>Delete Cattle Record</h1>
<table border="1">
    <thead>
        <tr>
            <th>Cattle ID</th>
            <th>Breed</th>
            <th>Gender</th>
            <th>Date of Birth</th>
            <th>Health Status</th>
            <th>Vaccination Records</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row["Cattle Id"]) . "</td>
                        <td>" . htmlspecialchars($row["Breed"]) . "</td>
                        <td>" . htmlspecialchars($row["Gender"]) . "</td>
                        <td>" . htmlspecialchars($row["Date Of Birth"]) . "</td>
                        <td>" . htmlspecialchars($row["Health Status"]) . "</td>
                        <td>" . htmlspecialchars($row["Vaccination Records"]) . "</td>
                        <td><a href='delete.php?cattle_id=" . htmlspecialchars($row["Cattle Id"]) . "' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a></td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No records found</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
// Close the database connection
$stmt->close();
$conn->close();
?>
</body>
</html>