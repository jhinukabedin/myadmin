<?php
function generate_certificate_html($certificate_data) {
    $html = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Certificate</title>
        <style>
            @page {
                size: A4 portrait;
                margin: 0;
            }
            
            body {
                font-family: "Times New Roman", serif;
                margin: 0;
                padding: 20px;
                background: white;
                position: relative;
                width: 210mm;
                height: 297mm;
                box-sizing: border-box;
            }
            
            .watermark {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 72px;
                color: rgba(0, 128, 0, 0.1);
                font-weight: bold;
                z-index: 1;
                white-space: nowrap;
            }
            
            .certificate-content {
                position: relative;
                z-index: 2;
                height: 100%;
            }
            
            .header {
                text-align: center;
                margin-bottom: 20px;
                position: relative;
            }
            
            .logo {
                width: 80px;
                height: 80px;
                margin: 0 auto 10px;
            }
            
            .serial-number {
                position: absolute;
                top: 0;
                right: 0;
                font-size: 14px;
                font-weight: bold;
            }
            
            .photo {
                position: absolute;
                top: 100px;
                right: 0;
                width: 120px;
                height: 150px;
                border: 2px solid #000;
            }
            
            .title-bengali {
                font-size: 18px;
                font-weight: bold;
                margin: 5px 0;
            }
            
            .title-english {
                font-size: 16px;
                margin: 5px 0;
            }
            
            .legal-text {
                font-size: 11px;
                text-align: center;
                margin: 20px 0;
                line-height: 1.4;
            }
            
            .main-title {
                text-align: center;
                margin: 30px 0;
            }
            
            .main-title-bengali {
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 5px;
            }
            
            .main-title-english {
                font-size: 18px;
                font-weight: bold;
                margin-bottom: 5px;
            }
            
            .subtitle {
                font-size: 16px;
                font-weight: bold;
                text-decoration: underline;
            }
            
            .certificate-info {
                margin: 30px 0;
                font-size: 12px;
            }
            
            .cert-number {
                text-align: right;
                margin-bottom: 20px;
            }
            
            .certification-text {
                text-align: center;
                margin: 20px 0;
                font-size: 12px;
            }
            
            .name {
                text-align: center;
                font-size: 20px;
                font-weight: bold;
                margin: 20px 0;
                text-decoration: underline;
            }
            
            .details-table {
                width: 100%;
                margin: 20px 0;
                font-size: 12px;
            }
            
            .details-table td {
                padding: 5px 0;
                vertical-align: top;
            }
            
            .details-table .label {
                width: 150px;
                font-weight: bold;
            }
            
            .details-table .colon {
                width: 20px;
                text-align: center;
            }
            
            .course-info {
                margin: 20px 0;
                font-size: 12px;
                text-align: justify;
                line-height: 1.4;
            }
            
            .footer {
                position: absolute;
                bottom: 50px;
                width: calc(100% - 40px);
            }
            
            .footer-info {
                font-size: 10px;
                text-align: center;
                margin-bottom: 20px;
            }
            
            .signatures {
                display: flex;
                justify-content: space-between;
                margin-top: 40px;
            }
            
            .signature-section {
                text-align: center;
                width: 200px;
            }
            
            .signature-line {
                border-bottom: 1px solid #000;
                height: 50px;
                margin-bottom: 5px;
            }
            
            .signature-label {
                font-size: 11px;
                font-weight: bold;
            }
            
            .application-info {
                font-size: 10px;
                text-align: center;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="watermark">DEPARTMENT OF SHIPPING</div>
        
        <div class="certificate-content">
            <div class="header">
                <div class="serial-number">Sl. No: ' . str_pad($certificate_data['id'], 8, '0', STR_PAD_LEFT) . '</div>
                
                <div class="logo">
                    <svg width="80" height="80" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="45" fill="#006600" stroke="#000" stroke-width="2"/>
                        <circle cx="50" cy="50" r="35" fill="#FF0000"/>
                        <polygon points="50,20 60,40 40,40" fill="#FFD700"/>
                        <text x="50" y="75" text-anchor="middle" font-size="8" fill="white">বাংলাদেশ</text>
                    </svg>
                </div>
                
                <div class="photo">
                    <img src="../uploads/' . htmlspecialchars($certificate_data['photo']) . '" 
                         style="width: 100%; height: 100%; object-fit: cover;" alt="Photo">
                </div>
                
                <div class="title-bengali">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</div>
                <div class="title-english">Government of the People\'s Republic of Bangladesh</div>
            </div>
            
            <div class="legal-text">
                বাংলাদেশ মার্চেন্ট শিপিং অর্ডিন্যান্স ১৯৮৩ এর আওতায় প্রণীত বাংলাদেশ নৌ-বাণিজ্যিক অফিসার ও নাবিক প্রশিক্ষণ, সনদপত্র, 
                কর্মনিয়োগ এবং ওয়াচকিপিং বিধিমালা ২০১১ এবং এস টি সি ডব্লিউ কনভেনশন ১৯৭৮ কর্তৃক (সংশোধিত) এর বিধান অনুযায়ী প্রদত্ত সনদ<br>
                Certificate issued under the provisions of Bangladesh Merchant Marine Officers & Ratings Training, 
                Certification, Recruitment, Work Hour and Watch keeping Rules 2011 made under<br>
                the Bangladesh Merchant Shipping Ordinance, 1983 and the STCW Convention 1978 as Amended
            </div>
            
            <div class="main-title">
                <div class="main-title-bengali">প্রতিসিয়েশর সনদ</div>
                <div class="main-title-english">CERTIFICATE OF PROFICIENCY</div>
                <div class="subtitle">PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES</div>
            </div>
            
            <div class="certificate-info">
                <div class="cert-number">
                    সার্টিফিকেট নং ও জারীর তারিখ: ' . htmlspecialchars($certificate_data['certificate_no']) . '<br>
                    Certificate No. and date of issue: ' . date('d-m-Y', strtotime($certificate_data['date_of_issue'])) . '
                </div>
                
                <div class="certification-text">
                    গণপ্রজাতন্ত্রী বাংলাদেশ সরকার এই মর্মে প্রত্যয়ন করিতেছে যে,<br>
                    The Government of the People\'s Republic of Bangladesh certifies that
                </div>
                
                <div class="name">' . strtoupper(htmlspecialchars($certificate_data['full_name'])) . '</div>
                
                <table class="details-table">
                    <tr>
                        <td class="label">Date & Place of Birth</td>
                        <td class="colon">:</td>
                        <td>' . date('d-m-Y', strtotime($certificate_data['dob'])) . '</td>
                    </tr>
                    <tr>
                        <td class="label">Passport No</td>
                        <td class="colon">:</td>
                        <td>' . htmlspecialchars($certificate_data['passport_no']) . ' &nbsp;&nbsp;&nbsp; CDC No. ________________</td>
                    </tr>
                    <tr>
                        <td class="label">National ID No.</td>
                        <td class="colon">:</td>
                        <td>________________</td>
                    </tr>
                    <tr>
                        <td class="label">Course Duration</td>
                        <td class="colon">:</td>
                        <td>From ' . date('d-m-Y', strtotime($certificate_data['course_duration_from'])) . ' to ' . date('d-m-Y', strtotime($certificate_data['course_duration_to'])) . '</td>
                    </tr>
                    <tr>
                        <td class="label">Institute/Academy</td>
                        <td class="colon">:</td>
                        <td>' . htmlspecialchars($certificate_data['institute_name']) . '</td>
                    </tr>
                </table>
                
                <div class="course-info">
                    Has been found duly qualified and satisfied the condition in accordance with the provisions of Regulation 
                    VI/1, Paragraph 1 & 2 and Section A-VI/1, Paragraph 2.1.1.4, of the above Convention and IMO Model Course 
                    1.21 on PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES valid till ' . date('d-m-Y', strtotime($certificate_data['valid_till'])) . '<br><br>
                    
                    উপরোক্ত কনভেনশনের বিধান VI/1, অনুচ্ছেদ ১ ও ২, এবং সেকশন A-VI/1, অনুচ্ছেদ ২.১.১.৪ এর বিধান এবং আইএমও 
                    মডেল কোর্স ১.২১ (পারসোনাল সেফটি এন্ড সোশ্যাল রেসপনসিবিলিটিজ) এ ' . date('d-m-Y', strtotime($certificate_data['valid_till'])) . ' পর্যন্ত বৈধ।<br><br>
                    
                    Limitations: None<br>
                    সনদ জারীর স্থান: নৌ পরিবহন অধিদপ্তর, ঢাকা, বাংলাদেশ।<br>
                    Certificate Issued at: DEPARTMENT OF SHIPPING, DHAKA, BANGLADESH
                </div>
            </div>
            
            <div class="footer">
                <div class="signatures">
                    <div class="signature-section">
                        <div style="text-align: left;">
                            সরকারী সীল<br>
                            Official Seal
                        </div>
                    </div>
                    
                    <div class="signature-section">
                        <div class="signature-line"></div>
                        <div class="signature-label">
                            স্বাক্ষর (Signature)<br><br>
                            নাম (Name) ________________________________<br><br>
                            প্রধান পরীক্ষক<br>
                            Chief Examiner
                        </div>
                    </div>
                </div>
                
                <div style="text-align: left; margin-top: 20px; font-size: 11px;">
                    <strong>Signature of the candidate</strong>
                </div>
                
                <div class="application-info">
                    Application ID: ' . htmlspecialchars($certificate_data['application_id']) . '<br>
                    Prepared by: ' . htmlspecialchars($certificate_data['prepared_by']) . '; Printing Time: ' . date('d-m-Y H:i A') . '<br><br>
                    
                    Any person finding this document must send it to the Director General, Department of Shipping, 141-143, 
                    Motijheel C/A (8th floor), Dhaka-100, Bangladesh. Tel: 80-02-9513305, Fax: 88-02-9587301,<br>
                    Email: info@dos.gov.bd, verification@dos.gov.bd, web: www.dos.gov.bd
                </div>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}
?>

