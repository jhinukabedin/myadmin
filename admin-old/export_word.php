<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../vendor/autoload.php";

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

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Converter;

try {
    // Create new PHPWord instance
    $phpWord = new PhpWord();
    
    // Set document properties
    $properties = $phpWord->getDocInfo();
    $properties->setCreator('Certificate Generator System');
    $properties->setTitle('PSSR Certificate');
    $properties->setDescription('Personal Safety and Social Responsibilities Certificate');
    
    // Add section
    $section = $phpWord->addSection([
        'marginLeft' => Converter::cmToTwip(1),
        'marginRight' => Converter::cmToTwip(1),
        'marginTop' => Converter::cmToTwip(1),
        'marginBottom' => Converter::cmToTwip(1)
    ]);
    
    // Header with logo and serial number
    $header = $section->addHeader();
    $headerTable = $header->addTable();
    $headerTable->addRow();
    $headerTable->addCell(8000)->addText('', ['size' => 12]);
    $headerTable->addCell(4000)->addText('Sl. No: ' . str_pad($certificate['id'], 8, '0', STR_PAD_LEFT), ['size' => 12, 'bold' => true], ['alignment' => 'right']);
    
    // Title section
    $section->addText('গণপ্রজাতন্ত্রী বাংলাদেশ সরকার', ['size' => 16, 'bold' => true], ['alignment' => 'center']);
    $section->addText('Government of the People\'s Republic of Bangladesh', ['size' => 14, 'bold' => true], ['alignment' => 'center']);
    
    $section->addTextBreak(1);
    
    // Legal text
    $legalText = 'বাংলাদেশ মার্চেন্ট শিপিং অর্ডিন্যান্স ১৯৮৩ এর আওতায় প্রণীত বাংলাদেশ নৌ-বাণিজ্যিক অফিসার ও নাবিক প্রশিক্ষণ, সনদপত্র, কর্মনিয়োগ এবং ওয়াচকিপিং বিধিমালা ২০১১ এবং এস টি সি ডব্লিউ কনভেনশন ১৯৭৮ কর্তৃক (সংশোধিত) এর বিধান অনুযায়ী প্রদত্ত সনদ';
    $section->addText($legalText, ['size' => 10], ['alignment' => 'center']);
    
    $section->addTextBreak(1);
    
    $englishLegalText = 'Certificate issued under the provisions of Bangladesh Merchant Marine Officers & Ratings Training, Certification, Recruitment, Work Hour and Watch keeping Rules 2011 made under the Bangladesh Merchant Shipping Ordinance, 1983 and the STCW Convention 1978 as Amended';
    $section->addText($englishLegalText, ['size' => 10], ['alignment' => 'center']);
    
    $section->addTextBreak(2);
    
    // Main title
    $section->addText('প্রতিসিয়েশর সনদ', ['size' => 18, 'bold' => true], ['alignment' => 'center']);
    $section->addText('CERTIFICATE OF PROFICIENCY', ['size' => 16, 'bold' => true], ['alignment' => 'center']);
    $section->addText('PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES', ['size' => 14, 'bold' => true, 'underline' => 'single'], ['alignment' => 'center']);
    
    $section->addTextBreak(2);
    
    // Certificate number and date
    $certInfo = 'সার্টিফিকেট নং ও জারীর তারিখ: ' . htmlspecialchars($certificate['certificate_no']) . "\n";
    $certInfo .= 'Certificate No. and date of issue: ' . date('d-m-Y', strtotime($certificate['date_of_issue']));
    $section->addText($certInfo, ['size' => 11], ['alignment' => 'right']);
    
    $section->addTextBreak(1);
    
    // Certification text
    $section->addText('গণপ্রজাতন্ত্রী বাংলাদেশ সরকার এই মর্মে প্রত্যয়ন করিতেছে যে,', ['size' => 11], ['alignment' => 'center']);
    $section->addText('The Government of the People\'s Republic of Bangladesh certifies that', ['size' => 11], ['alignment' => 'center']);
    
    $section->addTextBreak(1);
    
    // Name
    $section->addText(strtoupper(htmlspecialchars($certificate['full_name'])), ['size' => 18, 'bold' => true, 'underline' => 'single'], ['alignment' => 'center']);
    
    $section->addTextBreak(1);
    
    // Details table
    $table = $section->addTable(['borderSize' => 0, 'cellMargin' => 50]);
    
    $table->addRow();
    $table->addCell(3000)->addText('Date & Place of Birth', ['size' => 11, 'bold' => true]);
    $table->addCell(500)->addText(':', ['size' => 11], ['alignment' => 'center']);
    $table->addCell(8500)->addText(date('d-m-Y', strtotime($certificate['dob'])), ['size' => 11]);
    
    $table->addRow();
    $table->addCell(3000)->addText('Passport No', ['size' => 11, 'bold' => true]);
    $table->addCell(500)->addText(':', ['size' => 11], ['alignment' => 'center']);
    $table->addCell(8500)->addText(htmlspecialchars($certificate['passport_no']) . '     CDC No. ________________', ['size' => 11]);
    
    $table->addRow();
    $table->addCell(3000)->addText('National ID No.', ['size' => 11, 'bold' => true]);
    $table->addCell(500)->addText(':', ['size' => 11], ['alignment' => 'center']);
    $table->addCell(8500)->addText('________________', ['size' => 11]);
    
    $table->addRow();
    $table->addCell(3000)->addText('Course Duration', ['size' => 11, 'bold' => true]);
    $table->addCell(500)->addText(':', ['size' => 11], ['alignment' => 'center']);
    $table->addCell(8500)->addText('From ' . date('d-m-Y', strtotime($certificate['course_duration_from'])) . ' to ' . date('d-m-Y', strtotime($certificate['course_duration_to'])), ['size' => 11]);
    
    $table->addRow();
    $table->addCell(3000)->addText('Institute/Academy', ['size' => 11, 'bold' => true]);
    $table->addCell(500)->addText(':', ['size' => 11], ['alignment' => 'center']);
    $table->addCell(8500)->addText(htmlspecialchars($certificate['institute_name']), ['size' => 11]);
    
    $section->addTextBreak(2);
    
    // Course information
    $courseInfo = 'Has been found duly qualified and satisfied the condition in accordance with the provisions of Regulation VI/1, Paragraph 1 & 2 and Section A-VI/1, Paragraph 2.1.1.4, of the above Convention and IMO Model Course 1.21 on PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES valid till ' . date('d-m-Y', strtotime($certificate['valid_till']));
    $section->addText($courseInfo, ['size' => 11], ['alignment' => 'justify']);
    
    $section->addTextBreak(1);
    
    $bengaliCourseInfo = 'উপরোক্ত কনভেনশনের বিধান VI/1, অনুচ্ছেদ ১ ও ২, এবং সেকশন A-VI/1, অনুচ্ছেদ ২.১.১.৪ এর বিধান এবং আইএমও মডেল কোর্স ১.২১ (পারসোনাল সেফটি এন্ড সোশ্যাল রেসপনসিবিলিটিজ) এ ' . date('d-m-Y', strtotime($certificate['valid_till'])) . ' পর্যন্ত বৈধ।';
    $section->addText($bengaliCourseInfo, ['size' => 11], ['alignment' => 'justify']);
    
    $section->addTextBreak(1);
    
    $section->addText('Limitations: None', ['size' => 11]);
    $section->addText('সনদ জারীর স্থান: নৌ পরিবহন অধিদপ্তর, ঢাকা, বাংলাদেশ।', ['size' => 11]);
    $section->addText('Certificate Issued at: DEPARTMENT OF SHIPPING, DHAKA, BANGLADESH', ['size' => 11]);
    
    $section->addTextBreak(3);
    
    // Signatures
    $signatureTable = $section->addTable(['borderSize' => 0]);
    $signatureTable->addRow();
    $signatureTable->addCell(4000)->addText('সরকারী সীল' . "\n" . 'Official Seal', ['size' => 10]);
    $signatureTable->addCell(4000)->addText('');
    $signatureTable->addCell(4000)->addText('স্বাক্ষর (Signature)' . "\n\n\n" . '________________________________' . "\n\n" . 'নাম (Name) ________________________________' . "\n\n" . 'প্রধান পরীক্ষক' . "\n" . 'Chief Examiner', ['size' => 10], ['alignment' => 'center']);
    
    $section->addTextBreak(2);
    $section->addText('Signature of the candidate', ['size' => 11, 'bold' => true]);
    
    $section->addTextBreak(2);
    
    // Footer information
    $footerInfo = 'Application ID: ' . htmlspecialchars($certificate['application_id']) . "\n";
    $footerInfo .= 'Prepared by: ' . htmlspecialchars($certificate['prepared_by']) . '; Printing Time: ' . date('d-m-Y H:i A') . "\n\n";
    $footerInfo .= 'Any person finding this document must send it to the Director General, Department of Shipping, 141-143, Motijheel C/A (8th floor), Dhaka-100, Bangladesh. Tel: 80-02-9513305, Fax: 88-02-9587301,' . "\n";
    $footerInfo .= 'Email: info@dos.gov.bd, verification@dos.gov.bd, web: www.dos.gov.bd';
    
    $section->addText($footerInfo, ['size' => 9], ['alignment' => 'center']);
    
    // Create export directory if it doesn't exist
    $export_dir = "../export/";
    if (!file_exists($export_dir)) {
        mkdir($export_dir, 0755, true);
    }
    
    // Generate filename
    $filename = "certificate_" . $certificate['id'] . "_" . date('Y-m-d_H-i-s') . ".docx";
    $filepath = $export_dir . $filename;
    
    // Save Word document
    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save($filepath);
    
    // Download the file
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    
    // Clean up - delete the file after download
    unlink($filepath);
    
} catch (Exception $e) {
    echo "Error generating Word document: " . $e->getMessage();
}
?>

