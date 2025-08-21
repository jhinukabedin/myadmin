<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once __DIR__ . '/../vendor/autoload.php';

$certificates = [];

if (!empty($_GET["id"]) && is_numeric($_GET["id"])) {
    // সার্টিফিকেট আইডি দিয়ে খোঁজা
    $cert_id = (int) $_GET["id"];
    $stmt = $pdo->prepare("SELECT c.*, u.full_name, u.passport_number, u.rank, u.nationality, u.photo
                           FROM certificates c
                           LEFT JOIN users u ON c.user_id = u.id
                           WHERE c.id = :cert_id");
    $stmt->execute(['cert_id' => $cert_id]);
    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
elseif (!empty($_GET["user_id"]) && is_numeric($_GET["user_id"])) {
    // ইউজার আইডি দিয়ে সব সার্টিফিকেট খোঁজা
    $user_id = (int) $_GET["user_id"];
    $stmt = $pdo->prepare("SELECT c.*, u.full_name, u.passport_number, u.rank, u.nationality 
                           FROM certificates c
                           LEFT JOIN users u ON c.user_id = u.id
                           WHERE u.id = :user_id
                           ORDER BY c.id ASC");
    $stmt->execute(['user_id' => $user_id]);
    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
else {
    die("Invalid request.");
}

if (empty($certificates)) {
    die("No certificates found.");
}

// mPDF সেটআপ
$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'] + [
    'solaimanlipi' => [
        'R' => 'SolaimanLipi.ttf',
        'B' => 'SolaimanLipiBold.ttf',
    ]
];

$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [realpath(__DIR__ . '/../templates/fonts')]),
    'fontdata' => $fontData,
    'default_font' => 'solaimanlipi',
    'margin_top' => 60,
    'margin_bottom' => 30,
    'margin_left' => 15,
    'margin_right' => 15
]);

$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;

$qrcode = __DIR__ . '/../uploads/qrcode.png';
$prepared = "Admin User";

// PDF জেনারেশন — প্রতিটি সার্টিফিকেট আলাদা পেজে
foreach ($certificates as $index => $certificate) {
    ob_start();
    include __DIR__ . '/../templates/certificate_template.php';
    ob_end_clean();

    $mpdf->WriteHTML($header_css, \Mpdf\HTMLParserMode::HEADER_CSS);
    $mpdf->SetHTMLHeader($header);
    $mpdf->SetHTMLFooter($footer);

    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

    if ($index < count($certificates) - 1) {
        $mpdf->AddPage();
    }
}

$mpdf->Output('certificates.pdf', 'I');
