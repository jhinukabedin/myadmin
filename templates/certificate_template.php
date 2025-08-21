<?php
//Certificate Template PDF Export Script
$header_css = '
    <style>
        .header-top.httitle {
            font-family: solaimanlipi, sans-serif;
            
        }
        .candidate-name {
            text-align: center;
            border-botom: 1px dotted #000;
            font-size:18px;
        }

        .footer-note {
            text-align:center; font-size:12px;
        }

        .qrcode {
            display: block;
            margin: 10px auto 0 auto;
            width: 100px; /* ~30mm */
            height: 100px;
        }
    </style>
';



$header = '
    <div class="header-top" style="text-align:center;">
        <div><img src="' . __DIR__ . '/../uploads/bd-gov-logo.png" style="width:80px; height:80px;" /></div> 
        <div style="font-size: 25px;">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</div>
        <div>Government of the People\'s Republic of Bangladesh</div>
        <div>DepartmentDepartment of Shipping <br>www.dos.gov.bd</div>
    </div>';


//footer for the certificate template
// This file is included in the PDF generation script to render the footer content
$footer = '
    <p class="footer-note" style="">
        To verify this certificate please scan the QR code or contact the Director General, Department of Shipping, F-12/C-1, Agargaon,<br>Sher-e-Bangla Nagar, Dhaka-1207, Bangladesh. Tel: +8802223374360, Email: info@dos.gov.bd, verification@dos.gov.bd<br>www.verification-dos-gov-bd.info/search/web/cop.html
    </p>    
    <div style="text-align:center; margin-top:22px;"><img class="qrcode" src="' . __DIR__ . '/../uploads/qrcodes/'.$certificate['qrcode'].'" /></div>
    <p class="app-id" style="text-align:center; font-size:12px;">Application ID : '.$certificate['application_id'].', Prepared by : '.$certificate['full_name'].'<br> (This is computer generated document. No signature is required)</p>';

// Body Content
$html = '
    <div class="" style="text-align:center;">
        <div>বাংলাদেশ মার্চেন্ট শিপিং অধ্যাদেশ ১৯৮৩ এর আওতায় প্রণীত বাংলাদেশ নৌ-বাণিজ্যিক অফিসার ও নাবিক প্রশিক্ষণ, সনদায়ন, নিয়োগ, কর্মঘন্টা এবং ওয়াচকিপিং বিধিমালা ২০১১ এবং এস টি সি ডব্লিউ ১৯৭৮ কনভেনশন (সংশোধিত) এর বিধান মোতাবেক জারীকৃত সনদ
        <br>Certificate was issued under the provisions of Bangladesh Merchant Marine Officers & Rating Training, Certification, Recruitment, Work Hour, and Watchkeeping Rule 2011 under the Bangladesh Merchant Shipping Ordinance 1983 and the STCW Convention 1978 as Amended
        </div>
        <div  style="text-align:right;">
            (সার্টিফিকেট নং ও জারির তারিখ) 050.121332
            <br>
            (Cert. No. & Date of issue) 05-11-2020
        </div>
    </div>
    <div class="name_info">
        <div class="candidate-name">S M MEHEDI HASAN</div>
        <table class="certificate-section">
            <tr>
                <td class="label">Date of Birth</td>
                <td class="value">: 18 June 2001</td>
                <td rowspan="5" style="text-align: right;">
                    <img src=""' . __DIR__ . '/../uploads/photos/'.$certificate['photo'].'"" alt="User Photo" class="photo">
                </td>
            </tr>
            <tr>
                <td class="label">CDC/NCS No</td>
                <td class="value">: T/33918</td>
            </tr>
            <tr>
                <td class="label">Course Duration</td>
                <td class="value">: 30-11--0001 To 30-11--0001</td>
            </tr>
            <tr>
                <td class="label">DoS Number</td>
                <td class="value">: 2020.16.040.0173606</td>
            </tr>
            <tr>
                <td class="label">Institute/Academy</td>
                <td class="value">: International Maritime Training Academy</td>
            </tr>
        </table>
    </div>
    <div>
        <P>Has been found duly qualified and satisfied the condition in accordance with the provisions of Reg. VI/6, Para 4, Section A-VI/6, Para 6 of the above Convention and IMO Model Course 3.26 in SEAFARER WITH DESIGNATED SECURITY DUTIES until 05-08-2025</p>

        <P>উপরে উল্লিখিত রেগুলেশন VI/6, প্যারা ৪, সেকশন A-VI/6, প্যারা ৬ এবং IMO Model Course 3.26 অনুসারে উক্ত প্রার্থী যোগ্যতা অর্জন করিয়াছে। এই সার্টিফিকেট বৈধ ০৫-০৮-২০২৫ পর্যন্ত।</p>
    </div>

    <div class="revalidation">
        <p><strong>Revalidation Date :</strong> 5 August 2030</p>
        <p><strong>Limitations :</strong> None</p>
        <p><strong>সনদ জারির স্থান :</strong> Department of Shipping, Dhaka, Bangladesh</p>
        <p><strong>Certificate issued at :</strong> Department of Shipping, Dhaka, Bangladesh</p>
    </div>
';

