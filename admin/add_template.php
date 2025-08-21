<?php

$page_title = "Add Certificate Template";
require_once "header.php"; 


$success = "";
$error = "";


// Handle Add Certificate Template
if (isset($_POST["add_template"])) {
    $template_name = sanitize_input($_POST["template_name"] ?? "");
    $template_file = sanitize_input($_POST["template_file"] ?? "");
    $default_certificate_title_en = sanitize_input($_POST["default_certificate_title_en"] ?? "");
    $default_certificate_title_bn = sanitize_input($_POST["default_certificate_title_bn"] ?? "");
    $default_course_title_en = sanitize_input($_POST["default_course_title_en"] ?? "");
    $default_course_title_bn = sanitize_input($_POST["default_course_title_bn"] ?? "");
    $default_regulation_ref_en = sanitize_input($_POST["default_regulation_ref_en"] ?? "");
    $default_regulation_ref_bn = sanitize_input($_POST["default_regulation_ref_bn"] ?? "");
    $default_imo_model_course = sanitize_input($_POST["default_imo_model_course"] ?? "");
    $bn_intro_para = sanitize_input($_POST["bn_intro_para"] ?? "");
    $en_intro_para = sanitize_input($_POST["en_intro_para"] ?? "");

    if (empty($template_name) || empty($template_file) || empty($default_certificate_title_en) || empty($default_certificate_title_bn) || empty($default_course_title_en) || empty($default_course_title_bn) || empty($default_regulation_ref_en) || empty($default_regulation_ref_bn) || empty($default_imo_model_course) || empty($bn_intro_para) || empty($en_intro_para)) {
        $error = "Please fill all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO certificate_templates (template_name, template_file, default_certificate_title_en, default_certificate_title_bn, default_course_title_en, default_course_title_bn, default_regulation_ref_en, default_regulation_ref_bn, default_imo_model_course, bn_intro_para, en_intro_para) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$template_name, $template_file, $default_certificate_title_en, $default_certificate_title_bn, $default_course_title_en, $default_course_title_bn, $default_regulation_ref_en, $default_regulation_ref_bn, $default_imo_model_course, $bn_intro_para, $en_intro_para]);
            $success = "Certificate template added successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                $error = "Template Name or File already exists.";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add Certificate Template</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="dashboard.php" class="btn btn-info mr-2">
                            <i class="fas fa-home mr-1 mr-2"></i>Home
                        </a>
                        <a href="manage_template.php" class="btn btn-outline-primary">
                            <i class="fas fa-list mr-1"></i> View All Template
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
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-ban"></i> Alert!</h5>
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                    
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-ban"></i> Alert!</h5>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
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
                            <label for="template_name" class="form-label">Template Name *</label>
                            <input type="text" class="form-control" id="template_name" name="template_name" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="template_file" class="form-label">Template File *</label>
                            <input type="text" class="form-control" id="template_file" name="template_file" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_certificate_title_en" class="form-label">Default Certificate Title (English) *</label>
                            <input type="text" class="form-control" id="default_certificate_title_en" name="default_certificate_title_en" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_certificate_title_bn" class="form-label">Default Certificate Title (Bangla) *</label>
                            <input type="text" class="form-control" id="default_certificate_title_bn" name="default_certificate_title_bn" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_course_title_en" class="form-label">Default Course Title (English) *</label>
                            <input type="text" class="form-control" id="default_course_title_en" name="default_course_title_en" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_course_title_bn" class="form-label">Default Course Title (Bangla) *</label>
                            <input type="text" class="form-control" id="default_course_title_bn" name="default_course_title_bn" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_regulation_ref_en" class="form-label">Default Regulation Reference (English) *</label>
                            <input type="text" class="form-control" id="default_regulation_ref_en" name="default_regulation_ref_en" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_regulation_ref_bn" class="form-label">Default Regulation Reference (Bangla) *</label>
                            <input type="text" class="form-control" id="default_regulation_ref_bn" name="default_regulation_ref_bn" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="default_imo_model_course" class="form-label">Default IMO Model Course *</label>
                            <input type="text" class="form-control" id="default_imo_model_course" name="default_imo_model_course" required>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="bn_intro_para" class="form-label">Bangla Intro Paragraph *</label>
                            <textarea class="form-control" id="bn_intro_para" name="bn_intro_para" rows="3" required></textarea>
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label for="en_intro_para" class="form-label">English Intro Paragraph *</label>
                            <textarea class="form-control" id="en_intro_para" name="en_intro_para" rows="3" required></textarea>
                        </div>
                    </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer align-right">
                                <div class="float-right">
                                    <button type="reset" class="btn btn-danger mr-2" name="reset_form">
                                        <i class="fas fa-sync mr-2"></i>Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary" name="add_template">
                                        <i class="fas fas fa-save mr-2"></i>Add Template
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
$(function() {
    //Initialize Select2 Elements
    $('.select2').select2({
        //allowClear: true // চাইলে Clear বাটনও দেখাবে
    });
    $('[data-mask]').inputmask();
});
</script>

<?php require_once "footer.php"; ?>