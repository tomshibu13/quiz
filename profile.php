<?php
session_start();
// Database connection for quiz_platform
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'quiz_platform';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['admin_id'];
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $updateFields = [];
    $types = '';
    $params = [];

    // Add name and email to update
    if (!empty($name)) {
        $updateFields[] = "name = ?";
        $types .= "s";
        $params[] = $name;
    }

    if (!empty($email)) {
        $updateFields[] = "email = ?";
        $types .= "s";
        $params[] = $email;
    }

    // Handle password update if provided
    if (!empty($new_password) && !empty($confirm_password)) {
        if ($new_password === $confirm_password) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $updateFields[] = "password = ?";
            $types .= "s";
            $params[] = $hashedPassword;
        } else {
            $error = "Passwords do not match!";
        }
    }

    // Only proceed if there are fields to update and no errors
    if (!empty($updateFields) && empty($error)) {
        $sql = "UPDATE admins SET " . implode(", ", $updateFields) . " WHERE id = ?";
        $types .= "i";
        $params[] = $id;

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);
            if ($stmt->execute()) {
                $success = "Profile updated successfully!";
                // Refresh admin data
                $stmt = $conn->prepare('SELECT id, name, email, role FROM admins WHERE id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    $admin = $result->fetch_assoc();
                }
            } else {
                $error = "Failed to update profile: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Get admin id from session
$admin_id = $_SESSION['admin_id'] ?? null;
$admin = null;
if ($admin_id) {
    $stmt = $conn->prepare('SELECT id, name, email, role FROM admins WHERE id = ?');
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();
    }
    $stmt->close();
}
?>
<!-- profile.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Edit Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
 /* General Styles & Variables */
:root {
    --primary-color: #4a6cf7;
    --secondary-color: #667eea;
    --background-color: #f5f7ff;
    --card-background: #ffffff;
    --text-color: #495057;
    --border-color: #e9ecef;
    --shadow-light: rgba(0, 0, 0, 0.05);
    --shadow-medium: rgba(0, 0, 0, 0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: linear-gradient(135deg, var(--background-color), var(--card-background));
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Header Styles */
.header {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px var(--shadow-medium);
    flex-wrap: wrap;
    gap: 10px;
}

.header h1 {
    font-size: clamp(1.5rem, 4vw, 1.75rem);
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.logout-btn {
    background: var(--card-background);
    color: var(--primary-color);
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    font-size: clamp(0.875rem, 2.5vw, 1rem);
    transition: all 0.3s;
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(74, 108, 247, 0.3);
}

/* Dashboard Layout */
.dashboard {
    display: flex;
    flex: 1;
}

/* Sidebar Styles */
.sidebar {
    width: 250px;
    background: var(--card-background);
    border-right: 1px solid var(--border-color);
    padding: 30px 20px;
    box-shadow: 2px 0 10px var(--shadow-light);
}

.sidebar ul {
    list-style: none;
}

.sidebar li {
    margin-bottom: 15px;
}

.sidebar a {
    text-decoration: none;
    color: var(--text-color);
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border-radius: 10px;
    transition: all 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: var(--primary-color);
    color: white;
    box-shadow: 0 5px 15px rgba(74, 108, 247, 0.2);
}

/* Main Content Styles */
.main-content {
    flex: 1;
    padding: 40px;
    background: white;
}

h2 {
    margin-bottom: 30px;
    color: var(--primary-color);
    font-size: 32px;
    position: relative;
}

h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 50px;
    height: 3px;
    background: var(--primary-color);
}

/* Form, Button & Card Styles */
button,
.btn {
    background-color: var(--primary-color);
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.3s;
}

button:hover,
.btn:hover {
    background-color: #3955d1;
}

.copy-btn {
    background: #007bff;
    padding: 5px 10px;
}

.copy-btn:hover {
    background: #0056b3;
}

.activate-btn {
    background: #28a745;
}

.activate-btn:hover {
    background: #218838;
}

.deactivate-btn {
    background: #dc3545;
}

.deactivate-btn:hover {
    background: #c82333;
}

.profile-form {
    background: #f8f9ff;
    padding: 40px;
    border-radius: 10px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 5px 20px var(--shadow-light);
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.profile-photo {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.photo-container {
    width: 150px;
    height: 150px;
    position: relative;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--primary-color);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.photo-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s;
    cursor: pointer;
}

.photo-overlay i {
    color: white;
    font-size: 24px;
}

.photo-container:hover .photo-overlay {
    opacity: 1;
}

.upload-btn {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.3s;
}

.upload-btn:hover {
    background: #3451b2;
}

.form-group {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 15px 15px 15px 45px;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    background: #f8f9fa;
    font-size: 16px;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.1);
    outline: none;
}

.submit-btn {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
    margin-top: 20px;
    width: 100%;
}

.submit-btn:hover {
    background: #3451b2;
    transform: translateY(-2px);
}

.submit-btn i {
    margin-right: 8px;
}

/* Responsive Layouts */
@media (max-width: 768px) {
    .dashboard {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        padding: 20px;
        border-right: none;
        border-bottom: 1px solid var(--border-color);
    }

    .sidebar ul {
        display: flex;
        overflow-x: auto;
        gap: 10px;
        padding-bottom: 10px;
    }

    .sidebar li {
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .main-content {
        padding: 20px;
    }

    .header h1 {
        font-size: 24px;
    }

    .profile-form {
        padding: 20px;
    }
}
    </style>
</head>
<body>
    <!-- Rest of the HTML remains the same -->
    <header class="header">
        <h1><i class="fas fa-dashboard"></i> Admin Dashboard</h1>
        <button class="logout-btn" onclick="alert('Logged out')"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </header>
    
    <div class="dashboard">
        <nav class="sidebar">
            <ul>
                <li><a href="admin_dashboard.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li><a href="analytics.html"><i class="fas fa-chart-bar"></i> View Analytics</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user-edit"></i> Edit Profile</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <h2>Edit Profile</h2>
<style>
.profile-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.profile-photo {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.photo-container {
    position: relative;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #4a6cf7;
}

.default-avatar {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f2f5;
}

.default-avatar i {
    font-size: 80px;
    color: #4a6cf7;
}

.photo-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s;
    cursor: pointer;
}

.photo-overlay i {
    color: white;
    font-size: 24px;
}

.photo-container:hover .photo-overlay {
    opacity: 1;
}

.upload-btn {
    background: #4a6cf7;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.3s;
}

.upload-btn:hover {
    background: #3451b2;
}

.form-group {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #4a6cf7;
}

.form-group input,
.form-group select,
.form-group textarea {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    background: #f8f9fa;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #4a6cf7;
    box-shadow: 0 0 0 3px rgba(74,108,247,0.1);
    outline: none;
}

.submit-btn {
    background: #4a6cf7;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
    margin-top: 20px;
    width: 100%;
}

.submit-btn:hover {
    background: #3451b2;
    transform: translateY(-2px);
}

.submit-btn i {
    margin-right: 8px;
}
</style>

<form id="edit-profile-form" class="profile-form" method="POST" action="">
    <?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    <?php if (isset($success)): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    <!-- Form content remains the same -->
    <div class="profile-photo">
        <div class="photo-container">
            <div class="default-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="photo-overlay">
                <i class="fas fa-camera"></i>
            </div>
        </div>
        <button type="button" class="upload-btn">
            <i class="fas fa-upload"></i> Upload New Photo
        </button>
    </div>
    <div class="form-group">
        <input type="text" name="name" placeholder="Full Name" value="<?php echo htmlspecialchars($admin['name'] ?? ''); ?>" required>
        <i class="fas fa-user input-icon"></i>
    </div>
    <div class="form-group">
        <input type="text" name="username" placeholder="Username" value="<?php echo isset($admin['email']) ? explode('@', $admin['email'])[0] : ''; ?>" required>
        <i class="fas fa-at input-icon"></i>
    </div>
    <div class="form-group">
        <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>" required>
        <i class="fas fa-envelope input-icon"></i>
    </div>
    <div class="form-group">
        <input type="password" name="new_password" placeholder="New Password">
        <i class="fas fa-lock input-icon"></i>
    </div>
    <div class="form-group">
        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <i class="fas fa-lock input-icon"></i>
    </div>
    <div class="form-group">
        <select name="role" disabled>
            <option value="admin" <?php if(($admin['role'] ?? '')=='admin') echo 'selected'; ?>>Role: Admin</option>
            <option value="super_admin" <?php if(($admin['role'] ?? '')=='super_admin') echo 'selected'; ?>>Role: Super Admin</option>
        </select>
        <i class="fas fa-user-shield input-icon"></i>
    </div>
    <div class="form-group">
        <textarea name="bio" placeholder="Bio" rows="4">Admin of Quiz Platform</textarea>
        <i class="fas fa-pen input-icon"></i>
    </div>
    <button type="submit" class="submit-btn">
        <i class="fas fa-save"></i> Save Changes
    </button>
</form>
</main>
    </div>

    <style>
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</body>
</html>