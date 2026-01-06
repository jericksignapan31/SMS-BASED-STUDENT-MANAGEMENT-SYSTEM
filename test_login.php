<?php
// Simple database test
$conn = mysqli_connect('localhost', 'root', '', 'eClass_db');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Database Connection: SUCCESS</h2>";

// Check admin table
$sql = "SELECT * FROM admin_tbl";
$result = mysqli_query($conn, $sql);

echo "<h3>Admin Table Data:</h3>";
echo "<pre>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['admin_ID'] . "\n";
    echo "Email: " . $row['email'] . "\n";
    echo "Password Hash: " . $row['password'] . "\n";
    echo "Expected MD5('admin123'): " . md5('admin123') . "\n";
    echo "Match: " . ($row['password'] === md5('admin123') ? 'YES' : 'NO') . "\n\n";
}
echo "</pre>";

// Test password verification
$testPassword = 'admin123';
$sql = "SELECT * FROM admin_tbl WHERE email = 'admin@school.com'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if ($user) {
    echo "<h3>Password Test:</h3>";
    echo "Input password: " . $testPassword . "<br>";
    echo "MD5 hash: " . md5($testPassword) . "<br>";
    echo "DB hash: " . $user['password'] . "<br>";
    echo "Match: " . ($user['password'] === md5($testPassword) ? 'YES ✓' : 'NO ✗') . "<br>";
    echo "password_verify: " . (password_verify($testPassword, $user['password']) ? 'YES ✓' : 'NO ✗') . "<br>";
}

mysqli_close($conn);
?>
