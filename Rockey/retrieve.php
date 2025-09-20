<?php
include("connection.php"); 

// Fetch all records from the `details` table
$sql = "SELECT `Cattle Id`, `Breed`, `Gender`, `Date Of Birth`, `Health Status`, `Vaccination Records` FROM details ORDER BY `Cattle Id` ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/dark.css">
    <title>Retrieve Records</title>
</head>
<body>
    <h1>All Cattle Records</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Cattle ID</th>
                <th>Breed</th>
                <th>Gender</th>
                <th>Date of Birth</th>
                <th>Health Status</th>
                <th>Vaccination Records</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // Output data for each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['Cattle Id']) . "</td>
                            <td>" . htmlspecialchars($row['Breed']) . "</td>
                            <td>" . htmlspecialchars($row['Gender']) . "</td>
                            <td>" . htmlspecialchars($row['Date Of Birth']) . "</td>
                            <td>" . htmlspecialchars($row['Health Status']) . "</td>
                            <td>" . htmlspecialchars($row['Vaccination Records']) . "</td>
                            </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>