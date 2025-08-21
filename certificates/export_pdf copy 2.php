<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

require_once __DIR__ . '/../vendor/autoload.php';

// Bengali font setup
$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'] + [
    'solaimanlipi' => [
        'R' => 'SolaimanLipi.ttf',
        'B' => 'SolaimanLipiBold.ttf',
    ]
];

// Create mPDF instance
$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [
        realpath(__DIR__ . '/../templates/fonts')
    ]),
    'fontdata' => $fontData,
    'default_font' => 'solaimanlipi',
    'margin_top' => 30,
    'margin_bottom' => 20,
    'margin_left' => 15,
    'margin_right' => 15
]);

$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;

// Optional: Header & Footer
$mpdf->SetHTMLHeader('
    
    <div class="header-top" style="text-align:center;">
        <div><img src="' . __DIR__ . '/../uploads/bd-gov-logo.png" style="width:100px; height:auto; float:center;" /></div> 
        <div>গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</div>
        <div>Government of the People\'s Republic of Bangladesh</div>
    </div>
');
$mpdf->SetHTMLFooter('
    <div style="text-align:center; font-size:12px;">
        Page {PAGENO} of {nbpg}
    </div>
');

// Load the template
ob_start();
include __DIR__ . '/../templates/certificate_template.php';
$html = ob_get_clean();

// Add CSS to enforce font
$css = "
    body, .bangla { font-family: solaimanlipi, sans-serif; }
";
$mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);

$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
$mpdf->Output('certificate.pdf', 'I');
