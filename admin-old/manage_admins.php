<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";
require_once "../includes/database.php";

check_login();

if (!has_permission("super_admin")) {
    header("Location: dashboard.php");
    exit();
}

$success = "";
$error = "";

// Handle Add Admin
if (isset($_POST["add_admin"])) {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "editor";

    if (empty($username) || empty($password)) {
        $error = "Username and password cannot be empty.";
    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $role]);
            $success = "Admin added successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                $error = "Username already exists.";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Handle Delete Admin
if (isset($_GET["delete_id"]) && is_numeric($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    if ($delete_id == $_SESSION["admin_id"]) {
        $error = "You cannot delete your own account.";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$delete_id]);
            $success = "Admin deleted successfully!";
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Fetch all admins
$stmt = $pdo->query("SELECT id, username, role FROM admins ORDER BY id DESC");
$admins = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 2rem;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .table thead th {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-4">
                        <h5 class="text-white mb-0">Certificate System</h5>
                        <small class="text-white-50">Admin Panel</small>
                    </div>
                    <nav class="nav flex-column px-3">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="manage_users.php">
                            <i class="fas fa-users me-2"></i> Manage Users
                        </a>
                        <a class="nav-link" href="manage_certificates.php">
                            <i class="fas fa-certificate me-2"></i> Manage Certificates
                        </a>
                        <a class="nav-link" href="bulk_export.php">
                            <i class="fas fa-download me-2"></i> Bulk Export
                        </a>
                        <?php if (has_permission("super_admin")): ?>
                        <a class="nav-link active" href="manage_admins.php">
                            <i class="fas fa-user-shield me-2"></i> Manage Admins
                        </a>
                        <?php endif; ?>
                        <a class="nav-link" href="change_password.php">
                            <i class="fas fa-key me-2"></i> Change Password
                        </a>
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Manage Admins</h2>
                    </div>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Add New Admin</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select class="form-select" id="role" name="role">
                                            <option value="editor">Editor</option>
                                            <option value="admin">Admin</option>
                                            <option value="super_admin">Super Admin</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" name="add_admin" class="btn btn-primary">
                                    <i class="fas fa-user-plus me-2"></i>Add Admin
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Existing Admins</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="adminsTable" class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($admins as $admin): ?>
                                        <tr>
                                            <td><?php echo $admin["id"]; ?></td>
                                            <td><?php echo htmlspecialchars($admin["username"]); ?></td>
                                            <td><?php echo htmlspecialchars(ucwords(str_replace("_", " ", $admin["role"]))); ?></td>
                                            <td>
                                                <?php if ($admin["id"] != $_SESSION["admin_id"]): ?>
                                                <a href="?delete_id=<?php echo $admin["id"]; ?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm(\'Are you sure you want to delete this admin?\')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                                <?php else: ?>
                                                <span class="badge bg-info">Current User</span>
                                                <?php endif; ?>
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
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#adminsTable").DataTable({
                "pageLength": 10,
                "order": [[ 0, "desc" ]]
            });
        });
    </script>
</body>
</html>

