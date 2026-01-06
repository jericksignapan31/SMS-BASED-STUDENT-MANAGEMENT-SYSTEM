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

echo "\nSample Parent Accounts:\n";
$res = $conn->query("SELECT parent_gardian_contact_email, parent_gardian_contact_no FROM parents_tbl LIMIT 5");
if ($res && $res->num_rows > 0) {
    while($row = $res->fetch_assoc()) {
        echo "Email: " . $row['parent_gardian_contact_email'] . " | Password: " . $row['parent_gardian_contact_no'] . "\n";
    }
} else {
    echo "No parent accounts found yet.\n";
}

$conn->close();
?>
