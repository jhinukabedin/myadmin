<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

$success = "";
$error = "";
$certificate_id = $_GET['id'] ?? $_POST['certificate_id'] ?? 0;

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

// Handle email sending
if (isset($_POST["send_email"])) {
    $recipient_email = $_POST["recipient_email"] ?? "";
    $recipient_name = $_POST["recipient_name"] ?? "";
    $email_subject = $_POST["email_subject"] ?? "";
    $email_message = $_POST["email_message"] ?? "";
    $attachment_format = $_POST["attachment_format"] ?? "";
    
    if (empty($recipient_email) || empty($recipient_name) || empty($email_subject) || empty($attachment_format)) {
        $error = "All fields are required.";
    } elseif (!filter_var($recipient_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            // Generate certificate file based on format
            $attachment_content = "";
            $attachment_filename = "";
            $attachment_mime = "";
            
            if ($attachment_format == "pdf") {
                require_once "../templates/pssr_certificate.php";
                require_once "../libs/mpdf/vendor/autoload.php";
                
                $html = generate_pssr_certificate($certificate, $certificate, []);
                $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
                $mpdf->WriteHTML($html);
                $attachment_content = $mpdf->Output('', 'S');
                $attachment_filename = 'PSSR_Certificate_' . $certificate['certificate_no'] . '.pdf';
                $attachment_mime = 'application/pdf';
                
            } elseif ($attachment_format == "word") {
                require_once "../vendor/autoload.php";
                
                $phpWord = new \PhpOffice\PhpWord\PhpWord();
                $section = $phpWord->addSection();
                
                // Add basic content
                $section->addText('CERTIFICATE OF PROFICIENCY', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
                $section->addText('Personal Safety and Social Responsibilities (PSSR)', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
                $section->addTextBreak(2);
                
                $section->addText('This is to certify that ' . $certificate['full_name']);
                $section->addText('Certificate No: ' . $certificate['certificate_no']);
                $section->addText('Date of Issue: ' . date('d F Y', strtotime($certificate['date_of_issue'])));
                $section->addText('Valid Till: ' . date('d F Y', strtotime($certificate['valid_till'])));
                
                $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
                
                ob_start();
                $objWriter->save('php://output');
                $attachment_content = ob_get_clean();
                $attachment_filename = 'PSSR_Certificate_' . $certificate['certificate_no'] . '.docx';
                $attachment_mime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                
            } elseif ($attachment_format == "image") {
                if (extension_loaded('gd')) {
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
                    
                    ob_start();
                    imagepng($image);
                    $attachment_content = ob_get_clean();
                    imagedestroy($image);
                    
                    $attachment_filename = 'PSSR_Certificate_' . $certificate['certificate_no'] . '.png';
                    $attachment_mime = 'image/png';
                } else {
                    throw new Exception("GD extension not available for image generation");
                }
            }
            
            // Send email using PHP mail function (basic implementation)
            $boundary = md5(time());
            
            $headers = "From: Bangladesh Marine Academy <noreply@bma.gov.bd>\r\n";
            $headers .= "Reply-To: noreply@bma.gov.bd\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";
            
            $email_body = "--$boundary\r\n";
            $email_body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $email_body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
            
            $html_message = "
            <html>
            <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
                <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                    <div style='text-align: center; margin-bottom: 30px;'>
                        <h2 style='color: #333;'>Bangladesh Marine Academy</h2>
                        <p style='color: #666;'>Certificate Management System</p>
                    </div>
                    
                    <div style='background: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px;'>
                        <h3 style='color: #333; margin-top: 0;'>Dear " . htmlspecialchars($recipient_name) . ",</h3>
                        <p>" . nl2br(htmlspecialchars($email_message)) . "</p>
                    </div>
                    
                    <div style='background: white; border: 1px solid #ddd; padding: 20px; border-radius: 5px; margin-bottom: 20px;'>
                        <h4 style='color: #333; margin-top: 0;'>Certificate Details:</h4>
                        <table style='width: 100%; border-collapse: collapse;'>
                            <tr>
                                <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Certificate Holder:</td>
                                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . htmlspecialchars($certificate['full_name']) . "</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Certificate Type:</td>
                                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . htmlspecialchars($certificate['certificate_type']) . "</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Certificate No:</td>
                                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . htmlspecialchars($certificate['certificate_no']) . "</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Date of Issue:</td>
                                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . date('d F Y', strtotime($certificate['date_of_issue'])) . "</td>
                            </tr>
                            <tr>
                                <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Valid Till:</td>
                                <td style='padding: 8px; border-bottom: 1px solid #eee;'>" . date('d F Y', strtotime($certificate['valid_till'])) . "</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div style='text-align: center; color: #666; font-size: 12px; margin-top: 30px;'>
                        <p>This is an automated email from Bangladesh Marine Academy Certificate Management System.</p>
                        <p>Please do not reply to this email.</p>
                    </div>
                </div>
            </body>
            </html>";
            
            $email_body .= $html_message . "\r\n";
            
            // Add attachment
            if (!empty($attachment_content)) {
                $email_body .= "--$boundary\r\n";
                $email_body .= "Content-Type: $attachment_mime; name=\"$attachment_filename\"\r\n";
                $email_body .= "Content-Transfer-Encoding: base64\r\n";
                $email_body .= "Content-Disposition: attachment; filename=\"$attachment_filename\"\r\n\r\n";
                $email_body .= chunk_split(base64_encode($attachment_content)) . "\r\n";
            }
            
            $email_body .= "--$boundary--\r\n";
            
            // Send email
            if (mail($recipient_email, $email_subject, $email_body, $headers)) {
                $success = "Certificate sent successfully to " . htmlspecialchars($recipient_email);
            } else {
                $error = "Failed to send email. Please check your server's mail configuration.";
            }
            
        } catch (Exception $e) {
            $error = "Error generating certificate: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Certificate via Email - <?php echo APP_NAME; ?></title>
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
            <h2>Send Certificate via Email</h2>
            <a href="manage_certificates.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i>Back to Certificates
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

        <div class="row">
            <!-- Certificate Info -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-certificate me-2"></i>Certificate Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Holder:</strong></td>
                                <td><?php echo htmlspecialchars($certificate['full_name']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Type:</strong></td>
                                <td><?php echo htmlspecialchars($certificate['certificate_type']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Certificate No:</strong></td>
                                <td><?php echo htmlspecialchars($certificate['certificate_no']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Issue Date:</strong></td>
                                <td><?php echo date('d F Y', strtotime($certificate['date_of_issue'])); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Valid Till:</strong></td>
                                <td><?php echo date('d F Y', strtotime($certificate['valid_till'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Email Form -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-envelope me-2"></i>Email Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="certificate_id" value="<?php echo $certificate_id; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="recipient_email" class="form-label">Recipient Email *</label>
                                    <input type="email" class="form-control" id="recipient_email" name="recipient_email" 
                                           placeholder="recipient@example.com" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="recipient_name" class="form-label">Recipient Name *</label>
                                    <input type="text" class="form-control" id="recipient_name" name="recipient_name" 
                                           value="<?php echo htmlspecialchars($certificate['full_name']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="email_subject" class="form-label">Email Subject *</label>
                                    <input type="text" class="form-control" id="email_subject" name="email_subject" 
                                           value="Your PSSR Certificate - <?php echo htmlspecialchars($certificate['certificate_no']); ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="attachment_format" class="form-label">Attachment Format *</label>
                                    <select class="form-select" id="attachment_format" name="attachment_format" required>
                                        <option value="">Choose format...</option>
                                        <option value="pdf">PDF</option>
                                        <option value="word">Word Document</option>
                                        <option value="image">Image (PNG)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email_message" class="form-label">Email Message</label>
                                <textarea class="form-control" id="email_message" name="email_message" rows="6" 
                                          placeholder="Enter your message here...">Dear <?php echo htmlspecialchars($certificate['full_name']); ?>,

Please find attached your Personal Safety and Social Responsibilities (PSSR) certificate issued by Bangladesh Marine Academy.

Certificate Details:
- Certificate Number: <?php echo htmlspecialchars($certificate['certificate_no']); ?>
- Date of Issue: <?php echo date('d F Y', strtotime($certificate['date_of_issue'])); ?>
- Valid Till: <?php echo date('d F Y', strtotime($certificate['valid_till'])); ?>

This certificate is issued in accordance with Section A-VI/1 of the STCW Code.

If you have any questions regarding this certificate, please contact Bangladesh Marine Academy.

Best regards,
Bangladesh Marine Academy</textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="send_email" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Send Certificate via Email
                                </button>
                            </div>
                        </form>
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

