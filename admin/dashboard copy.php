<?php
require_once 'header.php';
//Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch()['total_users'];

$stmt = $pdo->query("SELECT COUNT(*) as total_certificates FROM certificates");
$total_certificates = $stmt->fetch()['total_certificates'];

$stmt = $pdo->query("SELECT COUNT(*) as total_admins FROM admins");
$total_admins = $stmt->fetch()['total_admins'];

// Get recent certificates
$stmt = $pdo->query("SELECT c.*, u.full_name as user_name FROM certificates c 
                     LEFT JOIN users u ON c.user_id = u.id 
                     ORDER BY c.created_at DESC LIMIT 5");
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
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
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
                                    <a class="btn btn-app bg-primary btn-block">
                                        <i class="fas fa-user-plus"></i> Add New User
                                    </a>
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-success btn-block">
                                        <i class="fas fa-certificate"></i> Add Certificate
                                    </a>
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-info btn-block">
                                        <i class="fas fa-download"></i> Bulk Export
                                    </a>
                                </div>

                                <div class="clearfix hidden-md-up"></div>
                                <div class="col-12 col-sm-6 col-md-3">
                                    <a class="btn btn-app bg-warning btn-block">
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
                                <a href="/manage_certificates.php" class="btn btn-outline-primary btn-sm">
                                    View All Certificates
                                </a>
                            </div>
                        </div>
                        <div class="card-body pad table-responsive">
                            <table id="recent_certificate" class="table table-bordered table-striped">
                                <thead>
                                        <tr>
                                            <th>Certificate No</th>
                                            <th>User</th>
                                            <th>Type</th>
                                            <th>Issue Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_certificates as $cert): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($cert['certificate_no']); ?></td>
                                            <td><?php echo htmlspecialchars($cert['user_name']); ?></td>
                                            <td><?php echo htmlspecialchars($cert['certificate_type']); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($cert['date_of_issue'])); ?></td>
                                            <td>
                                                <a href="view_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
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

