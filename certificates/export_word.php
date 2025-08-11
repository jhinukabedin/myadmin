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

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

$phpWord = new PhpWord();
$section = $phpWord->addSection([
    'marginTop' => 600, 'marginBottom' => 600, 'marginLeft' => 800, 'marginRight' => 800
]);

// Font settings
$fontDefault = ['name' => 'Siyam Rupali', 'size' => 12];
$fontBold = ['name' => 'Siyam Rupali', 'size' => 12, 'bold' => true];
$fontLargeBold = ['name' => 'Siyam Rupali', 'size' => 14, 'bold' => true];
$center = ['alignment' => Jc::CENTER];

// Static + dynamic text rendering
$section->addText("গণপ্রজাতনন্ত্রী বাংলাদেশ সরকার", $fontLargeBold, $center);
$section->addText("Government of the People’s Republic of Bangladesh \nSl. No: " . $certificate['serial_no'], $fontDefault, $center);
$section->addTextBreak(1);

$descText = "বাংলাদেশ মার্চেন্ট শিপিং অধ্যাদেশ ১৯৮৩ এর আওতায় প্রণীত বাংলাদেশ নৌ-বাণিজ্যিক অফিসার ও নাবিক প্রশিক্ষন, সনদায়ন, নিয়োগ, কর্মঘন্টা এবং ওয়াচকিপিং বিধিমালা ২০১১ এবং এস টি সি ডব্লিউ ১৯৭৮ কনভেনশন (সংশোধিত) এর বিধান মোতাবেক জারীকৃত সনদ\n\nThis Certificate issued under the provisions of Bangladesh Merchant Marine Officers & Ratings Training, Certification, Recruitment, Work Hour and Watch keeping Rules 2011 made under the Bangladesh Merchant Shipping Ordinance, 1983 and the STCW Convention 1978 as Amended";
$section->addText($descText, $fontDefault, $center);

$section->addText("প্রফিসিয়েন্সি সনদ             CERTIFICATE OF PROFICIENCY", $fontBold, $center);
$section->addText(strtoupper($certificate['title'] ?? 'PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES'), $fontBold, $center);

$section->addText("সার্টিফিকেট নং ও জারীর তারিখ: " . $certificate['certificate_no'], $fontDefault);
$section->addText("Certificate No. and date of issue: " . date('d-m-Y', strtotime($certificate['issued_at'])), $fontDefault);
$section->addText("গণপ্রজাতনন্ত্রী বাংলাদেশ সরকার এই মর্মে প্রত্যয়ন করিতেছে যে,", $fontDefault, $center);
$section->addText("The Government of the People’s Republic of Bangladesh certifies that", $fontDefault, $center);

$section->addText(strtoupper($certificate['full_name']), $fontLargeBold, $center);
$section->addText("Date & Place of Birth            :    " . $certificate['dob'] . ", " . ($certificate['birth_place'] ?? 'N/A'), $fontDefault);
$section->addText("Passport No                          :     " . $certificate['passport_no'] . "         CDC No.", $fontDefault);
$section->addText("National ID No.                    :     " . $certificate['national_id'], $fontDefault);
$section->addText("Course Duration                    :     From " . $certificate['course_from'] . " to " . $certificate['course_to'], $fontDefault);
$section->addText("Institute/Academy                 :     " . $certificate['institute_name'], $fontDefault);

$section->addTextBreak(1);
$section->addText("Has been found duly qualified and satisfied the condition in accordance with the provisions of Regulation VI/1, Paragraph 1 & 2 and Section A-VI/1, Paragraph 2.1.1.4, of the above Convention and IMO Model Course 1.21 in PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES until " . ($certificate['valid_until'] ?? 'N/A'), $fontDefault);
$section->addText("উপরোক্ত কনভেনশনের বিধি VI/1, অনুচ্ছেদ 1 ও 2, এবং সেকশন A-VI/1, অনুচ্ছেদ 2.1.1.4 এর বিধান এবং আইএমও মডেল কোর্স 1.21 মোতাবেক পারসোনাল সেইফটি এন্ড সোস্যাল রেসপনসিবিলিটিস এ " . ($certificate['valid_until'] ?? 'N/A') . " পর্যন্ত যোগ্য", $fontDefault);
$section->addText("Limitations: None", $fontDefault);

$section->addTextBreak(1);
$section->addText("সনদ জারীর স্থান : নৌ পরিবহন অধিদপ্তর, ঢাকা, বাংলাদেশ ।", $fontDefault);
$section->addText("Certificate Issued at: DEPARTMENT OF SHIPPING, DHAKA, BANGLADESH", $fontDefault);
$section->addText("দাপ্তরিক সীল                       স্বাক্ষর (Signature)", $fontDefault);
$section->addText("Official Seal", $fontDefault);
$section->addText("Chief Examiner", $fontDefault);
$section->addText("Signature of the candidate", $fontDefault);
$section->addText("Application ID: " . $certificate['application_id'], $fontDefault);
$section->addText("Prepared by: " . $certificate['created_by'] . "; Printing Time: " . date('d-m-Y h:i A'), $fontDefault);
$section->addText("Any person finding this document must send it to the Director General, Department of Shipping, 141-143, Motijheel C/A (8th floor), Dhaka-100, Bangladesh. Tel: 80-02-9513305, Fax: 88-02-9587301, Email: info@dos.gov.bd, verification@dos.gov.bd, web: www.dos.gov.bd", $fontDefault);

// Output
/*header("Content-Description: File Transfer");
header('Content-Disposition: attachment; filename="PSSR_Certificate.docx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
$writer = IOFactory::createWriter($phpWord, 'Word2007');
$writer->save("php://output");
exit;*/
header("Content-Description: File Transfer");
header('Content-Disposition: attachment; filename="PSSR_Certificate.docx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

$writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
$writer->save("php://output");
exit;