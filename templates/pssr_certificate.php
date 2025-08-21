<?php
function generate_pssr_certificate($user, $certificate, $signatures = []) {
    ob_start();
    ?>
    <html>
    <head>
        <style>
            body {
                font-family: sans-serif;
                font-size: 12pt;
                text-align: center;
            }
            .container {
                border: 5px solid #000;
                padding: 20px;
            }
            .title {
                font-size: 24pt;
                font-weight: bold;
                margin-bottom: 20px;
            }
            .photo {
                width: 100px;
                height: 120px;
                object-fit: cover;
                border: 1px solid #000;
            }
            .signature {
                margin-top: 50px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="title">Proficiency in Personal Safety and Social Responsibilities (PSSR)</div>

            <p>This is to certify that</p>
            <p>আমার নাম আরিফ</p>
            <h2><?= htmlspecialchars($user["full_name"]) ?></h2>
            <p>Born on <?= date("d F, Y", strtotime($user["dob"])) ?></p>
            <p>Passport No: <?= htmlspecialchars($user["passport_no"]) ?></p>
            <p>National ID: <?= htmlspecialchars($user["national_id"]) ?></p>

            <p>Has successfully completed the required training in accordance with STCW standards.</p>

            <?php if (!empty($user["photo"])): ?>
                <img class="photo" src="<?= '../uploads/photos/' . htmlspecialchars($user["photo"]) ?>" alt="Photo">
            <?php endif; ?>

            <p>Certificate No: <?= htmlspecialchars($certificate["certificate_no"] ?? '') ?></p>
            <p>Issued On: <?= date("d M Y", strtotime($certificate["date_of_issue"])) ?></p>
            <p>Expiry Date: <?= date("d M Y", strtotime($certificate["date_of_expiry"])) ?></p>

            <?php if (!empty($signatures)): ?>
                <div class="signature">
                    <?php foreach ($signatures as $sig): ?>
                        <p><?= htmlspecialchars($sig['name']) ?><br>
                        <?= htmlspecialchars($sig['designation']) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($signatures)): ?>
    <div class="signature">
        <?php foreach ($signatures as $sig): ?>
            <?php if (!empty($sig['image_path'])): ?>
                <img src="/uploads/<?= htmlspecialchars($sig['image_path']) ?>" alt="Signature" style="height:80px; margin-right: 20px;">
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
            
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}
?>
