<?php
session_start();

// Database connection
$host = 'localhost';
$db = 'eClass_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("DB Connection Error: " . $e->getMessage());
}

echo "<h2>Admin Debug Info</h2>";
echo "<pre>";

// Check session
echo "=== SESSION DATA ===\n";
if(isset($_SESSION['admin_ID'])) {
    echo "Admin ID: " . $_SESSION['admin_ID'] . "\n";
    echo "School ID: " . (isset($_SESSION['school_ID']) ? $_SESSION['school_ID'] : 'NOT SET') . "\n";
    echo "Email: " . (isset($_SESSION['email']) ? $_SESSION['email'] : 'NOT SET') . "\n";
} else {
    echo "NOT LOGGED IN\n";
}

// Check database
echo "\n=== DATABASE CHECK ===\n";

// Get admin's school_ID
$stmt = $pdo->prepare("SELECT admin_ID, email, school_ID FROM admin_tbl WHERE email = 'admin@school.com'");
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if($admin) {
    echo "Admin found in DB:\n";
    echo "  admin_ID: " . $admin['admin_ID'] . "\n";
    echo "  email: " . $admin['email'] . "\n";
    echo "  school_ID: " . $admin['school_ID'] . "\n";
} else {
    echo "Admin NOT found in DB\n";
}

// Check sy_tbl
echo "\n=== SY_TBL DATA ===\n";
$stmt = $pdo->query("SELECT sy_ID, school_ID, s_ID, SY, status FROM sy_tbl");
$sy_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($sy_data) {
    echo "Found " . count($sy_data) . " records:\n";
    foreach($sy_data as $row) {
        echo "  sy_ID: {$row['sy_ID']}, school_ID: {$row['school_ID']}, s_ID: {$row['s_ID']}, SY: {$row['SY']}, status: {$row['status']}\n";
    }
} else {
    echo "NO sy_tbl records found\n";
}

// Check if school_ID matches
if($admin && $sy_data) {
    echo "\n=== MATCH CHECK ===\n";
    $admin_school_id = $admin['school_ID'];
    $matching_sy = array_filter($sy_data, function($sy) use ($admin_school_id) {
        return $sy['school_ID'] == $admin_school_id;
    });
    
    if($matching_sy) {
        echo "✓ MATCH FOUND! Admin's school_ID ({$admin_school_id}) matches sy_tbl\n";
    } else {
        echo "✗ NO MATCH! Admin's school_ID ({$admin_school_id}) does NOT match sy_tbl school_IDs\n";
    }
}

echo "</pre>";
?>
