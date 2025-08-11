<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../templates/certificate_template.php";

check_login();

$certificate_id = $_GET["id"] ?? 0;
$signed = $_GET["signed"] ?? false;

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

// Fetch signatures if signed PDF requested
$signatures = [];
if ($signed) {
    $stmt = $pdo->query("SELECT * FROM signatures ORDER BY type");
    $signatures = $stmt->fetchAll();
}

// Generate HTML content
$html = generate_pssr_certificate($certificate, $certificate, $signatures);

require_once __DIR__ . 
    '/../vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'orientation' => 'P',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 15,
    'margin_bottom' => 15,
    'margin_header' => 0,
    'margin_footer' => 0,
    'default_font_size' => 12,
    'default_font' => 'dejavusans',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
]);

// Add Bengali font support
$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;

// Set document properties
$mpdf->SetTitle('PSSR Certificate - ' . $certificate['full_name']);
$mpdf->SetAuthor('Bangladesh Marine Academy');
$mpdf->SetSubject('Personal Safety and Social Responsibilities Certificate');
$mpdf->SetKeywords('PSSR, Certificate, Bangladesh Marine Academy, STCW');

// Write HTML to PDF
$mpdf->WriteHTML($html);

// Generate filename
$filename = 'PSSR_Certificate_' . $certificate['certificate_no'] . '_' . date('Y-m-d');
if ($signed) {
    $filename .= '_Signed';
}
$filename .= '.pdf';

// Clean filename
$filename = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename);

// Output PDF
$mpdf->Output($filename, 'D'); // 'D' for download
exit();
?>

