<?php
$page_title = "Manage Certificate Template";
require_once 'header.php';


$stmt = $pdo->query("SELECT * FROM certificate_templates");
$template = $stmt->fetchAll();

// Handle Delete User
if (isset($_GET["delete_id"]) && is_numeric($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    try {
        // Delete single certificate from Certificate table
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = "User deleted successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Handle Delete Template
if (isset($_GET["delete_template_id"]) && is_numeric($_GET["delete_template_id"])) {
    $delete_template_id = $_GET["delete_template_id"];
    try {
        // Delete template from Certificate Templates table
        $stmt = $pdo->prepare("DELETE FROM certificate_templates WHERE id = ?");
        $stmt->execute([$delete_template_id]);
        $success = "Template deleted successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

?>

<?php if ($success): ?>
  <script>
    Swal.fire({
      position: "top-center",
      icon: "success",
      title: "<?= $success ?>",
      showConfirmButton: false,
      timer: 2500
    }).then(() => {
      window.location.href = "manage_templated.php";
    });
  </script>
<?php endif; ?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                <h1>All Certificate</h1>
                </div>
                    <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="dashboard.php" class="btn btn-info mr-2">
                            <i class="fas fa-home mr-1 mr-2"></i>Home
                        </a>
                        <a href="add_template.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left mr-1"></i>Add Certificate Template
                        </a>
                    </ol>
                </div>
            </div>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">


            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline quick_actions">
                        <!-- <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-certificate"></i>
                                All Seafarers
                            </h3>
                            <div class="card-tools">
                                <a href="add_user.php" class="btn btn-outline-primary btn-sm">
                                    Add New Seafarer
                                </a>
                            </div>
                        </div> -->
                        <div class="card-body pad table-responsive">
                            <table id="recent_certificate" class="table table-bordered table-striped">
                                <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Certificate Title</th>
                                            <th>Template Name</th>
                                            <th>Course Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($template as $cert): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($cert['id']); ?></td>
                                            <td><?php echo htmlspecialchars($cert['default_certificate_title_en']); ?></td>
                                            <td><?php echo htmlspecialchars($cert['template_name']); ?></td>
                                            <td><?php echo htmlspecialchars($cert['default_course_title_en']); ?></td>
                                            <td>
                                                <a href="view_template.php?id=<?php echo $cert['id']; ?>" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit_template.php?id=<?php echo $cert['id']; ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete_template_id=<?php echo $cert['id']; ?>" 
                                                   class="btn btn-sm btn-danger delete-template" data-id="<?php echo $cert["id"]; ?>">
                                                    <i class="fas fa-trash"></i>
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

<script>
document.querySelectorAll('.delete-template').forEach(function(button) {
    button.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default link behavior

        const templateId = this.getAttribute('data-id');

        Swal.fire({
            title: 'Are you sure?',
            text: 'Deleting this template will also delete all certificates under it. You can view the certificates before deleting.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel',
            reverseButtons: true,
            footer: '<a href="view_template.php?id=' + templateId + '">View Certificates</a>'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to delete URL
                window.location.href = '?delete_template_id=' + templateId;
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                    'Cancelled',
                    'Template is safe 🙂',
                    'info'
                );
            }
        });
    });
});
</script>


<?php
require_once 'footer.php';
?>

