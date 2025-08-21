<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";
require_once "../templates/certificate_template.php";

check_login();

// Ensure Composer's autoload file is included
require_once __DIR__ . '/vendor/autoload.php';

// Bengali font setup - SolaimanLipi & Kalpurush
$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'] + [
    'solaimanlipi' => [
        'R' => 'SolaimanLipi.ttf',
        'B' => 'SolaimanLipi.ttf',
    ],
    'kalpurush' => [
        'R' => 'Bangla.ttf',
        'B' => 'Bangla.ttf',
    ]
];

$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [
        __DIR__ . '/fonts', // এখানে আপনার ফন্ট ফোল্ডারের পাথ দিন
    ]),
    'fontdata' => $fontData,
    'default_font' => 'solaimanlipi',
    'margin_top' => 30 // হেডারের জায়গা
]);

// Language & font auto detection
$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;

// বাংলা কন্টেন্ট
$html = '
<style>
body { font-family: solaimanlipi; }
</style>
<h1>বাংলা হেডার</h1>
<p>এটি একটি বাংলা টেক্সট।</p>
';

$mpdf->WriteHTML($html);
$mpdf->Output();
$mpdf = new Mpdf([
    'fontDir' => array_merge($fontDirs, [__DIR__ . '/../templates/fonts']),
    'fontdata' => $fontData, // Ensure the fonts exist in the specified directory
    'margin_top' => 30,
    'margin_bottom' => 15,
    'margin_left' => 15,
    'margin_right' => 15,
]);