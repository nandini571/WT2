
<?php
// ...existing code...
$servername = "localhost";
    $dbusername = "root";
    $dbpassword = ""; 
    $dbname = "nandudb";  

    $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        echo "<p>MySQL connection established. Host info: " . htmlspecialchars($conn->host_info) . "</p>";
    }
// ...existing code...
?>