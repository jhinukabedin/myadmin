<?php 
require_once 'header.php';

$stmt = $pdo->query("SELECT c.*, u.full_name as user_name FROM certificates c 
                     LEFT JOIN users u ON c.user_id = u.id 
                     ORDER BY c.created_at DESC LIMIT 5");
$recent_certificates = $stmt->fetchAll();
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Blank Page</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Blank Page</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

<div class="main-content" id="mainContent">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Dashboard</h2>
                <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
            </div>
            <div class="badge bg-primary fs-6">
                <?php echo ucwords(str_replace('_', ' ', $_SESSION['admin_role'])); ?>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card primary">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h3 class="mb-0"><?php echo $total_users; ?></h3>
                            <p class="text-muted mb-0">Total Users</p>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card success">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h3 class="mb-0"><?php echo $total_certificates; ?></h3>
                            <p class="text-muted mb-0">Total Certificates</p>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-certificate fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card warning">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">0</h3>
                            <p class="text-muted mb-0">Exported Today</p>
                        </div>
                        <div class="text-warning">
                            <i class="fas fa-download fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card info">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h3 class="mb-0"><?php echo $total_admins; ?></h3>
                            <p class="text-muted mb-0">Total Admins</p>
                        </div>
                        <div class="text-info">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="manage_users.php" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-user-plus mb-2 d-block"></i>
                                    Add New User
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="manage_certificates.php" class="btn btn-success w-100 py-3">
                                    <i class="fas fa-certificate mb-2 d-block"></i>
                                    Add Certificate
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="bulk_export.php" class="btn btn-info w-100 py-3">
                                    <i class="fas fa-download mb-2 d-block"></i>
                                    Bulk Export
                                </a>
                            </div>
                            <?php if (has_permission("super_admin")): ?>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="manage_admins.php" class="btn btn-warning w-100 py-3">
                                    <i class="fas fa-user-shield mb-2 d-block"></i>
                                    Manage Admins
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Certificates -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Certificates</h5>
                        <a href="manage_certificates.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_certificates)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No certificates found. <a href="manage_certificates.php">Add your first certificate</a></p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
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
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>        

    </section>

</div>


<?php
require_once 'footer.php';
?>