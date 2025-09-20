<?php
include("connection.php");

// Handle form submission
if (isset($_POST["submit"])) {
    $cattle_id = $_POST["cattle-id"];
    $breed = $_POST["breed"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $health_status = $_POST["health-status"];
    $vaccination = $_POST["vaccination"];

    $sql = "INSERT INTO details(`Cattle Id`, `Breed`, `Gender`, `Date Of Birth`, `Health Status`, `Vaccination Records`) 
            VALUES ('$cattle_id', '$breed', '$gender', '$dob', '$health_status', '$vaccination')";

    if (mysqli_query($conn, $sql)) {
        echo "<p>New record created successfully</p>";
    } else {
        echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }
}


/*
$stmt = $conn->prepare("SELECT `Cattle Id`, `Breed`, `Gender`, `Date Of Birth`, `Health Status`, `Vaccination Records` FROM details");
$stmt->execute();
$result = $stmt->get_result();

echo "<table border='1'>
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
        <tbody>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["Cattle Id"]) . "</td>
                <td>" . htmlspecialchars($row["Breed"]) . "</td>
                <td>" . htmlspecialchars($row["Gender"]) . "</td>
                <td>" . htmlspecialchars($row["Date Of Birth"]) . "</td>
                <td>" . htmlspecialchars($row["Health Status"]) . "</td>
                <td>" . htmlspecialchars($row["Vaccination Records"]) . "</td>
                <td><a href='edit.php?cattle_id=" . htmlspecialchars($row["Cattle Id"]) . "'>Edit</a></td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No records found</td></tr>";
}

echo "</tbody></table>";

$stmt->close();
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/dark.css">
    <title>Cattle Information Form</title>
</head>
<body>
<h1>Cattle Information Form</h1>
<h2> 
    <button type="button" onclick="window.location.href='retrieve.php'">Retrieve Record</button>
    <button type="button" onclick="window.location.href='edit.php'">Edit Record</button>
    <button type="button" onclick="window.location.href='delete.php'">Delete Record</button> 
</h2>

<form method="POST">
    <label for="cattle-id">Cattle ID</label>
    <input type="text" id="cattle-id" name="cattle-id" required><br><br>
    <label for="breed">Breed</label>
    <input type="text" id="breed" name="breed" required><br><br>
    <label for="gender">Gender</label>
    <select id="gender" name="gender" required>
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select><br><br>
    <label for="dob">Date of Birth</label>
    <input type="date" id="dob" name="dob" required><br><br>
    <label for="health-status">Health Status</label>
    <textarea id="health-status" name="health-status" rows="4" required></textarea><br><br>
    <label for="vaccination">Vaccination Records</label>
    <textarea id="vaccination" name="vaccination" rows="4"></textarea><br><br>
    <button type="submit" name="submit">Submit</button>
</form>
</body>
</html>