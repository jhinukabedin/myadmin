<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/security.php";

check_login();

$success = "";
$error = "";
$user = null;

// Get user ID
$id = $_GET["id"] ?? 0;
if (!is_numeric($id)) {
    header("Location: manage_users.php");
    exit();
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: manage_users.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = sanitize_input($_POST["full_name"] ?? "");
    $dob = sanitize_input($_POST["dob"] ?? "");
    $passport_no = sanitize_input($_POST["passport_no"] ?? "");
    $national_id = sanitize_input($_POST["national_id"] ?? "");
    
    $photo_name = $user["photo"]; // Keep existing photo by default
    
    // Handle file upload if new photo is provided
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $allowed_types = ["image/jpeg", "image/jpg", "image/png"];
        $file_type = $_FILES["photo"]["type"];
        $file_size = $_FILES["photo"]["size"];
        
        if (in_array($file_type, $allowed_types) && $file_size <= MAX_FILE_SIZE) {
            // Delete old photo if exists
            $old_photo_path = "../uploads/photos/" . $user["photo"];
            if (!empty($user["photo"]) && file_exists($old_photo_path)) {
                unlink($old_photo_path);
            }
            
            $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $upload_path = "../uploads/photos/" . $photo_name;
            
            if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $upload_path)) {
                $error = "Failed to upload photo.";
            }
        } else {
            $error = "Invalid file type or size. Please upload JPG/PNG under 2MB.";
        }
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, dob=?, passport_no=?, national_id=?, photo=?, updated_at=NOW() WHERE id=?");
            
            $stmt->execute([
                $full_name, $dob, $passport_no, $national_id, $photo_name, $id
            ]);
            
            $success = "User profile updated successfully!";
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch();
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            width: 70px;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar.collapsed .nav-link span {
            display: none;
        }
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        .main-content.expanded {
            margin-left: 70px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .current-photo {
            max-width: 150px;
            border-radius: 5px;
        }
        .toggle-sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .nav-link span {
                display: none;
            }
            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    <button class="toggle-sidebar btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="p-4">
            <h5 class="text-white mb-0">Certificate System</h5>
            <small class="text-white-50">Admin Panel</small>
        </div>
        <nav class="nav flex-column px-3">
            <a class="nav-link" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link active" href="manage_users.php">
                <i class="fas fa-users me-2"></i>
                <span>Manage Users</span>
            </a>
            <a class="nav-link" href="manage_certificates.php">
                <i class="fas fa-certificate me-2"></i>
                <span>Manage Certificates</span>
            </a>
            <a class="nav-link" href="bulk_export.php">
                <i class="fas fa-download me-2"></i>
                <span>Bulk Export</span>
            </a>
            <a class="nav-link" href="manage_signatures.php">
                <i class="fas fa-signature me-2"></i>
                <span>Signatures & Seals</span>
            </a>
            <?php if (has_permission("super_admin")): ?>
            <a class="nav-link" href="manage_admins.php">
                <i class="fas fa-user-shield me-2"></i>
                <span>Manage Admins</span>
            </a>
            <?php endif; ?>
            <a class="nav-link" href="change_password.php">
                <i class="fas fa-key me-2"></i>
                <span>Change Password</span>
            </a>
            <hr class="text-white-50">
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit User Profile</h2>
            <a href="manage_users.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit User Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo htmlspecialchars($user["full_name"] ?? ""); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label">Date of Birth *</label>
                            <input type="date" class="form-control" id="dob" name="dob" 
                                   value="<?php echo htmlspecialchars($user["dob"] ?? ""); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="passport_no" class="form-label">Passport Number</label>
                            <input type="text" class="form-control" id="passport_no" name="passport_no" 
                                   value="<?php echo htmlspecialchars($user["passport_no"] ?? ""); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="national_id" class="form-label">National ID</label>
                            <input type="text" class="form-control" id="national_id" name="national_id" 
                                   value="<?php echo htmlspecialchars($user["national_id"] ?? ""); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo Upload</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        <div class="form-text">Leave empty to keep current photo. Upload JPG/PNG image, max 2MB</div>
                        <?php if (!empty($user["photo"])): ?>
                            <div class="mt-2">
                                <strong>Current Photo:</strong><br>
                                <img src="../uploads/photos/<?php echo htmlspecialchars($user["photo"]); ?>" 
                                     alt="Current Photo" class="current-photo">
                            </div>
                        <?php endif; ?>
                    </div>
                                
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            const mainContent = document.getElementById("mainContent");
            
            sidebar.classList.toggle("collapsed");
            mainContent.classList.toggle("expanded");
        }
        
        // Auto-collapse sidebar on mobile
        function checkScreenSize() {
            if (window.innerWidth <= 768) {
                document.getElementById("sidebar").classList.add("collapsed");
                document.getElementById("mainContent").classList.add("expanded");
            }
        }
        
        window.addEventListener("resize", checkScreenSize);
        checkScreenSize();
    </script>
</body>
</html>


