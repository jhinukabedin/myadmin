<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../templates/pssr_certificate.php";

check_login();

$certificate_id = $_GET["id"] ?? 0;

if (!is_numeric($certificate_id)) {
    die("Invalid certificate ID");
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
    die("Certificate not found");
}

// Generate HTML content
$html = generate_pssr_certificate($certificate, $certificate, []);

$image_created = false;
$output_image_path = tempnam(sys_get_temp_dir(), 'cert_img') . ".png";

// Save HTML to temp file
$temp_html_file = tempnam(sys_get_temp_dir(), "cert_html") . ".html";
file_put_contents($temp_html_file, $html);

// Try wkhtmltoimage
$wkhtmltoimage_path = trim(shell_exec("which wkhtmltoimage"));
if ($wkhtmltoimage_path && is_executable($wkhtmltoimage_path)) {
    $command = escapeshellcmd("{$wkhtmltoimage_path} --enable-local-file-access --width 1200 --quality 90 \"{$temp_html_file}\" \"{$output_image_path}\"");
    exec($command, $output, $return_var);

    if ($return_var === 0 && file_exists($output_image_path) && filesize($output_image_path) > 0) {
        $image_created = true;
    }
}

// Fallback to mPDF + ImageMagick if wkhtmltoimage fails
if (!$image_created) {
    try {
        require_once __DIR__ . '/../vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'default_font_size' => 12,
            'default_font' => 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        $mpdf->WriteHTML($html);
        $pdf_output = $mpdf->Output('', 'S');

        $temp_pdf_file = tempnam(sys_get_temp_dir(), "cert_pdf") . ".pdf";
        file_put_contents($temp_pdf_file, $pdf_output);

        $convert_path = trim(shell_exec("which convert"));
        if ($convert_path && is_executable($convert_path)) {
            $command_imagick = escapeshellcmd("{$convert_path} -density 300 \"{$temp_pdf_file}\" -quality 90 \"{$output_image_path}\"");
            exec($command_imagick, $output_imagick, $return_var_imagick);

            if ($return_var_imagick === 0 && file_exists($output_image_path) && filesize($output_image_path) > 0) {
                $image_created = true;
            } else {
                error_log("ImageMagick conversion failed.");
            }
        } else {
            error_log("ImageMagick 'convert' tool not found.");
        }

        unlink($temp_pdf_file);
    } catch (Exception $e) {
        error_log("PDF to image error: " . $e->getMessage());
    }
}

unlink($temp_html_file);

if ($image_created) {
    header('Content-Type: image/png');
    header('Content-Disposition: attachment; filename="PSSR_Certificate_' . $certificate['certificate_no'] . '.png"');
    readfile($output_image_path);
    unlink($output_image_path);
} else {
    die("Failed to generate certificate image. Please ensure wkhtmltoimage or ImageMagick is installed and accessible.");
}

exit();
?>