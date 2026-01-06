<?php
$conn = new mysqli('localhost', 'root', '', 'eclass_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Tables list:\n";
$res = $conn->query("SHOW TABLES");
while($row = $res->fetch_row()) {
    echo "- " . $row[0] . "\n";
}

echo "\nparents_tbl columns:\n";
$res = $conn->query("DESCRIBE parents_tbl");
while($row = $res->fetch_assoc()) {
    echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
}

echo "\nstudents_tbl first row:\n";
$res = $conn->query("SELECT * FROM students_tbl LIMIT 1");
if ($res && $row = $res->fetch_assoc()) {
    print_r($row);
} else {
    echo "No records found.\n";
}

$conn->close();
?>
