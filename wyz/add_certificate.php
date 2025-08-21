<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST["full_name"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $passport_no = $_POST["passport_no"] ?? "";
    $certificate_no = $_POST["certificate_no"] ?? "";
    $date_of_issue = $_POST["date_of_issue"] ?? "";
    $course_duration_from = $_POST["course_duration_from"] ?? "";
    $course_duration_to = $_POST["course_duration_to"] ?? "";
    $institute_name = $_POST["institute_name"] ?? "";
    $valid_till = $_POST["valid_till"] ?? "";
    $application_id = $_POST["application_id"] ?? "";
    $prepared_by = $_POST["prepared_by"] ?? "";
    
    // Handle file upload
    $photo_name = "";
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $allowed_types = ["image/jpeg", "image/jpg", "image/png"];
        $file_type = $_FILES["photo"]["type"];
        $file_size = $_FILES["photo"]["size"];
        
        if (in_array($file_type, $allowed_types) && $file_size <= MAX_FILE_SIZE) {
            $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
            $upload_path = "../uploads/" . $photo_name;
            
            if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $upload_path)) {
                $error = "Failed to upload photo.";
            }
        } else {
            $error = "Invalid file type or size. Please upload JPG/PNG under 2MB.";
        }
    } else {
        $error = "Photo is required.";
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO certificates (full_name, dob, passport_no, certificate_no, date_of_issue, course_duration_from, course_duration_to, institute_name, valid_till, application_id, prepared_by, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $full_name, $dob, $passport_no, $certificate_no, $date_of_issue,
                $course_duration_from, $course_duration_to, $institute_name,
                $valid_till, $application_id, $prepared_by, $photo_name
            ]);
            
            $success = "Certificate added successfully!";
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
    <title>Add Certificate - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-4">
                        <h5 class="text-white mb-0"><?php echo APP_NAME; ?></h5>
                        <small class="text-white-50">Admin Panel</small>
                    </div>
                    <nav class="nav flex-column px-3">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link active" href="add_certificate.php">
                            <i class="fas fa-plus me-2"></i> Add Certificate
                        </a>
                        <a class="nav-link" href="manage_certificates.php">
                            <i class="fas fa-certificate me-2"></i> Manage Certificates
                        </a>
                        <a class="nav-link" href="bulk_export.php">
                            <i class="fas fa-download me-2"></i> Bulk Export
                        </a>
                        <hr class="text-white-50">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Add New Certificate</h2>
                        <a href="manage_certificates.php" class="btn btn-outline-primary">
                            <i class="fas fa-list me-1"></i> View All Certificates
                        </a>
                    </div>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Certificate Information</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="full_name" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="dob" class="form-label">Date of Birth *</label>
                                        <input type="date" class="form-control" id="dob" name="dob" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="passport_no" class="form-label">Passport Number *</label>
                                        <input type="text" class="form-control" id="passport_no" name="passport_no" required>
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
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="institute_name" class="form-label">Institute Name *</label>
                                        <input type="text" class="form-control" id="institute_name" name="institute_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="application_id" class="form-label">Application ID *</label>
                                        <input type="text" class="form-control" id="application_id" name="application_id" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="prepared_by" class="form-label">Prepared By *</label>
                                        <input type="text" class="form-control" id="prepared_by" name="prepared_by" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="photo" class="form-label">Photo Upload *</label>
                                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                                        <div class="form-text">Upload JPG/PNG image, max 2MB</div>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-secondary me-md-2">Reset</button>
                                    <button type="submit" class="btn btn-primary">Add Certificate</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

