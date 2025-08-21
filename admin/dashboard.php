<?php
require_once 'header.php';
define('BASE_URL', '/admin/'); // বেস URL ডাইনামিক করার জন্য

//Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch()['total_users'];

$stmt = $pdo->query("SELECT COUNT(*) as total_certificates FROM certificates");
$total_certificates = $stmt->fetch()['total_certificates'];

$stmt = $pdo->query("SELECT COUNT(*) as total_admins FROM admins");
$total_admins = $stmt->fetch()['total_admins'];

// Get recent certificates
$stmt = $pdo->query("SELECT 
    c.*, -- certificates table এর সব কলাম
    ct.template_name,
    ct.default_certificate_title_en,
    ct.default_course_title_en,
    ct.default_regulation_ref_en,
    u.full_name,
    u.passport_number,
    u.dob,
    u.rank,
    u.nationality,
    u.email
FROM certificates c
LEFT JOIN certificate_templates ct ON c.template_id = ct.id
LEFT JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC LIMIT 7");
$recent_certificates = $stmt->fetchAll();

?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>dashboard.php">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <h4 class="info-box-text">Total Users</h4>
                            <h3 class="info-box-number"><?php echo $total_users; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><i
                                class="fas fa-certificate"></i></span>
                        <div class="info-box-content">
                            <h4 class="info-box-text">Total Certificates</h4>
                            <h3 class="info-box-number"><?php echo $total_certificates; ?></h3>
                        </div>
                    </div>
                </div>


                <div class="clearfix hidden-md-up"></div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-warning elevation-1"><i
                                class="fas fa-user-shield"></i></span>
                        <div class="info-box-content">
                            <h4 class="info-box-text">Total Admins</h4>
                            <h3 class="info-box-number"><?php echo $total_admins; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline quick_actions">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-edit"></i>
                                Quick Actions
                            </h3>
                        </div>
                        <div class="card-body pad table-responsive">
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-primary btn-block" href="<?php echo BASE_URL; ?>add_user.php">
                                        <i class="fas fa-user-plus"></i> Add New User
                                    </a>
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-success btn-block" href="<?php echo BASE_URL; ?>add_certificate.php">
                                        <i class="fas fa-certificate"></i> Add Certificate
                                    </a>
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-info btn-block" href="<?php echo BASE_URL; ?>bulk_export.php">
                                        <i class="fas fa-download"></i> Bulk Export
                                    </a>
                                </div>

                                <div class="clearfix hidden-md-up"></div>
                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-warning btn-block" href="<?php echo BASE_URL; ?>manage_admins.php">
                                        <i class="fas fa-user-shield"></i> Manage Admins
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline quick_actions">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-certificate"></i>
                                Recent Certificates
                            </h3>
                            <div class="card-tools">
                                <a href="<?php echo BASE_URL; ?>all_certificates.php" class="btn btn-outline-primary btn-sm">
                                    View All Certificates
                                </a>
                            </div>
                        </div>
                        <div class="card-body pad table-responsive">
                            <table id="recent_certificate" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Cert. No</th>
                                        <th>Name</th>
                                        <th>Course Name</th>
                                        <th>Cert. No</th>
                                        <th>Issue Date</th>
                                        <th>Valid Till</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_certificates as $cert): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($cert['id']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['certificate_no']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['template_name']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['date_of_issue']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['date_of_issue']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['valid_till']); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="view_user.php?id=<?php echo $cert['user_id']; ?>" 
                                                class="btn btn-info btn-sm" title="View User">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="../certificates/export_pdf.php?id=<?php echo $cert['id']; ?>" 
                                                class="btn btn-danger btn-sm" target="_bnalk" title="Download PDF">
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
                    </div>
                </div>
            </div>

        </div>
    </section>

</div>

    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="plugins/jszip/jszip.min.js"></script>
    <script src="plugins/pdfmake/pdfmake.min.js"></script>
    <script src="plugins/pdfmake/vfs_fonts.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script>
        $(function () {
            $("#recent_certificate").DataTable({
                "responsive": true,
                 "lengthChange": false,
                  "autoWidth": false,
                /*"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]*/
            })
        });
    </script>     


<?php
require_once 'footer.php';
?>
