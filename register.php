<?php
$conn = new mysqli("localhost", "root", "", "nandudb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    echo "<h3>Received data from HTML form</h3>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password (hashed): " . htmlspecialchars($password) . "<br>";

    // Check email
    $check = $conn->prepare("SELECT id FROM user WHERE email = ?");
    if (!$check) {
        die("Prepare failed (CHECK): " . $conn->error);
    }

    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<p>Email already exists!</p>";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO user (username, email, password) VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            die("Prepare failed (INSERT): " . $conn->error);
        }

        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            echo "<p>✅ Registration successful!</p>";
        } else {
            echo "<p>❌ Execute error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }

    $check->close();
    $conn->close();
}
?>
