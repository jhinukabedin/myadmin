<?php
require_once "header.php"; 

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
                        <a href="add_user.php" class="btn btn-outline-primary">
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
                    <div class="card card-primary card-outline quick_actions">
                        <div class="card-body">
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
                    
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="user_id" class="form-label">User ID *</label>
                                                <?php?>
                                                <select class="select2" id="user_id" name="user_id" data-placeholder="Select Name" style="width: 100%;" required>
                                                    <option selected>Select Name</option>
                                                    <option>Alaska</option>
                                                    <option>California</option>
                                                    <option>Delaware</option>
                                                    <option>Tennessee</option>
                                                    <option>Texas</option>
                                                    <option>Washington</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="template_id" class="form-label">Template Name *</label>
                                                <select class="select2" id="template_id" name="template_id" data-placeholder="Select Template" style="width: 100%;" required>
                                                    <option selected>Select Template</option>
                                                    <option>Alaska</option>
                                                    <option>California</option>
                                                    <option>Delaware</option>
                                                    <option>Tennessee</option>
                                                    <option>Texas</option>
                                                    <option>Washington</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="application_id" class="form-label">Application ID *</label>
                                                <input type="text" class="form-control" id="application_id" name="application_id" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="certificate_no" class="form-label">Certificate No *</label>
                                                <input type="text" class="form-control" id="certificate_no" name="certificate_no" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="date_of_issue" class="form-label">Date of Issue *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" name="date_of_issue" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask>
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
                                                    <input type="text" class="form-control" name="course_duration_from" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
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
                                                    <input type="text" class="form-control" name="course_duration_to" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="institute_name" class="form-label">Institute Name *</label>
                                                <input type="text" class="form-control" id="institute_name" name="institute_name" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="valid_till" class="form-label">Valid Till *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" name="valid_till" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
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
                                                    <input type="text" class="form-control" name="revalidation_date" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="limitations" class="form-label">Limitations *</label>
                                                <input type="text" class="form-control" id="limitations" name="limitations" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="place_of_issue_en" class="form-label">Place of Issue (English) *</label>
                                                <input type="text" value="Department of Shipping, Dhaka, Bangladesh" class="form-control" id="place_of_issue_en" name="place_of_issue_en" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="place_of_issue_bn" class="form-label">Place of Issue (Bangla) *</label>
                                                <input type="text" value="নৌপরিবহন অধিদপ্তর, ঢাকা, বাংলাদেশ" class="form-control" id="place_of_issue_bn" name="place_of_issue_bn" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label for="prepared_by" class="form-label">Prepared By *</label>
                                                <input type="text" class="form-control" value="Rupa Das" id="prepared_by" name="prepared_by" required>
                                            </div>
                                        </div>
                                    </div>                                                       
                                </form>
                            </div>
                        </div>
                        <div class="card-footer align-right">
                            <div class="float-right">
                                <button type="reset" class="btn btn-danger mr-2" name="reset_form">
                                <i class="fas fa-sync mr-2"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary" name="add_certificate">
                                <i class="fas fas fa-save mr-2"></i>Add Certificate
                            </button>
                            </div>
                            
                        </div>                         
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