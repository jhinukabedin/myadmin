<?php
require_once __DIR__ . '/../vendor/autoload.php'; // mPDF autoload
//require_once __DIR__ . '/../vendor/mpdf/mpdf/ttfonts/SolaimanLipi.ttf'; // mPDF autoload

// // Bengali font setup - SolaimanLipi
// $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
// $fontDirs = $defaultConfig['fontDir'];

// $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
// $fontData = $defaultFontConfig['fontdata'] + [
//     'solaimanlipi' => [
//         'R' => 'SolaimanLipi.ttf', // Regular
//         'B' => 'SolaimanLipi.ttf', // Bold same
//     ],
//     'kalpurush' => [
//         'R' => 'Bangla.ttf', // Regular
//         'B' => 'Bangla.ttf', // Bold same
//     ]
// ];



// Bengali font setup - SolaimanLipi & Kalpurush
// $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
// $fontDirs = $defaultConfig['fontDir'];

// $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
// $fontData = $defaultFontConfig['fontdata'] + [
//     'solaimanlipi' => [
//         'R' => 'SolaimanLipi.ttf',
//         'B' => 'SolaimanLipi.ttf',
//     ],
//     'kalpurush' => [
//         'R' => 'Bangla.ttf',
//         'B' => 'Bangla.ttf',
//     ]
// ];
$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'solaimanlipi'
]);

$mpdf->AddFontDirectory(__DIR__ . '/fonts');

$mpdf->fontdata['solaimanlipi'] = [
    'R' => 'SolaimanLipi.ttf',    // Regular
    'B' => 'SolaimanLipi.ttf',    // Bold (same file হলে একই দিন)
];

$mpdf->SetFont('solaimanlipi', '', 14);




// $mpdf = new \Mpdf\Mpdf([
//     'mode' => 'utf-8',
//     'format' => 'A4',
//     'fontDir' => array_merge($fontDirs, [__DIR__ . '/fonts']),
//     'fontdata' => $fontData,
//     'default_font' => 'solaimanlipi',
//     'margin_left' => 15,
//     'margin_right' => 15,
//     'margin_top' => 55,
//     'margin_bottom' => 15
// ]);

// Language & font auto detection
$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;


// Placeholder images
$logo   = '/uploads/bd-gov-logo.png';
$photo  = '/uploads/photos/photo_6896c670c1271.jpg';
$qrcode = '/uploads/qrcode.jpg';

// Example data
$name       = "S M MEHEDI HASAN";
$dob        = "18 June 2001";
$cdc        = "T/33918";
$institute  = "International Maritime Training Academy";
$reval_date = "21 April 2030";
$app_id     = "1234567890";
$prepared   = "Rupa Das";

$html = '
<style>
    body { font-family: cambria, ; color: #000; }
    .header { text-align: center; }
    .logo { width: 90px; height: auto; }
    .gov-title { font-size: 16px; font-weight: bold; font-family: kalpurush; margin-top: 4px; }
    .dept { font-size: 12px; margin-top: 2px; }
    .cert-title { text-align: center; margin-top: 12px; font-size: 20px; font-family: solaimanLipi; font-weight: bold; }
    .divider { border-top: 1px dotted #999; margin: 10px 0 15px 0; }
    .row { display: flex; width: 100%; }
    .left { flex: 1; padding-right: 10px; }
    .right { width: 130px; text-align: center; }
    .photo { width: 100px; height: 120px; object-fit: cover; border: 1px solid #000; padding: 3px; }
    .field { margin-bottom: 6px; font-size: 12px; }
    .label { font-weight: bold; display:inline-block; width: 140px; }
    .qr { width: 90px; margin-top: 8px; }
    .footer-note { text-align:center; font-size: 10px; color:#555; margin-top: 18px; }
    .app-id { font-size: 9px; text-align:center; margin-top: 6px; color:#333; }
</style>



<div class="cert-title">প্রশিক্ষণ সনদ<br><span style="font-size:14px;">CERTIFICATE OF PROFICIENCY</span></div>

<div class="divider"></div>

<div class="row">
    <div class="left">
        <div style="text-align:center; font-weight:bold; font-size:15px; margin-bottom:8px;">
            The Government of the People\'s Republic of Bangladesh certifies that,
        </div>
        <div style="text-align:center; font-weight:bold; font-size:16px; margin-bottom:8px;">
            ' . htmlspecialchars($name) . '
        </div>

        <div class="field"><span class="label">Date of Birth :</span> ' . htmlspecialchars($dob) . '</div>
        <div class="field"><span class="label">CDC/NCS No :</span> ' . htmlspecialchars($cdc) . '</div>
        <div class="field"><span class="label">Institute/Academy :</span> ' . htmlspecialchars($institute) . '</div>

        <p style="margin-top:10px; font-size:12px;">
            Has been found duly qualified and satisfied the condition in accordance with the provisions of Flog VVS, Para 4, Section AVI/6, Para 6...
        </p>

        <div style="margin-top:16px;">Revalidation Date : <strong>'.$reval_date.'</strong></div>
        <div style="margin-top:6px;">Limitations : None</div>
    </div>

    <div class="right">
        <img class="photo" src="'.$photo.'" />
    </div>
</div>


';

$footer = '
    <p class="footer-note">
        To verify this certificate please scan the QR code or contact the Director General, Department of Shipping, F-12/C-1, Agargaon,<br>Sher-e-Bangla Nagar, Dhaka-1207, Bangladesh. Tel: +8802223374360, Email: info@dos.gov.bd, verification@dos.gov.bd<br>www.verification-dos-gov-bd.info/search/web/cop.html
    </p>    
    <div style="text-align:center; margin-top:22px;"><img class="qr" src="'.$qrcode.'" /></div>
    <p class="app-id">Application ID : '.$app_id.', Prepared by : '.$prepared.'<br> (This is computer generated document. No signature is required)</p>';


//$mpdf->SetHTMLHeader($header);    
$mpdf->SetHTMLHeader('<div class="header">
        <img class="logo" src="'.$logo.'" />
        <div class="gov-title">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</div>
        <div class="dept">Department of Shipping<br>www.dos.gov.bd</div>
    </div>');

$mpdf->WriteHTML($html);

$mpdf->SetHTMLFooter($footer);
// Output PDF
$mpdf->Output();
