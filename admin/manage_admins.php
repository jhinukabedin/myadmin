<?php
require_once "header.php";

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
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
            
            <!-- Main Content -->
            <div class="col-md-12">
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

                    <div class="card mb-4 card-primary card-outline">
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
                                        <div class="form-group">
                                            <label>User Role</label>
                                            <select class="form-control id="role" name="role"">
                                                <option value="editor">Editor</option>
                                                <option value="admin">Admin</option>
                                                <option value="super_admin">Super Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" name="add_admin" class="btn btn-primary float-right">
                                    <i class="fas fa-user-plus mr-2"></i>Add Admin
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>List of Admins</h5>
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
    </section> 
</div>

<?php
require_once "footer.php";
?>

