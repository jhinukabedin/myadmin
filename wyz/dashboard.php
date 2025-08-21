<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

// Get statistics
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            width: 70px;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar.collapsed .nav-link span {
            display: none;
        }
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        .main-content.expanded {
            margin-left: 70px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-left: 4px solid;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card.primary {
            border-left-color: #667eea;
        }
        .stat-card.success {
            border-left-color: #28a745;
        }
        .stat-card.warning {
            border-left-color: #ffc107;
        }
        .stat-card.info {
            border-left-color: #17a2b8;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .toggle-sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .nav-link span {
                display: none;
            }
            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    <button class="toggle-sidebar btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="p-4">
            <h5 class="text-white mb-0">Certificate System</h5>
            <small class="text-white-50">Admin Panel</small>
        </div>
        <nav class="nav flex-column px-3">
            <a class="nav-link active" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="manage_users.php">
                <i class="fas fa-users me-2"></i>
                <span>Manage Users</span>
            </a>
            <a class="nav-link" href="manage_certificates.php">
                <i class="fas fa-certificate me-2"></i>
                <span>Manage Certificates</span>
            </a>
            <a class="nav-link" href="bulk_export.php">
                <i class="fas fa-download me-2"></i>
                <span>Bulk Export</span>
            </a>
            <?php if (has_permission("super_admin")): ?>
            <a class="nav-link" href="manage_admins.php">
                <i class="fas fa-user-shield me-2"></i>
                <span>Manage Admins</span>
            </a>
            <?php endif; ?>
            <a class="nav-link" href="change_password.php">
                <i class="fas fa-key me-2"></i>
                <span>Change Password</span>
            </a>
            <hr class="text-white-50">
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }
        
        // Auto-collapse sidebar on mobile
        function checkScreenSize() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.getElementById('mainContent').classList.add('expanded');
            }
        }
        
        window.addEventListener('resize', checkScreenSize);
        checkScreenSize();
    </script>
</body>
</html>

