<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../templates/certificate_template.php";

check_login();

// Get certificate ID
$id = $_GET['id'] ?? 0;
if (!is_numeric($id)) {
    header("Location: manage_certificates.php");
    exit();
}

// Fetch certificate data
$stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
$stmt->execute([$id]);
$certificate = $stmt->fetch();

if (!$certificate) {
    header("Location: manage_certificates.php");
    exit();
}

// Include mPDF
require_once '../libs/mpdf/vendor/autoload.php';

try {
    // Create mPDF instance
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'tempDir' => '../libs/mpdf/tmp'
    ]);
    
    // Generate HTML content
    $html = generate_certificate_html($certificate);
    
    // Write HTML to PDF
    $mpdf->WriteHTML($html);
    
    // Create export directory if it doesn't exist
    $export_dir = "../export/";
    if (!file_exists($export_dir)) {
        mkdir($export_dir, 0755, true);
    }
    
    // Generate filename
    $filename = "certificate_" . $certificate['id'] . "_" . date('Y-m-d_H-i-s') . ".pdf";
    $filepath = $export_dir . $filename;
    
    // Save PDF file
    $mpdf->Output($filepath, 'F');
    
    // Download the file
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    
    // Clean up - delete the file after download
    unlink($filepath);
    
} catch (Exception $e) {
    echo "Error generating PDF: " . $e->getMessage();
}
?>

