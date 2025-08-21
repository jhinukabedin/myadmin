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
    
    // Generate temporary PDF filename
    $temp_pdf = $export_dir . "temp_" . $certificate['id'] . "_" . time() . ".pdf";
    $mpdf->Output($temp_pdf, 'F');
    
    // Generate final image filename
    $filename = "certificate_" . $certificate['id'] . "_" . date('Y-m-d_H-i-s') . ".png";
    $image_path = $export_dir . $filename;
    
    // Convert PDF to image using ImageMagick (if available) or GD
    if (extension_loaded('imagick')) {
        // Use ImageMagick
        $imagick = new Imagick();
        $imagick->setResolution(300, 300);
        $imagick->readImage($temp_pdf . '[0]'); // Read first page
        $imagick->setImageFormat('png');
        $imagick->setImageCompressionQuality(90);
        $imagick->writeImage($image_path);
        $imagick->clear();
        $imagick->destroy();
    } else {
        // Fallback: Use system command if ImageMagick is installed
        $command = "convert -density 300 -quality 90 \"$temp_pdf[0]\" \"$image_path\" 2>&1";
        $output = shell_exec($command);
        
        // If convert command failed, create a simple image with text
        if (!file_exists($image_path)) {
            // Create a simple image using GD
            $width = 2480; // A4 width at 300 DPI
            $height = 3508; // A4 height at 300 DPI
            $image = imagecreate($width, $height);
            
            // Colors
            $white = imagecolorallocate($image, 255, 255, 255);
            $black = imagecolorallocate($image, 0, 0, 0);
            $blue = imagecolorallocate($image, 0, 100, 200);
            
            // Fill background
            imagefill($image, 0, 0, $white);
            
            // Add text (simplified version)
            $font_size = 5;
            imagestring($image, $font_size, 50, 50, "Certificate Generator System", $blue);
            imagestring($image, $font_size, 50, 100, "CERTIFICATE OF PROFICIENCY", $black);
            imagestring($image, $font_size, 50, 150, "PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES", $black);
            imagestring($image, $font_size, 50, 250, "Name: " . $certificate['full_name'], $black);
            imagestring($image, $font_size, 50, 300, "Certificate No: " . $certificate['certificate_no'], $black);
            imagestring($image, $font_size, 50, 350, "Date of Issue: " . date('d-m-Y', strtotime($certificate['date_of_issue'])), $black);
            imagestring($image, $font_size, 50, 400, "Institute: " . $certificate['institute_name'], $black);
            
            // Save image
            imagepng($image, $image_path);
            imagedestroy($image);
        }
    }
    
    // Clean up temporary PDF
    if (file_exists($temp_pdf)) {
        unlink($temp_pdf);
    }
    
    // Check if image was created successfully
    if (file_exists($image_path)) {
        // Download the file
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($image_path));
        readfile($image_path);
        
        // Clean up - delete the file after download
        unlink($image_path);
    } else {
        echo "Error: Could not generate image. Please ensure ImageMagick is installed or GD extension is available.";
    }
    
} catch (Exception $e) {
    echo "Error generating image: " . $e->getMessage();
}
?>

