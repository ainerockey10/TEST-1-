<?php
include("connection.php");

// Handle login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $telephone = $_POST['telephone'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ? AND telephone = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $telephone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Update last_login timestamp
            $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $user['id']);
            $update_stmt->execute();

            if ($user['role'] === 'visitor') {
                echo "<p style='color: green;'>Welcome, " . htmlspecialchars($user['first_name']) . "! As a visitor, you can only view information.</p>";
                header("Location: retrieve.php");
                exit;
            } else {
                echo "<p style='color: green;'>Welcome, " . htmlspecialchars($user['first_name']) . "! You have successfully logged in.</p>";
                header("Location: information.php");
                exit;
            }
        } else {
            echo "<p style='color: red;'>Invalid password. Please try again.</p>";
        }
    } else {
        echo "<p style='color: red;'>No user found with the provided credentials.</p>";
    }

    $stmt->close();
}

// Fetch all registered users
$sql = "SELECT first_name, last_name, sex, role, username, telephone, last_login FROM users ORDER BY id ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Registered Users</h2>";
    echo "<table border='1'>
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Sex</th>
                    <th>Role</th>
                    <th>Username</th>
                    <th>Telephone</th>
                    <th>Last Login</th>
                </tr>
            </thead>
            <tbody>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['first_name']) . "</td>
                <td>" . htmlspecialchars($row['last_name']) . "</td>
                <td>" . htmlspecialchars($row['sex']) . "</td>
                <td>" . htmlspecialchars($row['role']) . "</td>
                <td>" . htmlspecialchars($row['username']) . "</td>
                <td>" . htmlspecialchars($row['telephone']) . "</td>
                <td>" . ($row['last_login'] ? htmlspecialchars($row['last_login']) : 'Never Logged In') . "</td>
                </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>No users have registered or logged in yet.</p>";
}

// Close the database connection
$conn->close();
?>