<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/security.php";

check_login();

$success = "";
$error = "";

$user_id_from_get = $_GET["user_id"] ?? null;
$user_data_for_add_cert = null;

if ($user_id_from_get) {
    $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE id = ?");
    $stmt->execute([$user_id_from_get]);
    $user_data_for_add_cert = $stmt->fetch();
    if (!$user_data_for_add_cert) {
        $error = "User not found.";
        $user_id_from_get = null; // Invalidate user_id if not found
    }
}

// Handle Add Certificate
if (isset($_POST["add_certificate"])) {
    $user_id = sanitize_input($_POST["user_id"] ?? "");
    $template_id = sanitize_input($_POST["template_id"] ?? "");
    $certificate_type = sanitize_input($_POST["certificate_type"] ?? "");
    $certificate_no = sanitize_input($_POST["certificate_no"] ?? "");
    $date_of_issue = sanitize_input($_POST["date_of_issue"] ?? "");
    $course_duration_from = sanitize_input($_POST["course_duration_from"] ?? "");
    $course_duration_to = sanitize_input($_POST["course_duration_to"] ?? "");
    $institute_name = sanitize_input($_POST["institute_name"] ?? "");
    $valid_till = sanitize_input($_POST["valid_till"] ?? "");
    $application_id = sanitize_input($_POST["application_id"] ?? "");
    $prepared_by = sanitize_input($_POST["prepared_by"] ?? "");
    $cdc_no = sanitize_input($_POST["cdc_no"] ?? "");

    if (empty($user_id) || empty($template_id) || empty($certificate_type) || empty($certificate_no) || empty($date_of_issue) || empty($course_duration_from) || empty($course_duration_to) || empty($institute_name) || empty($valid_till) || empty($application_id) || empty($prepared_by)) {
        $error = "Please fill all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO certificates (user_id, template_id, certificate_type, certificate_no, date_of_issue, course_duration_from, course_duration_to, institute_name, valid_till, application_id, prepared_by, cdc_no) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $template_id, $certificate_type, $certificate_no, $date_of_issue, $course_duration_from, $course_duration_to, $institute_name, $valid_till, $application_id, $prepared_by, $cdc_no]);
            $success = "Certificate added successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                $error = "Certificate Number or Application ID already exists.";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Handle Delete Certificate
if (isset($_GET["delete_id"]) && is_numeric($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    try {
        $stmt = $pdo->prepare("DELETE FROM certificates WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = "Certificate deleted successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch all certificates
$stmt = $pdo->query("
    SELECT c.*, u.full_name as user_name, ct.name as template_name 
    FROM certificates c 
    LEFT JOIN users u ON c.user_id = u.id 
    LEFT JOIN certificate_templates ct ON c.template_id = ct.id 
    ORDER BY c.id DESC
");
$certificates = $stmt->fetchAll();

// Fetch all users for add/edit form
$stmt = $pdo->query("SELECT id, full_name FROM users ORDER BY full_name");
$users = $stmt->fetchAll();

// Fetch all certificate templates
$stmt = $pdo->query("SELECT id, name FROM certificate_templates ORDER BY name");
$templates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Certificates - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
            <h2>Manage Certificates</h2>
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

        <!-- Add Certificate Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Add New Certificate
                </h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($user_data_for_add_cert): ?>
                        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_data_for_add_cert["id"]); ?>">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Certificate Holder</label>
                            <input type="text" class="form-control" id="full_name" value="<?php echo htmlspecialchars($user_data_for_add_cert["full_name"]); ?>" readonly>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Certificate Holder *</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Select User</option>
                                <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u["id"]; ?>"><?php echo htmlspecialchars($u["full_name"]); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="template_id" class="form-label">Certificate Template *</label>
                        <select class="form-select" id="template_id" name="template_id" required>
                            <option value="">Choose a template...</option>
                            <?php foreach ($templates as $t): ?>
                            <option value="<?php echo $t["id"]; ?>"><?php echo htmlspecialchars($t["name"]); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="certificate_type" class="form-label">Certificate Type *</label>
                            <input type="text" class="form-control" id="certificate_type" name="certificate_type" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="certificate_no" class="form-label">Certificate Number *</label>
                            <input type="text" class="form-control" id="certificate_no" name="certificate_no" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_of_issue" class="form-label">Date of Issue *</label>
                            <input type="date" class="form-control" id="date_of_issue" name="date_of_issue" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="valid_till" class="form-label">Valid Till *</label>
                            <input type="date" class="form-control" id="valid_till" name="valid_till" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="course_duration_from" class="form-label">Course Duration From *</label>
                            <input type="date" class="form-control" id="course_duration_from" name="course_duration_from" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="course_duration_to" class="form-label">Course Duration To *</label>
                            <input type="date" class="form-control" id="course_duration_to" name="course_duration_to" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="institute_name" class="form-label">Institute Name *</label>
                        <input type="text" class="form-control" id="institute_name" name="institute_name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="application_id" class="form-label">Application ID *</label>
                            <input type="text" class="form-control" id="application_id" name="application_id" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prepared_by" class="form-label">Prepared By *</label>
                            <input type="text" class="form-control" id="prepared_by" name="prepared_by" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="cdc_no" class="form-label">CDC No</label>
                        <input type="text" class="form-control" id="cdc_no" name="cdc_no">
                    </div>
                    <button type="submit" name="add_certificate" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Add Certificate
                    </button>
                </form>
            </div>
        </div>

        <!-- Certificates List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>All Certificates
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="certificatesTable" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Template</th>
                                <th>Cert No</th>
                                <th>Issue Date</th>
                                <th>Valid Till</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($certificates as $cert): ?>
                            <tr>
                                <td><?php echo $cert["id"]; ?></td>
                                <td><?php echo htmlspecialchars($cert["user_name"]); ?></td>
                                <td><?php echo htmlspecialchars($cert["template_name"]); ?></td>
                                <td><?php echo htmlspecialchars($cert["certificate_no"]); ?></td>
                                <td><?php echo date("d-m-Y", strtotime($cert["date_of_issue"])); ?></td>
                                <td><?php echo date("d-m-Y", strtotime($cert["valid_till"])); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="view_certificate.php?id=<?php echo $cert["id"]; ?>" 
                                           class="btn btn-info btn-sm" title="View Certificate">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="../certificates/export_pdf.php?id=<?php echo $cert["id"]; ?>" 
                                           class="btn btn-danger btn-sm" title="Download PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        <a href="../certificates/export_word.php?id=<?php echo $cert["id"]; ?>" 
                                           class="btn btn-primary btn-sm" title="Download Word">
                                            <i class="fas fa-file-word"></i>
                                        </a>
                                        <a href="../certificates/export_image.php?id=<?php echo $cert["id"]; ?>" 
                                           class="btn btn-success btn-sm" title="Download Image">
                                            <i class="fas fa-file-image"></i>
                                        </a>
                                        <a href="edit_certificate.php?id=<?php echo $cert["id"]; ?>" 
                                           class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete_id=<?php echo $cert["id"]; ?>" 
                                           class="btn btn-danger btn-sm" title="Delete" 
                                           onclick="return confirm('Are you sure you want to delete this certificate?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#certificatesTable").DataTable({
                "order": [[ 0, "desc" ]]
            });
        });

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


