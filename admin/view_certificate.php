<?php
require_once "header.php";


?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Certificate Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="edit_certificate.php?id=<?php echo $certificate_id; ?>" class="btn btn-warning mr-2">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <a href="manage_certificates.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left mr-1"></i>Back to Certificates
                        </a>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Content -->
    <section class="content">
        <div class="main-content container-fluid" id="mainContent">
            <div class="row">
                <!-- User Information -->
                <div class="col-md-3">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" src="../../dist/img/user4-128x128.jpg" alt="User profile picture">
                            </div>
                            <h3 class="profile-username text-center">Nina Mcintire</h3>
                            <p class="text-muted text-center">Software Engineer</p>
                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b>Followers</b> <a class="float-right">1,322</a>
                                </li>
                                <li class="list-group-item">
                                    <b>Following</b> <a class="float-right">543</a>
                                </li>
                                <li class="list-group-item">
                                    <b>Friends</b> <a class="float-right">13,287</a>
                                </li>
                            </ul>

                            <strong><i class="fas fa-book mr-1"></i> Education</strong>
                            <p class="text-muted">B.S. in Computer Science from the University of Tennessee at Knoxville</p>
                            <hr>
                            <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>
                            <p class="text-muted">Malibu, California</p>
                        </div>
                    </div>   
                </div>

                <!-- Certificate Information -->
                <div class="col-md-9">
                    <div class="card mb-4">
                        <div class="card-header card-primary card-outline">
                            <h5 class="mb-0">
                                <i class="fas fa-certificate mr-2"></i>Certificate Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Certificate Type:</strong></td>
                                            <td><?php echo htmlspecialchars($certificate["certificate_type"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Certificate No:</strong></td>
                                            <td><?php echo htmlspecialchars($certificate["certificate_no"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Date of Issue:</strong></td>
                                            <td><?php echo date('d F Y', strtotime($certificate["date_of_issue"])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Valid Till:</strong></td>
                                            <td><?php echo date('d F Y', strtotime($certificate["valid_till"])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Application ID:</strong></td>
                                            <td><?php echo htmlspecialchars($certificate["application_id"]); ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Course Duration:</strong></td>
                                            <td><?php echo date('d M Y', strtotime($certificate["course_duration_from"])) . ' to ' . date('d M Y', strtotime($certificate["course_duration_to"])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Institute:</strong></td>
                                            <td><?php echo htmlspecialchars($certificate["institute_name"]); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Prepared By:</strong></td>
                                            <td><?php echo htmlspecialchars($certificate["prepared_by"]); ?></td>
                                        </tr>
                                        <?php if (!empty($certificate["cdc_no"])): ?>
                                        <tr>
                                            <td><strong>CDC No:</strong></td>
                                            <td><?php echo htmlspecialchars($certificate["cdc_no"]); ?></td>
                                        </tr>
                                        <?php endif; ?>
                                        <tr>
                                            <td><strong>Created:</strong></td>
                                            <td><?php echo date('d F Y H:i', strtotime($certificate["created_at"])); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Export Options -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-download me-2"></i>Export Options
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <a href="../certificates/export_pdf.php?id=<?php echo $certificate_id; ?>" class="btn btn-danger w-100">
                                        <i class="fas fa-file-pdf me-2"></i>Download PDF
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="../certificates/export_word.php?id=<?php echo $certificate_id; ?>" class="btn btn-primary w-100">
                                        <i class="fas fa-file-word me-2"></i>Download Word
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="../certificates/export_image.php?id=<?php echo $certificate_id; ?>" class="btn btn-success w-100">
                                        <i class="fas fa-file-image me-2"></i>Download Image
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="../certificates/export_pdf.php?id=<?php echo $certificate_id; ?>&signed=1" class="btn btn-warning w-100">
                                        <i class="fas fa-signature me-2"></i>Signed PDF
                                    </a>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="send_email.php?id=<?php echo $certificate_id; ?>" class="btn btn-info w-100">
                                        <i class="fas fa-envelope me-2"></i>Send via Email
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>    
<?php require_once "footer.php";?>