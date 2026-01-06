<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'eClass_db');

echo "<h2>Session Data:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>SY Table Data:</h2>";
$sql = "SELECT * FROM sy_tbl";
$result = mysqli_query($conn, $sql);
echo "<pre>";
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
echo "</pre>";

echo "<h2>Test Query (get_SY):</h2>";
$school_ID = $_SESSION['school_ID'] ?? 'NULL';
echo "Searching for school_ID: $school_ID<br>";
$sql = "SELECT * FROM sy_tbl WHERE school_ID = '$school_ID' ORDER BY SY_ID DESC LIMIT 1";
echo "Query: $sql<br>";
$result = mysqli_query($conn, $sql);
echo "Rows found: " . mysqli_num_rows($result) . "<br>";
echo "<pre>";
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
echo "</pre>";

mysqli_close($conn);
?>
