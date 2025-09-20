<?php
include("connection.php");

// Fetch all Cattle IDs for the dropdown
$cattle_ids = [];
$stmt = $conn->prepare("SELECT `Cattle Id` FROM details");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $cattle_ids[] = $row['Cattle Id'];
}


$row = [
    'Cattle Id' => '',
    'Breed' => '',
    'Gender' => '',
    'Date Of Birth' => '',
    'Health Status' => '',
    'Vaccination Records' => ''
];


if (isset($_POST['fetch_cattle_id'])) {
    $cattle_id = $_POST['fetch_cattle_id'];

    // Fetch the record to edit
    $stmt = $conn->prepare("SELECT `Cattle Id`, `Breed`, `Gender`, `Date Of Birth`, `Health Status`, `Vaccination Records` FROM details WHERE `Cattle Id` = ?");
    $stmt->bind_param("s", $cattle_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row); // Return the data as JSON
    } else {
        echo json_encode(['error' => 'Record not found.']);
    }
    exit;
}

// Update the record after editing
if (isset($_POST['update'])) {
    $cattle_id = $_POST['cattle-id'];
    $breed = $_POST['breed'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $health_status = $_POST['health-status'];
    $vaccination = $_POST['vaccination'];

    $stmt = $conn->prepare("UPDATE details SET `Breed` = ?, `Gender` = ?, `Date Of Birth` = ?, `Health Status` = ?, `Vaccination Records` = ? WHERE `Cattle Id` = ?");
    $stmt->bind_param("ssssss", $breed, $gender, $dob, $health_status, $vaccination, $cattle_id);

    if ($stmt->execute()) {
        echo "Record updated successfully.";
        header("Location: information.php"); // Redirect back to the main page
        exit;
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/dark.css">
    <title>Edit Record</title>
    <script>
        
        function fetchCattleDetails() {
            const cattleId = document.getElementById('cattle-id').value;

            if (cattleId) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'edit.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onload = function () {
                    if (this.status === 200) {
                        const response = JSON.parse(this.responseText);
                        if (response.error) {
                            alert(response.error);
                        } else {
                            
                            document.getElementById('breed').value = response['Breed'];
                            document.getElementById('gender').value = response['Gender'];
                            document.getElementById('dob').value = response['Date Of Birth'];
                            document.getElementById('health-status').value = response['Health Status'];
                            document.getElementById('vaccination').value = response['Vaccination Records'];
                        }
                    }
                };
                xhr.send('fetch_cattle_id=' + cattleId);
            }
        }
    </script>
</head>
<body>
<h1>Edit Cattle Record</h1>
<form method="POST">
    <label for="cattle-id">Cattle ID</label>
    <select id="cattle-id" name="cattle-id" onchange="fetchCattleDetails()" required>
        <option value="">Select Cattle ID</option>
        <?php foreach ($cattle_ids as $id): ?>
            <option value="<?php echo htmlspecialchars($id); ?>"><?php echo htmlspecialchars($id); ?></option>
        <?php endforeach; ?>
    </select><br><br>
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
    <button type="submit" name="update">Update</button>
</form>
</body>
</html>