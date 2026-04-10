<?php
header('Content-Type: application/json');
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "emergency_hotline";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

$conn->set_charset("utf8mb4");

// Get action from request
$action = isset($_POST['action']) ? $_POST['action'] : '';

switch($action) {
    case 'check_session':
        checkSession();
        break;
    case 'login':
        handleLogin();
        break;
    case 'signup':
        handleSignup();
        break;
    case 'send_emergency':
        sendEmergency();
        break;
    case 'get_emergencies':
        getEmergencies();
        break;
    case 'resolve_emergency':
        resolveEmergency();
        break;
    case 'clear_all':
        clearAllEmergencies();
        break;
    case 'logout':
        handleLogout();
        break;
    case 'get_stats':
        getStats();
        break;
    default:
        echo json_encode(["error" => "Invalid action"]);
}

// Check if user is logged in via session
function checkSession() {
    if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_username'])) {
        echo json_encode([
            "logged_in" => true,
            "username" => htmlspecialchars($_SESSION['admin_username']),
            "full_name" => $_SESSION['full_name'] ?? '',
            "emergency_type" => $_SESSION['emergency_type'] ?? null
        ]);
    } else {
        echo json_encode(["logged_in" => false]);
    }
}

// Handle login
function handleLogin() {
    global $conn;
    
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Username and password required"]);
        return;
    }
    
    $stmt = $conn->prepare("SELECT id, username, password, emergency_type, full_name, email, phone, is_active FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Check if account is active
        if ($row['is_active'] == 0) {
            echo json_encode(["success" => false, "message" => "Account is deactivated. Contact administrator."]);
            return;
        }
        
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['emergency_type'] = $row['emergency_type'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['phone'] = $row['phone'];
            
            echo json_encode([
                "success" => true, 
                "message" => "Login successful",
                "emergency_type" => $row['emergency_type'],
                "full_name" => $row['full_name']
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Invalid password"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Username not found. Please sign up first."]);
    }
    
    $stmt->close();
}

// Handle signup - FREE for anyone
function handleSignup() {
    global $conn;
    
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $emergency_type = isset($_POST['emergency_type']) ? $_POST['emergency_type'] : '';
    
    // Validation
    if (empty($username) || empty($password) || empty($full_name) || empty($emergency_type)) {
        echo json_encode(["success" => false, "message" => "Please fill in all required fields"]);
        return;
    }
    
    if (strlen($password) < 4) {
        echo json_encode(["success" => false, "message" => "Password must be at least 4 characters"]);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($email)) {
        echo json_encode(["success" => false, "message" => "Invalid email format"]);
        return;
    }
    
    // Check if username already exists
    $check_stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Username already taken. Please choose another."]);
        $check_stmt->close();
        return;
    }
    $check_stmt->close();
    
    // Check if email already exists (if provided)
    if (!empty($email)) {
        $email_stmt = $conn->prepare("SELECT id FROM admins WHERE email = ?");
        $email_stmt->bind_param("s", $email);
        $email_stmt->execute();
        if ($email_stmt->get_result()->num_rows > 0) {
            echo json_encode(["success" => false, "message" => "Email already registered"]);
            $email_stmt->close();
            return;
        }
        $email_stmt->close();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Insert new admin
    $stmt = $conn->prepare("INSERT INTO admins (username, password, emergency_type, full_name, email, phone, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("ssssss", $username, $hashed_password, $emergency_type, $full_name, $email, $phone);
    
    if ($stmt->execute()) {
        echo json_encode([
            "success" => true, 
            "message" => "Account created successfully! You can now login.",
            "username" => $username
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Error creating account: " . $stmt->error]);
    }
    
    $stmt->close();
}

// Send emergency report
function sendEmergency() {
    global $conn;
    
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $emergency_types = isset($_POST['emergency_types']) ? $_POST['emergency_types'] : '';
    $latitude = isset($_POST['latitude']) && !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $longitude = isset($_POST['longitude']) && !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;
    
    if (empty($name) || empty($message)) {
        echo json_encode(["success" => false, "message" => "Name and message are required"]);
        return;
    }
    
    if (empty($emergency_types)) {
        echo json_encode(["success" => false, "message" => "Please select at least one emergency type"]);
        return;
    }
    
    if ($latitude === null || $longitude === null) {
        echo json_encode(["success" => false, "message" => "Please select a location on the map"]);
        return;
    }
    
    $reported_at = date('Y-m-d H:i:s');
    
    $stmt = $conn->prepare("INSERT INTO emergencies (name, location, message, emergency_types, latitude, longitude, reported_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdds", $name, $location, $message, $emergency_types, $latitude, $longitude, $reported_at);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Emergency sent successfully! Responders have been notified."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error sending emergency: " . $stmt->error]);
    }
    
    $stmt->close();
}

// Get emergencies filtered by admin's emergency type
function getEmergencies() {
    global $conn;
    
    // Check if user is logged in
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode([]);
        return;
    }
    
    $admin_type = $_SESSION['emergency_type'];
    
    // Get emergencies that match this admin's emergency type
    // For police: show emergencies that include 'police'
    // For hospital: show emergencies that include 'hospital'
    // For firestation: show emergencies that include 'firestation'
    $sql = "SELECT id, name, location, message, emergency_types, latitude, longitude, reported_at, resolved 
            FROM emergencies 
            WHERE resolved = 0 
            AND FIND_IN_SET(?, emergency_types) > 0
            ORDER BY reported_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $admin_type);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $emergencies = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $emergencies[] = [
                'id' => $row['id'],
                'name' => htmlspecialchars($row['name']),
                'location' => htmlspecialchars($row['location']),
                'message' => htmlspecialchars($row['message']),
                'emergency_types' => $row['emergency_types'],
                'latitude' => $row['latitude'],
                'longitude' => $row['longitude'],
                'reported_at' => $row['reported_at'],
                'resolved' => $row['resolved']
            ];
        }
    }
    
    echo json_encode($emergencies);
    $stmt->close();
}

// Resolve emergency
function resolveEmergency() {
    global $conn;
    
    // Check if user is logged in
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(["success" => false, "message" => "Not logged in"]);
        return;
    }
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $admin_id = $_SESSION['admin_id'];
    
    if ($id <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid emergency ID"]);
        return;
    }
    
    $resolved_at = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("UPDATE emergencies SET resolved = 1, resolved_at = ?, assigned_to = ? WHERE id = ?");
    $stmt->bind_param("sii", $resolved_at, $admin_id, $id);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Emergency marked as resolved"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error resolving emergency"]);
    }
    
    $stmt->close();
}

// Clear all emergencies (admin only)
function clearAllEmergencies() {
    global $conn;
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['admin_id']) || $_SESSION['admin_username'] !== 'admin') {
        echo json_encode(["success" => false, "message" => "Only system admin can clear all emergencies"]);
        return;
    }
    
    if ($conn->query("DELETE FROM emergencies WHERE resolved = 0")) {
        echo json_encode(["success" => true, "message" => "All active emergencies cleared"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error clearing emergencies"]);
    }
}

// Get statistics for dashboard
function getStats() {
    global $conn;
    
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode([]);
        return;
    }
    
    $admin_type = $_SESSION['emergency_type'];
    
    // Get count for this admin's emergencies
    $count_sql = "SELECT COUNT(*) as count FROM emergencies WHERE resolved = 0 AND FIND_IN_SET(?, emergency_types) > 0";
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param("s", $admin_type);
    $stmt->execute();
    $count_result = $stmt->get_result();
    $count = $count_result->fetch_assoc()['count'];
    
    echo json_encode([
        'total_emergencies' => $count,
        'emergency_type' => $admin_type
    ]);
    $stmt->close();
}

// Handle logout
function handleLogout() {
    session_destroy();
    echo json_encode(["success" => true, "message" => "Logged out successfully"]);
}

$conn->close();
?>