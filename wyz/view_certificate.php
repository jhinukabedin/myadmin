<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

$certificate_id = $_GET["id"] ?? 0;

if (!is_numeric($certificate_id)) {
    header("Location: manage_certificates.php");
    exit();
}

// Fetch certificate data with user info
$stmt = $pdo->prepare("
    SELECT c.*, u.full_name, u.dob, u.passport_no, u.national_id, u.photo 
    FROM certificates c 
    LEFT JOIN users u ON c.user_id = u.id 
    WHERE c.id = ?
");
$stmt->execute([$certificate_id]);
$certificate = $stmt->fetch();

if (!$certificate) {
    header("Location: manage_certificates.php");
    exit();
}

// Fetch available signatures
$stmt = $pdo->query("SELECT * FROM signatures ORDER BY type, name");
$signatures = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Certificate - <?php echo APP_NAME; ?></title>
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
        .user-photo {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border: 2px solid #ddd;
            border-radius: 5px;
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
            <a class="nav-link active" href="manage_certificates.php">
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
            <h2>Certificate Details</h2>
            <div>
                <a href="edit_certificate.php?id=<?php echo $certificate_id; ?>" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
                <a href="manage_certificates.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Certificates
                </a>
            </div>
        </div>

        <div class="row">
            <!-- User Information -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Certificate Holder
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <?php if (!empty($certificate["photo"])): ?>
                            <img src="../uploads/photos/<?php echo htmlspecialchars($certificate["photo"]); ?>" alt="User Photo" class="user-photo mb-3">
                        <?php else: ?>
                            <div class="user-photo d-flex align-items-center justify-content-center bg-light text-muted mb-3">
                                <i class="fas fa-user fa-3x"></i>
                            </div>
                        <?php endif; ?>
                        <h5><?php echo htmlspecialchars($certificate["full_name"]); ?></h5>
                        <p class="text-muted mb-1">
                            <i class="fas fa-calendar me-1"></i>
                            DOB: <?php echo date('d F Y', strtotime($certificate["dob"])); ?>
                        </p>
                        <?php if (!empty($certificate["passport_no"])): ?>
                        <p class="text-muted mb-1">
                            <i class="fas fa-passport me-1"></i>
                            Passport: <?php echo htmlspecialchars($certificate["passport_no"]); ?>
                        </p>
                        <?php endif; ?>
                        <?php if (!empty($certificate["national_id"])): ?>
                        <p class="text-muted">
                            <i class="fas fa-id-card me-1"></i>
                            National ID: <?php echo htmlspecialchars($certificate["national_id"]); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Certificate Information -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-certificate me-2"></i>Certificate Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Certificate Type:</strong></td>
                                        <td><?php echo htmlspecialchars($certificate["certificate_type"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Certificate No:</strong></td>
                                        <td><?php echo htmlspecialchars($certificate["certificate_no"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date of Issue:</strong></td>
                                        <td><?php echo date('d F Y', strtotime($certificate["date_of_issue"])); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Valid Till:</strong></td>
                                        <td><?php echo date('d F Y', strtotime($certificate["valid_till"])); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Application ID:</strong></td>
                                        <td><?php echo htmlspecialchars($certificate["application_id"]); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Course Duration:</strong></td>
                                        <td><?php echo date('d M Y', strtotime($certificate["course_duration_from"])) . ' to ' . date('d M Y', strtotime($certificate["course_duration_to"])); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Institute:</strong></td>
                                        <td><?php echo htmlspecialchars($certificate["institute_name"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Prepared By:</strong></td>
                                        <td><?php echo htmlspecialchars($certificate["prepared_by"]); ?></td>
                                    </tr>
                                    <?php if (!empty($certificate["cdc_no"])): ?>
                                    <tr>
                                        <td><strong>CDC No:</strong></td>
                                        <td><?php echo htmlspecialchars($certificate["cdc_no"]); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td><strong>Created:</strong></td>
                                        <td><?php echo date('d F Y H:i', strtotime($certificate["created_at"])); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Export Options -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-download me-2"></i>Export Options
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="../certificates/export_pdf.php?id=<?php echo $certificate_id; ?>" class="btn btn-danger w-100">
                                    <i class="fas fa-file-pdf me-2"></i>Download PDF
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="../certificates/export_word.php?id=<?php echo $certificate_id; ?>" class="btn btn-primary w-100">
                                    <i class="fas fa-file-word me-2"></i>Download Word
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="../certificates/export_image.php?id=<?php echo $certificate_id; ?>" class="btn btn-success w-100">
                                    <i class="fas fa-file-image me-2"></i>Download Image
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="../certificates/export_pdf.php?id=<?php echo $certificate_id; ?>&signed=1" class="btn btn-warning w-100">
                                    <i class="fas fa-signature me-2"></i>Signed PDF
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <a href="send_email.php?id=<?php echo $certificate_id; ?>" class="btn btn-info w-100">
                                    <i class="fas fa-envelope me-2"></i>Send via Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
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

