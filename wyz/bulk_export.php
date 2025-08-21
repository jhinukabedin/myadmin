<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

$success = "";
$error = "";

// Handle bulk export
if (isset($_POST["bulk_export"])) {
    $export_type = $_POST["export_type"] ?? "";
    $export_scope = $_POST["export_scope"] ?? "";
    $selected_certificates = $_POST["selected_certificates"] ?? [];
    $user_id = $_POST["user_id"] ?? "";
    
    if (empty($export_type)) {
        $error = "Please select export type.";
    } elseif ($export_scope == "selected" && empty($selected_certificates)) {
        $error = "Please select certificates to export.";
    } elseif ($export_scope == "user" && empty($user_id)) {
        $error = "Please select a user.";
    } else {
        // Determine which certificates to export
        $certificate_ids = [];
        
        if ($export_scope == "selected") {
            $certificate_ids = $selected_certificates;
        } elseif ($export_scope == "user") {
            $stmt = $pdo->prepare("SELECT id FROM certificates WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $certificate_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } else { // all
            $stmt = $pdo->query("SELECT id FROM certificates");
            $certificate_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }
        
        if (empty($certificate_ids)) {
            $error = "No certificates found to export.";
        } else {
            // Create export directory
            $export_dir = "../export/bulk_" . date('Y-m-d_H-i-s') . "_" . uniqid();
            if (!mkdir($export_dir, 0755, true)) {
                $error = "Failed to create export directory.";
            } else {
                $exported_count = 0;
                $failed_count = 0;
                
                foreach ($certificate_ids as $cert_id) {
                    try {
                        // Fetch certificate data
                        $stmt = $pdo->prepare("
                            SELECT c.*, u.full_name, u.dob, u.passport_no, u.national_id, u.photo 
                            FROM certificates c 
                            LEFT JOIN users u ON c.user_id = u.id 
                            WHERE c.id = ?
                        ");
                        $stmt->execute([$cert_id]);
                        $certificate = $stmt->fetch();
                        
                        if (!$certificate) {
                            $failed_count++;
                            continue;
                        }
                        
                        $base_filename = 'PSSR_Certificate_' . $certificate['certificate_no'] . '_' . $certificate['full_name'];
                        $base_filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base_filename);
                        
                        if ($export_type == "pdf" || $export_type == "all") {
                            // Generate PDF
                            $pdf_content = generate_certificate_pdf($certificate);
                            if ($pdf_content) {
                                file_put_contents($export_dir . '/' . $base_filename . '.pdf', $pdf_content);
                            }
                        }
                        
                        if ($export_type == "word" || $export_type == "all") {
                            // Generate Word document
                            $word_content = generate_certificate_word($certificate);
                            if ($word_content) {
                                file_put_contents($export_dir . '/' . $base_filename . '.docx', $word_content);
                            }
                        }
                        
                        if ($export_type == "image" || $export_type == "all") {
                            // Generate Image
                            $image_content = generate_certificate_image($certificate);
                            if ($image_content) {
                                file_put_contents($export_dir . '/' . $base_filename . '.png', $image_content);
                            }
                        }
                        
                        $exported_count++;
                        
                    } catch (Exception $e) {
                        $failed_count++;
                        error_log("Bulk export error for certificate $cert_id: " . $e->getMessage());
                    }
                }
                
                // Create ZIP file
                $zip_filename = 'Bulk_Export_' . $export_type . '_' . date('Y-m-d_H-i-s') . '.zip';
                $zip_path = "../export/" . $zip_filename;
                
                $zip = new ZipArchive();
                if ($zip->open($zip_path, ZipArchive::CREATE) === TRUE) {
                    $files = glob($export_dir . '/*');
                    foreach ($files as $file) {
                        $zip->addFile($file, basename($file));
                    }
                    $zip->close();
                    
                    // Clean up temporary directory
                    array_map('unlink', glob($export_dir . '/*'));
                    rmdir($export_dir);
                    
                    // Trigger download
                    header('Content-Type: application/zip');
                    header('Content-Disposition: attachment; filename="' . $zip_filename . '"');
                    header('Content-Length: ' . filesize($zip_path));
                    readfile($zip_path);
                    unlink($zip_path); // Clean up ZIP file
                    exit();
                    
                } else {
                    $error = "Failed to create ZIP file.";
                    // Clean up temporary directory
                    array_map('unlink', glob($export_dir . '/*'));
                    rmdir($export_dir);
                }
            }
        }
    }
}

// Fetch all certificates for selection
$stmt = $pdo->query("
    SELECT c.id, c.certificate_no, c.certificate_type, c.date_of_issue, u.full_name as user_name 
    FROM certificates c 
    LEFT JOIN users u ON c.user_id = u.id 
    ORDER BY c.id DESC
");
$certificates = $stmt->fetchAll();

// Fetch all users for user-specific export
$stmt = $pdo->query("SELECT id, full_name FROM users ORDER BY full_name");
$users = $stmt->fetchAll();

// Helper functions for generating different formats
function generate_certificate_pdf($certificate) {
    try {
        require_once "../templates/pssr_certificate.php";
        require_once __DIR__ . '/../vendor/autoload.php';    
        $html = generate_pssr_certificate($certificate, $certificate, []);
        
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
        ]);
        
        $mpdf->WriteHTML($html);
        return $mpdf->Output('', 'S'); // Return as string
        
    } catch (Exception $e) {
        error_log("PDF generation error: " . $e->getMessage());
        return false;
    }
}

function generate_certificate_word($certificate) {
    try {
        require_once "../vendor/autoload.php";
        
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();
        
        // Add basic content (simplified for bulk export)
        $section->addText('CERTIFICATE OF PROFICIENCY', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
        $section->addText('Personal Safety and Social Responsibilities (PSSR)', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addTextBreak(2);
        
        $section->addText('This is to certify that ' . $certificate['full_name']);
        $section->addText('Date of Birth: ' . date('d F Y', strtotime($certificate['dob'])));
        if (!empty($certificate['passport_no'])) {
            $section->addText('Passport No: ' . $certificate['passport_no']);
        }
        $section->addText('has successfully completed the course of instruction in Personal Safety and Social Responsibilities (PSSR)');
        $section->addTextBreak();
        
        $section->addText('Certificate No: ' . $certificate['certificate_no']);
        $section->addText('Date of Issue: ' . date('d F Y', strtotime($certificate['date_of_issue'])));
        $section->addText('Valid Till: ' . date('d F Y', strtotime($certificate['valid_till'])));
        
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        
        ob_start();
        $objWriter->save('php://output');
        return ob_get_clean();
        
    } catch (Exception $e) {
        error_log("Word generation error: " . $e->getMessage());
        return false;
    }
}

function generate_certificate_image($certificate) {
    try {
        if (!extension_loaded('gd')) {
            return false;
        }
        
        $width = 794;
        $height = 1123;
        
        $image = imagecreate($width, $height);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        imagefill($image, 0, 0, $white);
        imagerectangle($image, 10, 10, $width-10, $height-10, $black);
        
        $font_size = 5;
        $y = 50;
        
        imagestring($image, $font_size, 50, $y, "CERTIFICATE OF PROFICIENCY", $black);
        $y += 30;
        imagestring($image, $font_size, 50, $y, "Personal Safety and Social Responsibilities (PSSR)", $black);
        $y += 50;
        
        imagestring($image, $font_size, 50, $y, "This is to certify that " . $certificate['full_name'], $black);
        $y += 25;
        imagestring($image, $font_size, 50, $y, "Certificate No: " . $certificate['certificate_no'], $black);
        $y += 25;
        imagestring($image, $font_size, 50, $y, "Date of Issue: " . date('d F Y', strtotime($certificate['date_of_issue'])), $black);
        
        ob_start();
        imagepng($image);
        $content = ob_get_clean();
        imagedestroy($image);
        
        return $content;
        
    } catch (Exception $e) {
        error_log("Image generation error: " . $e->getMessage());
        return false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Export - <?php echo APP_NAME; ?></title>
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
            <a class="nav-link" href="manage_certificates.php">
                <i class="fas fa-certificate me-2"></i>
                <span>Manage Certificates</span>
            </a>
            <a class="nav-link active" href="bulk_export.php">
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
            <h2>Bulk Export Certificates</h2>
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

        <!-- Export Configuration -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-cog me-2"></i>Export Configuration
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" id="bulkExportForm">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="export_type" class="form-label">Export Format *</label>
                            <select class="form-select" id="export_type" name="export_type" required>
                                <option value="">Choose format...</option>
                                <option value="pdf">PDF Only</option>
                                <option value="word">Word Only</option>
                                <option value="image">Image Only</option>
                                <option value="all">All Formats</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="export_scope" class="form-label">Export Scope *</label>
                            <select class="form-select" id="export_scope" name="export_scope" required onchange="toggleScopeOptions()">
                                <option value="">Choose scope...</option>
                                <option value="all">All Certificates</option>
                                <option value="user">Specific User</option>
                                <option value="selected">Selected Certificates</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3" id="userSelectDiv" style="display: none;">
                            <label for="user_id" class="form-label">Select User</label>
                            <select class="form-select" id="user_id" name="user_id">
                                <option value="">Choose user...</option>
                                <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" name="bulk_export" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Start Export
                        </button>
                        <div id="selectedCount" style="display: none;">
                            <span class="badge bg-info">0 certificates selected</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Certificate Selection -->
        <div class="card" id="certificateSelectionCard" style="display: none;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Select Certificates
                </h5>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">Select All</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectNone()">Select None</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="certificatesTable" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAllCheckbox" onchange="toggleAll()">
                                </th>
                                <th>ID</th>
                                <th>User</th>
                                <th>Certificate No</th>
                                <th>Type</th>
                                <th>Issue Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($certificates as $cert): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_certificates[]" 
                                           value="<?php echo $cert['id']; ?>" 
                                           class="certificate-checkbox"
                                           onchange="updateSelectedCount()">
                                </td>
                                <td><?php echo $cert["id"]; ?></td>
                                <td><?php echo htmlspecialchars($cert["user_name"]); ?></td>
                                <td><?php echo htmlspecialchars($cert["certificate_no"]); ?></td>
                                <td><?php echo htmlspecialchars($cert["certificate_type"]); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($cert["date_of_issue"])); ?></td>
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
                "pageLength": 25,
                "order": [[ 1, "desc" ]],
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": 0 }
                ]
            });
        });
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }
        
        function toggleScopeOptions() {
            const scope = document.getElementById('export_scope').value;
            const userDiv = document.getElementById('userSelectDiv');
            const certCard = document.getElementById('certificateSelectionCard');
            const selectedCount = document.getElementById('selectedCount');
            
            if (scope === 'user') {
                userDiv.style.display = 'block';
                certCard.style.display = 'none';
                selectedCount.style.display = 'none';
            } else if (scope === 'selected') {
                userDiv.style.display = 'none';
                certCard.style.display = 'block';
                selectedCount.style.display = 'block';
                updateSelectedCount();
            } else {
                userDiv.style.display = 'none';
                certCard.style.display = 'none';
                selectedCount.style.display = 'none';
            }
        }
        
        function selectAll() {
            const checkboxes = document.querySelectorAll('.certificate-checkbox');
            checkboxes.forEach(cb => cb.checked = true);
            document.getElementById('selectAllCheckbox').checked = true;
            updateSelectedCount();
        }
        
        function selectNone() {
            const checkboxes = document.querySelectorAll('.certificate-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            document.getElementById('selectAllCheckbox').checked = false;
            updateSelectedCount();
        }
        
        function toggleAll() {
            const selectAll = document.getElementById('selectAllCheckbox').checked;
            const checkboxes = document.querySelectorAll('.certificate-checkbox');
            checkboxes.forEach(cb => cb.checked = selectAll);
            updateSelectedCount();
        }
        
        function updateSelectedCount() {
            const checked = document.querySelectorAll('.certificate-checkbox:checked').length;
            const total = document.querySelectorAll('.certificate-checkbox').length;
            document.getElementById('selectedCount').innerHTML = 
                '<span class="badge bg-info">' + checked + ' of ' + total + ' certificates selected</span>';
                
            // Update select all checkbox
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            if (checked === 0) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = false;
            } else if (checked === total) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = true;
            } else {
                selectAllCheckbox.indeterminate = true;
            }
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

