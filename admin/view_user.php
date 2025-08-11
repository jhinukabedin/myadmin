<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "header.php";

$user_id = $_GET['id'] ?? 0;
if (!is_numeric($user_id)) {
    header("Location: manage_users.php");
    exit();
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: all_user.php");
    exit();
}

// Fetch user's certificates
$stmt = $pdo->prepare("SELECT 
    c.id,
    c.user_id,
    c.certificate_no,
    c.date_of_issue,
    c.course_duration_from,
    c.course_duration_to,
    c.institute_name,
    c.valid_till,
    c.revalidation_date,
    c.place_of_issue,
    c.course_title,
    c.course_title_bn,
    ct.template_name,
    ct.certificate_type,
    ct.default_certificate_title_en,
    ct.default_certificate_title_bn,
    ct.default_course_title_en,
    ct.default_course_title_bn,
    ct.default_regulation_ref_en,
    ct.default_regulation_ref_bn,
    ct.default_imo_model_course,
    ct.issuing_authority_en,
    ct.issuing_authority_bn,
    ct.place_of_issue_en,
    ct.place_of_issue_bn,
    ct.bn_intro_para,
    ct.en_intro_para
FROM certificates c
LEFT JOIN certificate_templates ct ON c.template_id = ct.id
WHERE c.id = ? ORDER BY c.created_at DESC");
$stmt->execute([$user_id]);
$certificates = $stmt->fetchAll();
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                <h1>Seafarers Profile</h1>
                </div>
                    <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="dashboard.php" class="btn btn-info mr-2">
                            <i class="fas fa-home mr-1 mr-2"></i>Home
                        </a>
                        <a href="all_user.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left mr-1"></i>All Seafarers
                        </a>
                    </ol>
                </div>
            </div>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" src="../uploads/photos/<?php echo htmlspecialchars($user['photo']); ?>" alt="User profile picture">
                            </div>
                            <h3 class="profile-username text-center"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                            <p class="text-muted text-center"><?php echo htmlspecialchars($user['email']);?></p>

                            <a href="edit_user.php?id=<?php echo $user_id; ?>" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-edit mr-2"></i>Edit Profile
                            </a>

                            <a href="add_.php?id=<?php echo $user_id; ?>" class="btn btn-success w-100">
                                <i class="fas fa-plus mr-2"></i>Add Certificate
                            </a>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b>Mobile</b> <a class="float-right"><?php echo htmlspecialchars($user['cell']); ?></a>
                                </li>
                                <li class="list-group-item">
                                    <b>Date of Birth</b> <a class="float-right"><?php echo htmlspecialchars(date('d-m-Y', strtotime($user['dob']))); ?></a>
                                </li>
                                <li class="list-group-item">
                                    <b>Date of Issue</b> <a class="float-right"><?php echo htmlspecialchars(date('d-m-Y', strtotime($user['date_of_issue'])));?></a>
                                </li>
                                <li class="list-group-item">
                                    <b>Expiry Date</b> <a class="float-right"><?php echo htmlspecialchars(date('d-m-Y', strtotime($user['expiry_date'])));?></a>
                                </li>
                            </ul>
                        </div>
                    </div>   
                </div>

                <!-- Certificate Information -->
                <div class="col-md-9">
                    <div class="card mb-4">
                        <div class="card-header card-primary card-outline">
                            <h5 class="mb-0">
                                <i class="fas fa-certificate mr-2"></i>Personal Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Passport Number:</strong></td>
                                            <td><?php echo htmlspecialchars($user["passport_number"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>COP Name:</strong></td>
                                            <td><?php echo htmlspecialchars($user["cop_name"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>COP Number:</strong></td>
                                            <td><?php echo htmlspecialchars($user["cop_number"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>CDC Number:</strong></td>
                                            <td><?php echo htmlspecialchars($user["cdc_number"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>DOS Number:</strong></td>
                                            <td><?php echo htmlspecialchars($user["dos_reg_no"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>NID:</strong></td>
                                            <td><?php echo htmlspecialchars($user["nid"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Father Name:</strong></td>
                                            <td><?php echo htmlspecialchars($user["father_name"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Mother Name:</strong></td>
                                            <td><?php echo htmlspecialchars($user["mother_name"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Rank:</strong></td>
                                            <td><?php echo htmlspecialchars($user["rank"]); ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Course Duration:</strong></td>
                                            <td><?php echo htmlspecialchars($user["place_of_issue"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Institute:</strong></td>
                                            <td><?php echo htmlspecialchars($user["religion"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Place of Birth:</strong></td>
                                            <td><?php echo htmlspecialchars($user["place_of_birth"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nationality:</strong></td>
                                            <td><?php echo htmlspecialchars($user["nationality"]); ?></td>
                                        </tr>
                                        <?php if (!empty($certificate["cdc_no"])): ?>
                                        <tr>
                                            <td><strong>CDC No:</strong></td>
                                            <td><?php echo htmlspecialchars($user["cdc_no"]); ?></td>
                                        </tr>
                                        <?php endif; ?>
                                        <tr>
                                            <td><strong>Village:</strong></td>
                                            <td><?php echo htmlspecialchars($user["village"]); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>                
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-certificate me-2"></i>Certificates (<?php echo count($certificates); ?>)
                            </h5>
                            <a href="manage_certificates.php?user_id=<?php echo $user["id"]; ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i>Add Certificate
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($certificates)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No certificates found for this user.</p>
                                        <a href="manage_certificates.php?user_id=<?php echo $user["id"]; ?>" class="btn btn-success">
                                            <i class="fas fa-plus me-2"></i>Add Certificate
                                        </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Certificate No</th>
                                                <th>Type</th>
                                                <th>Template</th>
                                                <th>Issue Date</th>
                                                <th>Valid Till</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($certificates as $cert): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($cert['certificate_no']); ?></td>
                                                <td><?php echo htmlspecialchars($cert['certificate_type']); ?></td>
                                                <td><?php echo htmlspecialchars($cert['template_name']); ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($cert['date_of_issue'])); ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($cert['valid_till'])); ?></td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="../certificates/export_pdf.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-danger btn-sm" title="Download PDF">
                                                            <i class="fas fa-file-pdf"></i>
                                                        </a>
                                                        <a href="../certificates/export_word.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-primary btn-sm" title="Download Word">
                                                            <i class="fas fa-file-word"></i>
                                                        </a>
                                                        <a href="../certificates/export_image.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-success btn-sm" title="Download Image">
                                                            <i class="fas fa-file-image"></i>
                                                        </a>
                                                        <a href="edit_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-warning btn-sm" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                                
            </div>
        </div>
    </section>

</div>


<?php require_once  "footer.php"; ?>