<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../includes/security.php";

check_login();

$success = "";
$error = "";
$certificate = null;

// Get certificate ID
$id = $_GET["id"] ?? 0;
if (!is_numeric($id)) {
    header("Location: manage_certificates.php");
    exit();
}

// Fetch certificate data along with user data
$stmt = $pdo->prepare("SELECT c.*, u.full_name, u.dob, u.passport_no FROM certificates c JOIN users u ON c.user_id = u.id WHERE c.id = ?");
$stmt->execute([$id]);
$certificate = $stmt->fetch();

if (!$certificate) {
    header("Location: manage_certificates.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form data
    $full_name = sanitize_input($_POST["full_name"] ?? "");
    $dob = sanitize_input($_POST["dob"] ?? "");
    $passport_no = sanitize_input($_POST["passport_no"] ?? "");
    $certificate_no = sanitize_input($_POST["certificate_no"] ?? "");
    $date_of_issue = sanitize_input($_POST["date_of_issue"] ?? "");
    $course_duration_from = sanitize_input($_POST["course_duration_from"] ?? "");
    $course_duration_to = sanitize_input($_POST["course_duration_to"] ?? "");
    $institute_name = sanitize_input($_POST["institute_name"] ?? "");
    $valid_till = sanitize_input($_POST["valid_till"] ?? "");
    $application_id = sanitize_input($_POST["application_id"] ?? "");
    $prepared_by = sanitize_input($_POST["prepared_by"] ?? "");
    $cdc_no = sanitize_input($_POST["cdc_no"] ?? "");

    // Basic validation
    if (empty($full_name) || empty($dob) || empty($passport_no) || empty($certificate_no) || empty($date_of_issue) || empty($course_duration_from) || empty($course_duration_to) || empty($institute_name) || empty($valid_till) || empty($application_id) || empty($prepared_by)) {
        $error = "Please fill all required fields.";
    } else {
        try {
            // Update user data (from the users table)
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, dob=?, passport_no=? WHERE id=?");
            $stmt->execute([$full_name, $dob, $passport_no, $certificate["user_id"]]);

            // Update certificate data (from the certificates table)
            $stmt = $pdo->prepare("UPDATE certificates SET certificate_no=?, date_of_issue=?, course_duration_from=?, course_duration_to=?, institute_name=?, valid_till=?, application_id=?, prepared_by=?, cdc_no=? WHERE id=?");
            $stmt->execute([
                $certificate_no, $date_of_issue, $course_duration_from, $course_duration_to,
                $institute_name, $valid_till, $application_id, $prepared_by, $cdc_no, $id
            ]);

            $success = "Certificate and associated user data updated successfully!";

            // Re-fetch updated certificate data to display on the form
            $stmt = $pdo->prepare("SELECT c.*, u.full_name, u.dob, u.passport_no FROM certificates c JOIN users u ON c.user_id = u.id WHERE c.id = ?");
            $stmt->execute([$id]);
            $certificate = $stmt->fetch();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry for unique fields
                $error = "A certificate with this number or application ID already exists.";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Certificate - <?php echo APP_NAME; ?></title>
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
            <h2>Edit Certificate</h2>
            <a href="manage_certificates.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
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
                <h5 class="mb-0">Edit Certificate Information</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo htmlspecialchars($certificate["full_name"] ?? ""); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label">Date of Birth *</label>
                            <input type="date" class="form-control" id="dob" name="dob" 
                                   value="<?php echo htmlspecialchars($certificate["dob"] ?? ""); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="passport_no" class="form-label">Passport Number *</label>
                            <input type="text" class="form-control" id="passport_no" name="passport_no" 
                                   value="<?php echo htmlspecialchars($certificate["passport_no"] ?? ""); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="certificate_no" class="form-label">Certificate Number *</label>
                            <input type="text" class="form-control" id="certificate_no" name="certificate_no" 
                                   value="<?php echo htmlspecialchars($certificate["certificate_no"] ?? ""); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_of_issue" class="form-label">Date of Issue *</label>
                            <input type="date" class="form-control" id="date_of_issue" name="date_of_issue" 
                                   value="<?php echo htmlspecialchars($certificate["date_of_issue"] ?? ""); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="valid_till" class="form-label">Valid Till *</label>
                            <input type="date" class="form-control" id="valid_till" name="valid_till" 
                                   value="<?php echo htmlspecialchars($certificate["valid_till"] ?? ""); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="course_duration_from" class="form-label">Course Duration From *</label>
                            <input type="date" class="form-control" id="course_duration_from" name="course_duration_from" 
                                   value="<?php echo htmlspecialchars($certificate["course_duration_from"] ?? ""); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="course_duration_to" class="form-label">Course Duration To *</label>
                            <input type="date" class="form-control" id="course_duration_to" name="course_duration_to" 
                                   value="<?php echo htmlspecialchars($certificate["course_duration_to"] ?? ""); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="institute_name" class="form-label">Institute Name *</label>
                        <input type="text" class="form-control" id="institute_name" name="institute_name" 
                               value="<?php echo htmlspecialchars($certificate["institute_name"] ?? ""); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="application_id" class="form-label">Application ID *</label>
                            <input type="text" class="form-control" id="application_id" name="application_id" 
                                   value="<?php echo htmlspecialchars($certificate["application_id"] ?? ""); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prepared_by" class="form-label">Prepared By *</label>
                            <input type="text" class="form-control" id="prepared_by" name="prepared_by" 
                                   value="<?php echo htmlspecialchars($certificate["prepared_by"] ?? ""); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="cdc_no" class="form-label">CDC No</label>
                        <input type="text" class="form-control" id="cdc_no" name="cdc_no" 
                               value="<?php echo htmlspecialchars($certificate["cdc_no"] ?? ""); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Certificate
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


