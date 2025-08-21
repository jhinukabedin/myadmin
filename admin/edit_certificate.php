<?php
$page_title = "Edit Certificate";
require_once "header.php"; 


$php_variable = "Hello from PHP!";
echo "<script>";
echo "console.log('PHP Variable:', '" . addslashes($php_variable) . "');";
echo "</script>";


$success = "";
$error = "";

$id = $_GET["id"] ?? null;

if ($id && is_numeric($id)) {
    try {
    $stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
    $stmt->execute([$id]);
    $certificate = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($certificate) {
        // Now you can use $certificate['field_name'] to populate form fields
        $user_id = $certificate['user_id'];
        $template_id = $certificate['template_id'];
        $certificate_no = $certificate['certificate_no'];
        $date_of_issue = $certificate['date_of_issue'];
        $course_duration_from = $certificate['course_duration_from'];
        $course_duration_to = $certificate['course_duration_to'];
        $institute_name = $certificate['institute_name'];
        $valid_till = $certificate['valid_till'];
        $revalidation_date = $certificate['revalidation_date'];
        $limitations = $certificate['limitations'];
        $place_of_issue_en = $certificate['place_of_issue_en'];
        $place_of_issue_bn = $certificate['place_of_issue_bn'];
        $application_id = $certificate['application_id'];
        $prepared_by = $certificate['prepared_by'];
    } else {
        $error = "No certificate found for this Certificate Number.";
    }
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}


}

// Handle Add Certificate
if (isset($_POST["update_certificate"])) {
    $user_id = sanitize_input($_POST["user_id"] ?? "");
    $template_id = sanitize_input($_POST["template_id"] ?? "");
    $application_id = sanitize_input($_POST["application_id"] ?? "");
    $certificate_no = sanitize_input($_POST["certificate_no"] ?? "");
    $date_of_issue = sanitize_input($_POST["date_of_issue"] ?? "");
    $course_duration_from = sanitize_input($_POST["course_duration_from"] ?? "");
    $course_duration_to = sanitize_input($_POST["course_duration_to"] ?? "");
    $institute_name = sanitize_input($_POST["institute_name"] ?? "");
    $valid_till = sanitize_input($_POST["valid_till"] ?? "");
    $revalidation_date = sanitize_input($_POST["revalidation_date"] ?? "");
    $limitations = sanitize_input($_POST["limitations"] ?? "");
    $place_of_issue_en = sanitize_input($_POST["place_of_issue_en"] ?? "");
    $place_of_issue_bn = sanitize_input($_POST["place_of_issue_bn"] ?? "");
    $prepared_by = sanitize_input($_POST["prepared_by"] ?? "");

    if (empty($user_id) || empty($template_id) || empty($certificate_no) || empty($date_of_issue) || empty($course_duration_from) || empty($course_duration_to) || empty($institute_name) || empty($valid_till) || empty($application_id) || empty($revalidation_date) || empty($place_of_issue_en) || empty($place_of_issue_bn) || empty($limitations) || empty($prepared_by)) {
        $error = "Please fill all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE certificates SET 
                user_id = ?, 
                template_id = ?, 
                certificate_no = ?,
                date_of_issue = ?, 
                course_duration_from = ?, 
                course_duration_to = ?, 
                institute_name = ?, 
                valid_till = ?, 
                revalidation_date = ?, 
                limitations = ?, 
                place_of_issue_en = ?, 
                place_of_issue_bn = ?, 
                application_id = ?, 
                prepared_by = ?
                WHERE id = ?");

            $stmt->execute([
                $user_id, 
                $template_id, 
                $certificate_no,
                $date_of_issue, 
                $course_duration_from, 
                $course_duration_to, 
                $institute_name, 
                $valid_till, 
                $revalidation_date, 
                $limitations, 
                $place_of_issue_en, 
                $place_of_issue_bn, 
                $application_id, 
                $prepared_by, 
                $id // Assuming $id is the certificate ID to update
                 // condition for update
            ]);

            $success = "Certificate updated successfully!";
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }


    }
}

/*/ Handle Delete Certificate
if (isset($_GET["delete_id"]) && is_numeric($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    try {
        $stmt = $pdo->prepare("DELETE FROM certificates WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = "Certificate deleted successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch all certificates
$stmt = $pdo->query("
    SELECT c.*, u.full_name as user_name, ct.name as template_name 
    FROM certificates c 
    LEFT JOIN users u ON c.user_id = u.id 
    LEFT JOIN certificate_templates ct ON c.template_id = ct.id 
    ORDER BY c.id DESC
");
$certificates = $stmt->fetchAll();
*/
// Fetch all users for add/edit form
$stmt = $pdo->query("SELECT id, full_name FROM users ORDER BY full_name");
$users = $stmt->fetchAll();

// Fetch all certificate templates
$stmt = $pdo->query("SELECT id, template_name FROM certificate_templates ORDER BY template_name");
$templates = $stmt->fetchAll();

// Fetch Last id_number
$stmt = $pdo->query("SELECT MAX(application_id) AS last_id FROM certificates");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row && $row['last_id']) {
    // ইনক্রিমেন্ট করে ১৬ ডিজিটে ফরম্যাট করো
    $nextId = str_pad((intval($row['last_id']) + 1), 16, '0', STR_PAD_LEFT);
} else {
    // যদি কোনো row না থাকে, তাহলে শুরু করো 0000000000000001
    $nextId = '0000000000000001';
}

?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                <h1>Add New Certificate</h1>
                </div>
                    <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="dashboard.php" class="btn btn-info mr-2">
                            <i class="fas fa-home mr-1 mr-2"></i>Home
                        </a>
                        <a href="all_certificates.php" class="btn btn-outline-primary">
                            <i class="fas fa-list mr-1"></i> View All Certificates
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

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="card card-primary card-outline quick_actions">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="user_id" class="form-label">Certificate Holder *</label>
                                                <?php if ($user_data_for_add_cert): ?>
                                                <input type="hidden" class="form-control" name="user_id" value="<?php echo htmlspecialchars($user_data_for_add_cert["id"]); ?>" required>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user_data_for_add_cert["full_name"]); ?>" readonly>
                                                <?php else: ?>
                                                <select class="select2" id="user_id" name="user_id" data-placeholder="Select Name" style="width: 100%;" required>
                                                    <option disabled>Select Name</option>
                                                    <?php foreach ($users as $u): ?>
                                                        <option value="<?php echo htmlspecialchars($u["id"]); ?>"<?php echo ($u["id"] == $user_id) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($u["full_name"]); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>


                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="template_id" class="form-label">Template Name *</label>
                                                <select class="select2" id="template_id" name="template_id" data-placeholder="Select Template" style="width: 100%;" required>
                                                    <option disabled>Select Template</option>
                                                    <?php foreach ($templates as $template): ?>
                                                        <option value="<?php echo htmlspecialchars($template["id"]); ?>"<?php echo ($template["id"] == $template_id) ? 'selected' : ''; ?>"><?php echo htmlspecialchars($template["template_name"]); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="application_id" class="form-label">Application ID *</label>
                                                <input type="text" class="form-control" id="application_id" name="application_id" value="<?php echo htmlspecialchars($application_id); ?>" maxlength="16" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="certificate_no" class="form-label">Certificate No *</label>
                                                <input type="text" class="form-control" id="certificate_no" name="certificate_no" value="<?php echo htmlspecialchars($certificate_no); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="date_of_issue" class="form-label">Date of Issue *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($date_of_issue); ?>" name="date_of_issue" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="course_duration_from" class="form-label">Course Duration From *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" name="course_duration_from" value="<?php echo htmlspecialchars($course_duration_from); ?>" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="course_duration_to" class="form-label">Course Duration To *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" name="course_duration_to" value="<?php echo htmlspecialchars($course_duration_to); ?>" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="institute_name" class="form-label">Institute Name *</label>
                                                <input type="text" class="form-control" id="institute_name" value="<?php echo htmlspecialchars($institute_name); ?>" name="institute_name" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="valid_till" class="form-label">Valid Till *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" name="valid_till" value="<?php echo htmlspecialchars($valid_till); ?>" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="revalidation_date" class="form-label">Revalidation Date *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" name="revalidation_date" value="<?php echo htmlspecialchars($revalidation_date); ?>" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="limitations" class="form-label">Limitations *</label>
                                                <input type="text" class="form-control" id="limitations" name="limitations" value="<?php echo htmlspecialchars($limitations); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="place_of_issue_en" class="form-label">Place of Issue (English) *</label>
                                                <input type="text" value="<?php echo htmlspecialchars($place_of_issue_en); ?>" class="form-control" id="place_of_issue_en" name="place_of_issue_en" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="place_of_issue_bn" class="form-label">Place of Issue (Bangla) *</label>
                                                <input type="text" value="<?php echo htmlspecialchars($place_of_issue_bn); ?>" class="form-control" id="place_of_issue_bn" name="place_of_issue_bn" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="prepared_by" class="form-label">Prepared By *</label>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($prepared_by); ?>" id="prepared_by" name="prepared_by" required>
                                            </div>
                                        </div>
                                    </div>                                    
                                </div>
                            </div>

                            <div class="card-footer align-right">
                                <div class="float-right">
                                    <!-- <button type="reset" class="btn btn-danger mr-2" name="reset_form">
                                        <i class="fas fa-sync mr-2"></i>Reset
                                    </button> -->
                                    <button type="submit" class="btn btn-primary" name="update_certificate">
                                        <i class="fas fas fa-save mr-2"></i>Update Certificate
                                    </button>
                                </div>
                                
                            </div> 
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="plugins/select2/js/select2.full.min.js"></script>  
<script src="plugins/inputmask/jquery.inputmask.min.js"></script>          
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2({
        //allowClear: true // চাইলে Clear বাটনও দেখাবে
    });
    $('[data-mask]').inputmask();
  });
</script>            
        
<?php require_once "footer.php"; ?>