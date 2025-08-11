<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

$certificate_id = $_GET['id'] ?? 0;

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

// Initialize PHPWord
require_once "../vendor/autoload.php";

$phpWord = new \PhpOffice\PhpWord\PhpWord();

// Set document properties
$properties = $phpWord->getDocInfo();
$properties->setCreator('Bangladesh Marine Academy');
$properties->setCompany('Bangladesh Marine Academy');
$properties->setTitle('PSSR Certificate - ' . $certificate['full_name']);
$properties->setDescription('Personal Safety and Social Responsibilities Certificate');
$properties->setCategory('Certificate');
$properties->setLastModifiedBy('Certificate Management System');
$properties->setCreated(time());
$properties->setModified(time());
$properties->setSubject('PSSR Certificate');
$properties->setKeywords('PSSR, Certificate, Bangladesh Marine Academy, STCW');

// Create section
$section = $phpWord->addSection([
    'marginLeft' => 1134,    // 2cm in twips
    'marginRight' => 1134,   // 2cm in twips
    'marginTop' => 1134,     // 2cm in twips
    'marginBottom' => 1134,  // 2cm in twips
]);

// Define styles
$phpWord->addFontStyle('titleStyle', [
    'name' => 'Times New Roman',
    'size' => 16,
    'bold' => true
]);

$phpWord->addFontStyle('headerStyle', [
    'name' => 'Times New Roman',
    'size' => 14,
    'bold' => true
]);

$phpWord->addFontStyle('normalStyle', [
    'name' => 'Times New Roman',
    'size' => 12
]);

$phpWord->addFontStyle('boldStyle', [
    'name' => 'Times New Roman',
    'size' => 12,
    'bold' => true
]);

$phpWord->addParagraphStyle('centerStyle', [
    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
    'spaceAfter' => 200
]);

$phpWord->addParagraphStyle('normalPara', [
    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
    'spaceAfter' => 120
]);

// Add border around document
$section->addTextBreak();

// Header
$section->addText('গণপ্রজাতন্ত্রী বাংলাদেশ সরকার', 'headerStyle', 'centerStyle');
$section->addText('GOVERNMENT OF THE PEOPLE\'S REPUBLIC OF BANGLADESH', 'headerStyle', 'centerStyle');
$section->addText('নৌপরিবহন মন্ত্রণালয়', 'headerStyle', 'centerStyle');
$section->addText('MINISTRY OF SHIPPING', 'normalStyle', 'centerStyle');
$section->addText('বাংলাদেশ মেরিন একাডেমি', 'headerStyle', 'centerStyle');
$section->addText('BANGLADESH MARINE ACADEMY', 'normalStyle', 'centerStyle');

$section->addTextBreak(2);

// Certificate title
$section->addText('CERTIFICATE OF PROFICIENCY', 'titleStyle', 'centerStyle');
$section->addText('Personal Safety and Social Responsibilities (PSSR)', 'headerStyle', 'centerStyle');

$section->addTextBreak(2);

// Certificate content
$section->addText('This is to certify that ' . $certificate['full_name'], 'normalStyle', 'normalPara');
$section->addText('Date of Birth: ' . date('d F Y', strtotime($certificate['dob'])), 'normalStyle', 'normalPara');

if (!empty($certificate['passport_no'])) {
    $section->addText('Passport No: ' . $certificate['passport_no'], 'normalStyle', 'normalPara');
}

$section->addText('has successfully completed the course of instruction in', 'normalStyle', 'normalPara');
$section->addText('Personal Safety and Social Responsibilities (PSSR)', 'boldStyle', 'centerStyle');
$section->addText('in accordance with Section A-VI/1 of the STCW Code', 'normalStyle', 'normalPara');

$section->addTextBreak();

// Course details
$section->addText('COURSE DETAILS:', 'boldStyle', 'normalPara');
$section->addText('Duration: ' . date('d F Y', strtotime($certificate['course_duration_from'])) . ' to ' . date('d F Y', strtotime($certificate['course_duration_to'])), 'normalStyle', 'normalPara');
$section->addText('Institute: ' . $certificate['institute_name'], 'normalStyle', 'normalPara');
$section->addText('Certificate No: ' . $certificate['certificate_no'], 'normalStyle', 'normalPara');
$section->addText('Date of Issue: ' . date('d F Y', strtotime($certificate['date_of_issue'])), 'normalStyle', 'normalPara');
$section->addText('Valid Till: ' . date('d F Y', strtotime($certificate['valid_till'])), 'normalStyle', 'normalPara');
$section->addText('Application ID: ' . $certificate['application_id'], 'normalStyle', 'normalPara');

if (!empty($certificate['cdc_no'])) {
    $section->addText('CDC No: ' . $certificate['cdc_no'], 'normalStyle', 'normalPara');
}

$section->addTextBreak(3);

// Footer
$table = $section->addTable();
$table->addRow();
$cell1 = $table->addCell(4000);
$cell1->addText('Prepared by:', 'boldStyle');
$cell1->addText($certificate['prepared_by'], 'normalStyle');
$cell1->addTextBreak();
$cell1->addText('Date: ' . date('d F Y'), 'normalStyle');

$cell2 = $table->addCell(4000);
$cell2->addText('Principal', 'boldStyle', 'centerStyle');
$cell2->addText('Bangladesh Marine Academy', 'normalStyle', 'centerStyle');

// Generate filename
$filename = 'PSSR_Certificate_' . $certificate['certificate_no'] . '_' . date('Y-m-d') . '.docx';
$filename = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename);

// Save and download
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
$objWriter->save('php://output');
exit();
?>

