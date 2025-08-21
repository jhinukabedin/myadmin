<?php
$page_title = "All Certificates";
require_once 'header.php';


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
LEFT JOIN users u ON c.user_id = u.id
");
$cert_info = $stmt->fetchAll();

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

?>

<?php if ($success): ?>
  <script>
    Swal.fire({
      position: "top-center",
      icon: "success",
      title: "<?= $success ?>",
      showConfirmButton: false,
      timer: 500
    }).then(() => {
      window.location.href = "all_user.php";
    });
  </script>
<?php endif; ?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                <h1>All Certificates</h1>
                </div>
                    <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="dashboard.php" class="btn btn-info mr-2">
                            <i class="fas fa-home mr-1 mr-2"></i>Home
                        </a>
                        <a href="add_certificate.php" class="btn btn-outline-primary">
                            <i class="fas fa-plus mr-1"></i>Add New Certificate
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
                                        <th>Name</th>
                                        <th>Course Name</th>
                                        <th>Cert. No</th>
                                        <th>Issue Date</th>
                                        <th>Valid Till</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cert_info as $cert): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($cert['id']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['template_name']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['date_of_issue']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['date_of_issue']); ?></td>
                                        <td><?php echo htmlspecialchars($cert['valid_till']); ?></td>
                                        <td>
                                            <a href="view_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete_id=<?php echo $cert['id']; ?>" 
                                                class="btn btn-sm btn-danger delete-user" data-id="<?php echo $cert["id"]; ?>">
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
document.querySelectorAll('.delete-user').forEach(function(button) {
    button.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default link behavior

        const userId = this.getAttribute('data-id');

        Swal.fire({
            title: 'Are you sure?',
            text: 'This will also delete all their certificates.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to delete URL
                window.location.href = '?delete_id=' + userId;
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                    'Cancelled',
                    'User is safe 🙂',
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

