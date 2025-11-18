<?php
require_once 'db_connect.php';

try {
    $sql = "SHOW CREATE TABLE users";
    $result = $conn->query($sql);
    
    if ($result) {
        $row = $result->fetch_assoc();
        echo "Current table structure:<br>";
        echo "<pre>" . $row['Create Table'] . "</pre>";
    } else {
        echo "Error: Table 'users' might not exist";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$conn->close();
?> 