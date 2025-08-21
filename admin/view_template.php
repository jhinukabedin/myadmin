<?php
require_once "header.php";


if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $ct_id = $_GET["id"];
    try {
        // Get user photo to delete
        $stmt = $pdo->prepare("SELECT *
            FROM certificate_templates WHERE id = $ct_id");
        $stmt->execute();
        $cert_temp = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$cert_temp) {
            throw new Exception("Certificate template not found.");
        } 
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }

    //Get Certificates by template ID
    try {  
        $stmt = $pdo->prepare("SELECT certificates.*, users.id AS user_id, users.full_name, users.photo 
                       FROM certificates 
                       LEFT JOIN users ON certificates.user_id = users.id 
                       WHERE certificates.template_id = :template_id");
        $stmt->bindParam(':template_id', $ct_id, PDO::PARAM_INT);
        $stmt->execute();
        $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }   


}



?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Certificate Template Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="edit_certificate.php?id=<?php echo htmlspecialchars($cert_temp['id']); ?>" class="btn btn-warning mr-2">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <a href="manage_template.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left mr-1"></i>Back to Manage Templates
                        </a>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Content -->
    <section class="content">
        <div class="main-content container-fluid" id="mainContent">
            <div class="row">
                <!-- Certificate Information -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- <div class="card-header card-primary card-outline">
                            <h5 class="mb-0">
                                <i class="fas fa-certificate mr-2"></i>Certificate Information
                            </h5>
                        </div> -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Template Name:</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['template_name']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Default Certificate Title (EN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['default_certificate_title_en']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Default Certificate Title (BN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['default_certificate_title_bn']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Default Course Title (EN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['default_course_title_en']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Default Course Title (BN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['default_course_title_bn']); ?></td>
                                        </tr>                                        
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Default Regulation Reference (EN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['default_regulation_ref_en']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Default Regulation Reference (BN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['default_regulation_ref_bn']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Introduction Paragraph (BN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['bn_intro_para']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Introduction Paragraph (EN):</strong></td>
                                            <td><?php echo htmlspecialchars($cert_temp['en_intro_para']); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                🧾 Certificates Created from This Template (<?php echo count($certificates); ?>)
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($certificates)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No certificates found for this user.</p>
                                        <a href="add_certificate.php" class="btn btn-success">
                                            <i class="fas fa-plus mr-2"></i>Add Certificate
                                        </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Photo</th>
                                                <th>Certificate No</th>
                                                <th>Owner Name</th>
                                                <th>Issue Date</th>
                                                <th>Valid Till</th>
                                                <th>Revalidation Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($certificates as $cert): ?>
                                            <tr>
                                                <td><img class="img-circle table-avatar img-bordered-sm" width="40px" height="40px" src="/uploads/photos/<?php echo htmlspecialchars($cert['photo']); ?>" alt="user image"></td>
                                                <td><?php echo htmlspecialchars($cert['certificate_no']); ?></td>
                                                <td><?php echo htmlspecialchars($cert['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($cert['valid_till']); ?></td>
                                                <td><?php echo htmlspecialchars($cert['date_of_issue']); ?></td>
                                                <td><?php echo htmlspecialchars($cert['revalidation_date']); ?></td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="view_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-info btn-sm" title="View Certificate">
                                                            <i class="fas fa-file-pdf"></i>
                                                        </a>
                                                        <a href="../certificates/export_pdf.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-danger btn-sm" title="Download PDF">
                                                            <i class="fas fa-file-pdf"></i>
                                                        </a>
                                                        <a href="../certificates/export_word.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-primary btn-sm" title="Download Word">
                                                            <i class="fas fa-file-word"></i>
                                                        </a>
                                                        <a href="../certificates/export_image.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-success btn-sm" title="Download Image">
                                                            <i class="fas fa-file-image"></i>
                                                        </a>
                                                        <a href="edit_certificate.php?id=<?php echo $cert['id']; ?>" 
                                                        class="btn btn-warning btn-sm" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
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
<?php require_once "footer.php";?>