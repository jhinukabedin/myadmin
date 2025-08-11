<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

$user_id = $_GET['id'] ?? 0;
if (!is_numeric($user_id)) {
    header("Location: manage_users.php");
    exit();
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: manage_users.php");
    exit();
}

// Fetch user's certificates
$stmt = $pdo->prepare("SELECT c.*, ct.name as template_name FROM certificates c 
                       LEFT JOIN certificate_templates ct ON c.template_id = ct.id 
                       WHERE c.user_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$user_id]);
$certificates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - <?php echo APP_NAME; ?></title>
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
        .profile-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 15px;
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
            <h2>User Profile</h2>
            <a href="manage_users.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i>Back to Users
            </a>
        </div>
        
        <!-- User Information -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if ($user["photo"]): ?>
                            <img src="../uploads/photos/<?php echo htmlspecialchars($user["photo"]); ?>" 
                                 alt="Profile Photo" class="profile-photo mb-3">
                        <?php else: ?>
                            <div class="profile-photo bg-secondary d-flex align-items-center justify-content-center mb-3 mx-auto">
                                <i class="fas fa-user fa-4x text-white"></i>
                            </div>
                        <?php endif; ?>
                        <h4><?php echo htmlspecialchars($user["full_name"]); ?></h4>
                        <p class="text-muted">User ID: <?php echo $user["id"]; ?></p>
                        <div class="d-grid gap-2">
                            <a href="edit_user.php?id=<?php echo $user["id"]; ?>" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Profile
                            </a>
                            <a href="manage_certificates.php?user_id=<?php echo $user["id"]; ?>" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i>Add Certificate
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Full Name:</strong><br>
                                <?php echo htmlspecialchars($user["full_name"]); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Date of Birth:</strong><br>
                                <?php echo date('d F Y', strtotime($user["dob"])); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Passport Number:</strong><br>
                                <?php echo htmlspecialchars($user["passport_no"]) ?: 'Not provided'; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>National ID:</strong><br>
                                <?php echo htmlspecialchars($user["national_id"]) ?: 'Not provided'; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Registered:</strong><br>
                                <?php echo date('d F Y, H:i', strtotime($user["created_at"])); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Last Updated:</strong><br>
                                <?php echo date('d F Y, H:i', strtotime($user["updated_at"])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- User's Certificates -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-certificate me-2"></i>Certificates (<?php echo count($certificates); ?>)
                </h5>
                <a href="manage_certificates.php?user_id=<?php echo $user["id"]; ?>" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i>Add Certificate
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($certificates)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No certificates found for this user.</p>
                            <a href="manage_certificates.php?user_id=<?php echo $user["id"]; ?>" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i>Add Certificate
                            </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Certificate No</th>
                                    <th>Type</th>
                                    <th>Template</th>
                                    <th>Issue Date</th>
                                    <th>Valid Till</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($certificates as $cert): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cert['certificate_no']); ?></td>
                                    <td><?php echo htmlspecialchars($cert['certificate_type']); ?></td>
                                    <td><?php echo htmlspecialchars($cert['template_name']); ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($cert['date_of_issue'])); ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($cert['valid_till'])); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="../certificates/export_pdf.php?id=<?php echo $cert['id']; ?>" 
                                               class="btn btn-danger btn-sm" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <a href="../certificates/export_word.php?id=<?php echo $cert['id']; ?>" 
                                               class="btn btn-primary btn-sm" title="Download Word">
                                                <i class="fas fa-file-word"></i>
                                            </a>
                                            <a href="../certificates/export_image.php?id=<?php echo $cert['id']; ?>" 
                                               class="btn btn-success btn-sm" title="Download Image">
                                                <i class="fas fa-file-image"></i>
                                            </a>
                                            <a href="edit_certificate.php?id=<?php echo $cert['id']; ?>" 
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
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

