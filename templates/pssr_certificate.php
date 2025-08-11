<?php
function generate_pssr_certificate($certificate_data, $user_data, $signatures = []) {
    $html = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSSR Certificate</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        
        body {
            font-family: "Times New Roman", serif;
            margin: 0;
            padding: 0;
            line-height: 1.4;
            color: #000;
            background: white;
        }
        
        .certificate-container {
            width: 100%;
            max-width: 210mm;
            margin: 0 auto;
            padding: 20px;
            border: 3px solid #000;
            box-sizing: border-box;
            min-height: 297mm;
            position: relative;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        
        .logo-section {
            margin-bottom: 15px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            display: block;
        }
        
        .title-section h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            color: #000;
        }
        
        .title-section h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 3px 0;
            color: #000;
        }
        
        .title-section h3 {
            font-size: 14px;
            font-weight: bold;
            margin: 3px 0;
            color: #000;
        }
        
        .title-section h4 {
            font-size: 12px;
            font-weight: normal;
            margin: 2px 0;
            color: #000;
        }
        
        .certificate-title {
            text-align: center;
            margin: 30px 0;
            padding: 15px;
            background: #f8f9fa;
            border: 2px solid #000;
        }
        
        .certificate-title h2 {
            font-size: 20px;
            font-weight: bold;
            margin: 5px 0;
            color: #000;
        }
        
        .certificate-title h3 {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
            color: #000;
        }
        
        .content {
            display: flex;
            margin: 30px 0;
            gap: 30px;
        }
        
        .photo-section {
            flex: 0 0 150px;
            text-align: center;
        }
        
        .user-photo {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border: 2px solid #000;
            display: block;
            margin: 0 auto;
        }
        
        .details {
            flex: 1;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .details p {
            margin: 8px 0;
        }
        
        .details strong {
            font-weight: bold;
        }
        
        .course-details {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            background: #f9f9f9;
        }
        
        .course-details p {
            margin: 5px 0;
            font-size: 13px;
        }
        
        .footer {
            position: absolute;
            bottom: 30px;
            left: 20px;
            right: 20px;
            border-top: 2px solid #000;
            padding-top: 20px;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            align-items: end;
        }
        
        .prepared-by {
            flex: 1;
            font-size: 12px;
        }
        
        .authority-signature {
            flex: 1;
            text-align: center;
            font-size: 12px;
        }
        
        .signature {
            max-width: 120px;
            max-height: 60px;
            margin: 10px 0;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        
        .seal {
            max-width: 80px;
            max-height: 80px;
            margin: 10px 0;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        
        .bengali-text {
            font-family: "Nikosh", "SiyamRupali", "Kalpurush", sans-serif;
        }
        
        /* Print styles */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .certificate-container {
                border: 3px solid #000 !important;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="header">
            <div class="logo-section">
                <!-- Bangladesh Government Logo would go here -->
                <div style="width: 80px; height: 80px; margin: 0 auto; border: 2px solid #000; display: flex; align-items: center; justify-content: center; background: #f0f0f0;">
                    <span style="font-size: 10px;">LOGO</span>
                </div>
            </div>
            <div class="title-section">
                <h1 class="bengali-text">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</h1>
                <h2>GOVERNMENT OF THE PEOPLE\'S REPUBLIC OF BANGLADESH</h2>
                <h3 class="bengali-text">নৌপরিবহন মন্ত্রণালয়</h3>
                <h4>MINISTRY OF SHIPPING</h4>
                <h3 class="bengali-text">বাংলাদেশ মেরিন একাডেমি</h3>
                <h4>BANGLADESH MARINE ACADEMY</h4>
            </div>
        </div>
        
        <div class="certificate-title">
            <h2>CERTIFICATE OF PROFICIENCY</h2>
            <h3>Personal Safety and Social Responsibilities (PSSR)</h3>
        </div>
        
        <div class="content">
            <div class="photo-section">';
            
    if (!empty($user_data['photo'])) {
        $html .= '<img src="../uploads/photos/' . htmlspecialchars($user_data['photo']) . '" alt="User Photo" class="user-photo">';
    } else {
        $html .= '<div class="user-photo" style="display: flex; align-items: center; justify-content: center; background: #f0f0f0; font-size: 12px;">No Photo</div>';
    }
    
    $html .= '
            </div>
            
            <div class="details">
                <p>This is to certify that <strong>' . htmlspecialchars($user_data['full_name']) . '</strong></p>
                <p>Date of Birth: <strong>' . date('d F Y', strtotime($user_data['dob'])) . '</strong></p>';
                
    if (!empty($user_data['passport_no'])) {
        $html .= '<p>Passport No: <strong>' . htmlspecialchars($user_data['passport_no']) . '</strong></p>';
    }
    
    $html .= '
                <p>has successfully completed the course of instruction in</p>
                <p><strong>Personal Safety and Social Responsibilities (PSSR)</strong></p>
                <p>in accordance with Section A-VI/1 of the STCW Code</p>
                
                <div class="course-details">
                    <p><strong>Course Details:</strong></p>
                    <p>Duration: <strong>' . date('d F Y', strtotime($certificate_data['course_duration_from'])) . ' to ' . date('d F Y', strtotime($certificate_data['course_duration_to'])) . '</strong></p>
                    <p>Institute: <strong>' . htmlspecialchars($certificate_data['institute_name']) . '</strong></p>
                    <p>Certificate No: <strong>' . htmlspecialchars($certificate_data['certificate_no']) . '</strong></p>
                    <p>Date of Issue: <strong>' . date('d F Y', strtotime($certificate_data['date_of_issue'])) . '</strong></p>
                    <p>Valid Till: <strong>' . date('d F Y', strtotime($certificate_data['valid_till'])) . '</strong></p>
                    <p>Application ID: <strong>' . htmlspecialchars($certificate_data['application_id']) . '</strong></p>';
                    
    if (!empty($certificate_data['cdc_no'])) {
        $html .= '<p>CDC No: <strong>' . htmlspecialchars($certificate_data['cdc_no']) . '</strong></p>';
    }
    
    $html .= '
                </div>
            </div>
        </div>
        
        <div class="footer">
            <div class="signature-section">
                <div class="prepared-by">
                    <p><strong>Prepared by:</strong></p>
                    <p>' . htmlspecialchars($certificate_data['prepared_by']) . '</p>
                    <p style="margin-top: 20px;"><strong>Date:</strong> ' . date('d F Y') . '</p>
                </div>
                <div class="authority-signature">
                    <div style="margin-bottom: 20px;">';
                    
    // Add signature if available
    $signature_path = '';
    $seal_path = '';
    foreach ($signatures as $sig) {
        if ($sig['type'] == 'signature') {
            $signature_path = '../uploads/signatures/' . $sig['image_path'];
        } elseif ($sig['type'] == 'seal') {
            $seal_path = '../uploads/signatures/' . $sig['image_path'];
        }
    }
    
    if (!empty($signature_path) && file_exists($signature_path)) {
        $html .= '<img src="' . $signature_path . '" alt="Signature" class="signature">';
    } else {
        $html .= '<div style="height: 60px; border-bottom: 1px solid #000; margin: 10px 20px;"></div>';
    }
    
    $html .= '
                    </div>
                    <p><strong>Principal</strong></p>
                    <p>Bangladesh Marine Academy</p>
                    <div style="margin-top: 10px;">';
                    
    if (!empty($seal_path) && file_exists($seal_path)) {
        $html .= '<img src="' . $seal_path . '" alt="Official Seal" class="seal">';
    } else {
        $html .= '<div style="width: 80px; height: 80px; border: 2px solid #000; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 10px;">SEAL</div>';
    }
    
    $html .= '
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>';

    return $html;
}
?>

