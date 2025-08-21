<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

if (!has_permission("admin")) {
    header("Location: dashboard.php");
    exit();
}

$success = "";
$error = "";

// Handle Upload Signature/Seal
if (isset($_POST["upload_signature"])) {
    $name = $_POST["name"] ?? "";
    $type = $_POST["type"] ?? "";
    
    if (empty($name) || empty($type)) {
        $error = "Name and type are required.";
    } else {
        // Handle file upload
        if (isset($_FILES["signature_file"]) && $_FILES["signature_file"]["error"] == 0) {
            $allowed_types = ["image/jpeg", "image/jpg", "image/png"];
            $file_type = $_FILES["signature_file"]["type"];
            $file_size = $_FILES["signature_file"]["size"];
            
            if (in_array($file_type, $allowed_types) && $file_size <= MAX_FILE_SIZE) {
                $file_name = time() . "_" . $type . "_" . basename($_FILES["signature_file"]["name"]);
                $upload_path = "../uploads/signatures/" . $file_name;
                
                if (move_uploaded_file($_FILES["signature_file"]["tmp_name"], $upload_path)) {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO signatures (name, type, image_path) VALUES (?, ?, ?)");
                        $stmt->execute([$name, $type, $file_name]);
                        $success = ucfirst($type) . " uploaded successfully!";
                    } catch (PDOException $e) {
                        $error = "Database error: " . $e->getMessage();
                        unlink($upload_path); // Delete uploaded file on database error
                    }
                } else {
                    $error = "Failed to upload file.";
                }
            } else {
                $error = "Invalid file type or size. Please upload JPG/PNG under 2MB.";
            }
        } else {
            $error = "Please select a file to upload.";
        }
    }
}

// Handle Delete Signature/Seal
if (isset($_GET["delete_id"]) && is_numeric($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    try {
        // Get file path to delete
        $stmt = $pdo->prepare("SELECT image_path FROM signatures WHERE id = ?");
        $stmt->execute([$delete_id]);
        $signature = $stmt->fetch();
        
        if ($signature) {
            $file_path = "../uploads/signatures/" . $signature["image_path"];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            $stmt = $pdo->prepare("DELETE FROM signatures WHERE id = ?");
            $stmt->execute([$delete_id]);
            $success = "Signature/Seal deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch all signatures and seals
$stmt = $pdo->query("SELECT * FROM signatures ORDER BY type, name");
$signatures = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Signatures & Seals - <?php echo APP_NAME; ?></title>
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
        .signature-preview {
            max-width: 200px;
            max-height: 100px;
            object-fit: contain;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 5px;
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
            <a class="nav-link" href="manage_users.php">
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
            <a class="nav-link active" href="manage_signatures.php">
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
            <h2>Manage Signatures & Seals</h2>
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

        <!-- Upload Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-upload me-2"></i>Upload Signature or Seal
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="name" class="form-label">Name/Title *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   placeholder="e.g., Principal Signature, Official Seal" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="type" class="form-label">Type *</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Choose type...</option>
                                <option value="signature">Signature</option>
                                <option value="seal">Seal</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="signature_file" class="form-label">Image File *</label>
                            <input type="file" class="form-control" id="signature_file" name="signature_file" 
                                   accept="image/*" required>
                            <div class="form-text">Upload PNG/JPG image, max 2MB. Transparent background recommended.</div>
                        </div>
                    </div>
                    <button type="submit" name="upload_signature" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Upload
                    </button>
                </form>
            </div>
        </div>

        <!-- Signatures List -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-signature me-2"></i>Signatures
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $signatures_only = array_filter($signatures, function($sig) { return $sig['type'] == 'signature'; });
                        if (empty($signatures_only)): 
                        ?>
                            <div class="text-center py-4">
                                <i class="fas fa-signature fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No signatures uploaded yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($signatures_only as $sig): ?>
                            <div class="d-flex align-items-center justify-content-between border-bottom py-3">
                                <div class="d-flex align-items-center">
                                    <img src="../uploads/signatures/<?php echo htmlspecialchars($sig['image_path']); ?>" 
                                         alt="Signature" class="signature-preview me-3">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($sig['name']); ?></h6>
                                        <small class="text-muted">
                                            Uploaded: <?php echo date('d-m-Y H:i', strtotime($sig['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <a href="?delete_id=<?php echo $sig['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this signature?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-stamp me-2"></i>Seals
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $seals_only = array_filter($signatures, function($sig) { return $sig['type'] == 'seal'; });
                        if (empty($seals_only)): 
                        ?>
                            <div class="text-center py-4">
                                <i class="fas fa-stamp fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No seals uploaded yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($seals_only as $seal): ?>
                            <div class="d-flex align-items-center justify-content-between border-bottom py-3">
                                <div class="d-flex align-items-center">
                                    <img src="../uploads/signatures/<?php echo htmlspecialchars($seal['image_path']); ?>" 
                                         alt="Seal" class="signature-preview me-3">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($seal['name']); ?></h6>
                                        <small class="text-muted">
                                            Uploaded: <?php echo date('d-m-Y H:i', strtotime($seal['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <a href="?delete_id=<?php echo $seal['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this seal?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }
        
        // Auto-collapse sidebar on mobile
        function checkScreenSize() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.getElementById('mainContent').classList.add('expanded');
            }
        }
        
        window.addEventListener('resize', checkScreenSize);
        checkScreenSize();
    </script>
</body>
</html>

