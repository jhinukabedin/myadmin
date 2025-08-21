<?php

$id = $_GET["id"] ?? 0;

if (!is_numeric($id)) {
    header("Location: all_user.php");
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "header.php";

$success = "";
$error = "";

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    exit();
}


// Fetch voyages
$stmt = $pdo->prepare("SELECT * FROM voyages WHERE user_id = ?");
$stmt->execute([$id]);
$voyages = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction();

        $fields = [
            "full_name", "dob", "passport_number", "nid", "cop_name", "cop_number", "cdc_number", "dos_reg_no",
            "status", "date_of_issue", "expiry_date", "father_name", "mother_name", "rank", "place_of_issue", "cell",
            "email", "religion", "place_of_birth", "nationality", "height_meter", "height_cm", "eye_color", "hair_color",
            "complexion", "distinguishing_marks", "village", "post_office", "thana", "district"
        ];

        $data = [];
        foreach ($fields as $field) {
            $data[$field] = sanitize_input($_POST[$field] ?? "");
        }

        $photo = $user["photo"];
        if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
            $allowed = ["image/jpeg", "image/png"];
            $type = $_FILES["photo"]["type"];
            $size = $_FILES["photo"]["size"];
            if (in_array($type, $allowed) && $size <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
                $filename = uniqid("photo_") . "." . $ext;
                $target = "../uploads/photos/" . $filename;
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target)) {
                    if (!empty($photo) && file_exists("../uploads/photos/" . $photo)) {
                        unlink("../uploads/photos/" . $photo);
                    }
                    $photo = $filename;
                }
            }
        }

        $cop_image = $user["cop_image"];
        if (isset($_FILES["cop_image"]) && $_FILES["cop_image"]["error"] == 0) {
            $allowed = ["image/jpeg", "image/png"];
            $type = $_FILES["cop_image"]["type"];
            $size = $_FILES["cop_image"]["size"];
            if (in_array($type, $allowed) && $size <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES["cop_image"]["name"], PATHINFO_EXTENSION);
                $filename = uniqid("cop_") . "." . $ext;
                $target = "../uploads/cop/" . $filename;
                if (move_uploaded_file($_FILES["cop_image"]["tmp_name"], $target)) {
                    if (!empty($cop_image) && file_exists("../uploads/cop/" . $cop_image)) {
                        unlink("../uploads/cop/" . $cop_image);
                    }
                    $cop_image = $filename;
                }
            }
        }

        $sql = "UPDATE users SET
                    full_name = :full_name, dob = :dob, passport_number = :passport_number,
                    nid = :nid, cop_name = :cop_name, cop_number = :cop_number, cdc_number = :cdc_number,
                    dos_reg_no = :dos_reg_no, status = :status, date_of_issue = :date_of_issue,
                    expiry_date = :expiry_date, father_name = :father_name, mother_name = :mother_name,
                    rank = :rank, place_of_issue = :place_of_issue, cell = :cell, email = :email,
                    religion = :religion, place_of_birth = :place_of_birth, nationality = :nationality,
                    height_meter = :height_meter, height_cm = :height_cm, eye_color = :eye_color,
                    hair_color = :hair_color, complexion = :complexion, distinguishing_marks = :distinguishing_marks,
                    village = :village, post_office = :post_office, thana = :thana, district = :district,
                    photo = :photo, cop_image = :cop_image
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $data["photo"] = $photo;
        $data["cop_image"] = $cop_image;
        $data["id"] = $id;
        $stmt->execute($data);

//==========================================================================
// ====================Update voyage info===================================
//==========================================================================

$pdo->prepare("DELETE FROM voyages WHERE user_id = ?")->execute([$id]);

$shipNames     = $_POST['ship_name']     ?? [];
$capacities    = $_POST['capacity']      ?? [];
$imoNumbers    = $_POST['imo_number']    ?? [];
$dateOfEngs    = $_POST['date_of_eng']   ?? [];
$dateOfDiss    = $_POST['date_of_dis']   ?? [];

$ins = $pdo->prepare("INSERT INTO voyages (user_id, shipname, capacity, imo_number, date_of_eng, date_of_dis)
                      VALUES (?, ?, ?, ?, ?, ?)");

$rows = max(count($shipNames), count($capacities), count($imoNumbers), count($dateOfEngs), count($dateOfDiss));

for ($i = 0; $i < $rows; $i++) {
    $shipName   = sanitize_input($shipNames[$i]    ?? '');
    $capacity   = sanitize_input($capacities[$i]   ?? '');
    $imoNumber  = sanitize_input($imoNumbers[$i]   ?? '');
    $dateEng    = sanitize_input($dateOfEngs[$i]   ?? '');
    $dateDis    = sanitize_input($dateOfDiss[$i]   ?? '');

    // Minimum validation
    if ($shipName !== '' && $dateEng !== '' && $dateDis !== '') {
        $ins->execute([$id, $shipName, $capacity, $imoNumber, $dateEng, $dateDis]);
    }
}


        $pdo->commit();
        $success = "User updated successfully.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Update failed: " . $e->getMessage();
    }
}

?>

<div class="content-wrapper">

  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Seafarer Update Profile</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
              <a href="dashboard.php" class="btn btn-info mr-1">
                  <i class="fas fa-home mr-1 mr-2"></i>Home
              </a>
              <a href="all_user.php" class="btn btn-outline-primary">
                  <i class="fas fa-arrow-left mr-1"></i>Back to All Seafarers
              </a>
          </ol>
      </div>
      </div>
    </div>
  </section>


        
        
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



  <section class="content">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Title</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
            <i class="fas fa-minus"></i>
          </button>
          <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
      <form method="POST" enctype="multipart/form-data" id="quickForm">
        <div class="card-body seafarer_info_form">
          <div class="row">
            <!-- Seafarer Basic Profile -->
            <div class="col-md-12">
              <h5 class="mb-3">👤 Seafarer Basic Profile</h5>
              <div class="row">
                <div class="col-md-4 mb-1">
                  <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']);?>" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="dob" value="<?php echo htmlspecialchars($user['dob']);?>" class="form-control">
                  </div>
                </div>
                <div class="col-md-4 mb-1">
                  <div class="form-group">
                    <label>Passport Number</label>
                    <input type="text" name="passport_number" value="<?php echo htmlspecialchars($user['passport_number']);?>" class="form-control">
                  </div>
                  <div class="form-group">
                    <label>National ID</label>
                    <input type="text" name="nid" value="<?php echo htmlspecialchars($user['nid']);?>" class="form-control">
                  </div>
                </div>
              
                <div class="col-md-4 mb-1">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-image">  
                        <label for="copImageUpload">COP Image</label>
                        <input type="file" name="cop_image" id="copImageUpload" accept="image/*" onchange="previewImage(event)" data-preview="copImagePreview" style="display: none;">
                        <div class="my-image-preview" onclick="triggerImageUpload('copImageUpload')">
                          <?php if (!empty($user['cop_image'])): ?>
                            <img id="copImagePreview" src="../uploads/cop/<?php echo htmlspecialchars($user['cop_image']);?>" alt="Image Preview">
                          <?php else: ?>
                            <img id="copImagePreview" src="dist/img/placeholder-man.jpg" alt="Image Preview">
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-image">  
                        <label for="profileImageUpload">Profile Photo</label>
                        <input type="file" name="photo" id="profileImageUpload" accept="image/*" onchange="previewImage(event)" data-preview="profileImagePreview" style="display: none;">
                        <div class="my-image-preview" onclick="triggerImageUpload('profileImageUpload')">
                          <?php if (!empty($user['photo'])): ?>
                            <img id="profileImagePreview" src="../uploads/photos/<?php echo htmlspecialchars($user['photo']);?>" alt="Image Preview">
                          <?php else: ?>
                            <img id="profileImagePreview" src="dist/img/placeholder-man.jpg" alt="Image Preview">
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                    </div>

                  </div>
                    

                  </div>
                          
                </div>
              </div>
            </div>

            <!-- Seafarer Additional Info -->
            <div class="col-md-12">
              <h5 class="mb-3">📓 Seafarer Additional Info</h5>
              <div class="row">
                <div class="col-md-4 mb-3"><div class="form-group"><label>COP Name</label><input type="text" value="<?= htmlspecialchars($user['cop_name']) ?>" name="cop_name" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>COP Number</label><input type="text" value="<?= htmlspecialchars($user['cop_number']) ?>" name="cop_number" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>CDC Number</label><input type="text" value="<?= htmlspecialchars($user['cdc_number']) ?>" name="cdc_number" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>DoS Registration No</label><input type="text" value="<?= htmlspecialchars($user['dos_reg_no']) ?>" name="dos_reg_no" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Status</label>
                <select name="status" class="form-control">
                  <option value="Valid"   <?= $user['status']==='Valid'?'selected':''; ?>>Valid</option>
                  <option value="Invalid" <?= $user['status']==='Invalid'?'selected':''; ?>>Invalid</option>
                </select></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Date of Issue</label><input type="date" value="<?= htmlspecialchars($user['date_of_issue']) ?>" name="date_of_issue" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Expiry Date</label><input type="date" value="<?= htmlspecialchars($user['expiry_date']) ?>" name="expiry_date" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Father's Name</label><input type="text" value="<?= htmlspecialchars($user['father_name']) ?>" name="father_name" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Mother's Name</label><input type="text" value="<?= htmlspecialchars($user['mother_name']) ?>" name="mother_name" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Rank/Rating</label><input type="text" value="<?= htmlspecialchars($user['rank']) ?>" name="rank" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Place of Issue</label><input type="text" value="<?= htmlspecialchars($user['place_of_issue']) ?>" name="place_of_issue" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Cell Phone</label><input type="text" value="<?= htmlspecialchars($user['cell']) ?>" name="cell" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Email</label><input type="email" value="<?= htmlspecialchars($user['email']) ?>" name="email" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Religion</label><input type="text" value="<?= htmlspecialchars($user['religion']) ?>" name="religion" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Place of Birth</label><input type="text" value="<?= htmlspecialchars($user['place_of_birth']) ?>" name="place_of_birth" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Nationality</label><input type="text" value="<?= htmlspecialchars($user['nationality']) ?>" name="nationality" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Height (Meter)</label><input type="number" value="<?= htmlspecialchars($user['height_meter']) ?>" name="height_meter" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Height (CM)</label><input type="number" value="<?= htmlspecialchars($user['height_cm']) ?>" name="height_cm" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Color of Eyes</label><input type="text" value="<?= htmlspecialchars($user['eye_color']) ?>" name="eye_color" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Hair Color</label><input type="text" value="<?= htmlspecialchars($user['hair_color']) ?>" name="hair_color" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Complexion</label><input type="text" value="<?= htmlspecialchars($user['complexion']) ?>" name="complexion" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Distinguishing Marks</label><input type="text" value="<?= htmlspecialchars($user['distinguishing_marks']) ?>" name="distinguishing_marks" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Village</label><input type="text" value="<?= htmlspecialchars($user['village']) ?>" name="village" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Post Office</label><input type="text" value="<?= htmlspecialchars($user['post_office']) ?>" name="post_office" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Thana</label><input type="text" value="<?= htmlspecialchars($user['thana']) ?>" name="thana" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>District</label><input type="text" value="<?= htmlspecialchars($user['district']) ?>" name="district" class="form-control"></div></div>
              </div>
            </div>

            <!-- Seafarer Additional Info -->
            <div class="col-md-12">
              <h5 class="mb-3">🚢 Voyage Endorsement Info</h5>
              <!-- Voyage Endorsement Info -->
              <div class="col-md-12">
                
              <div id="endorsement-container">
  <?php if (!empty($voyages)): ?>
    <?php foreach ($voyages as $index => $v): ?>
      <div class="endorsement row mb-3">
        <div class="col-md-3">
          <div class="form-group">
            <label>Ship Name</label>
            <input type="text" class="form-control" name="ship_name[]" value="<?= htmlspecialchars($v['shipname']) ?>" placeholder="Ship Name">
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-group">
            <label>Capacity</label>
            <input type="text" class="form-control" name="capacity[]" value="<?= htmlspecialchars($v['capacity']) ?>" placeholder="Capacity">
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-group">
            <label>IMO Number</label>
            <input type="text" class="form-control" name="imo_number[]" value="<?= htmlspecialchars($v['imo_number']) ?>" placeholder="IMO NUMBER">
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-group">
            <label>Engagement</label>
            <input type="date" class="form-control" name="date_of_eng[]" value="<?= htmlspecialchars($v['date_of_eng']) ?>">
          </div>
        </div>
        <div class="col-md-2">
          <div class="form-group">
            <label>Discharge</label>
            <input type="date" class="form-control" name="date_of_dis[]" value="<?= htmlspecialchars($v['date_of_dis']) ?>">
          </div>
        </div>

        <div class="col-md-1 d-flex justify-content-center align-items-center">
          <?php if ($index === 0): ?>
            <!-- শুধু প্রথম রোতে Add -->
            <button type="button" class="form-control btn btn-info d-flex justify-content-center align-items-center"
                    onclick="addEndorsement()">
              <i class="fas fa-plus-square"></i>
            </button>
          <?php else: ?>
            <!-- বাকি রোতে Remove -->
            <button type="button" class="form-control btn btn-danger d-flex justify-content-center align-items-center"
                    onclick="removeEndorsement(this)">
              <i class="fas fa-minus-square"></i>
            </button>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <!-- If no records exist, show an empty row with only Add -->
    <div class="endorsement row mb-3">
      <div class="col-md-3">
        <div class="form-group">
          <label>Ship Name</label>
          <input type="text" class="form-control" name="shipname[]" placeholder="Ship Name">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Capacity</label>
          <input type="text" class="form-control" name="capacity[]" placeholder="Capacity">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>IMO Number</label>
          <input type="text" class="form-control" name="imo_number[]" placeholder="IMO NUMBER">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Engagement</label>
          <input type="date" class="form-control" name="date_of_eng[]">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Discharge</label>
          <input type="date" class="form-control" name="date_of_dis[]">
        </div>
      </div>
      <div class="col-md-1 d-flex justify-content-center align-items-center">
        <button type="button" class="form-control btn btn-info d-flex justify-content-center align-items-center"
                onclick="addEndorsement()">
          <i class="fas fa-plus-square"></i>
        </button>
      </div>
    </div>
  <?php endif; ?>
</div>

            </div>


          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary" name="update_user">
            <i class="fas fa-user-plus me-2"></i>Update User
          </button>
        </div>
      </form>


    </div>

  </section>

</div>
<script src="plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="plugins/jquery-validation/additional-methods.min.js"></script>


<script>
  function previewImage(event) {
    const file = event.target.files[0];
    const previewId = event.target.getAttribute('data-preview');

    if (file && previewId) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById(previewId).src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  }

  function triggerImageUpload(inputId) {
    document.getElementById(inputId).click();
  }

  // Reset both images when the form is reset
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('quickForm');
    form.addEventListener('reset', function () {
      document.getElementById('copImagePreview').src = 'dist/img/placeholder-man.jpg';
      document.getElementById('copImagePreview').alt = 'Click to upload image';

      document.getElementById('profileImagePreview').src = 'dist/img/placeholder-man.jpg';
      document.getElementById('profileImagePreview').alt = 'Click to upload image';
    });
  });
</script>


<script>
$(function () {
  $('#quickForm2').validate({
    rules: {
      email: {
        required: true,
        email: true,
      },
      password: {
        required: true,
        minlength: 5
      },
      terms: {
        required: true
      },
    },
    messages: {
      email: {
        required: "Please enter a email address",
        email: "Please enter a valid email address"
      },
      password: {
        required: "Please provide a password",
        minlength: "Your password must be at least 5 characters long"
      },
      terms: "Please accept our terms"
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>



<script>
    function addEndorsement() {
  const container = document.getElementById('endorsement-container');
  const div = document.createElement('div');
  div.className = 'endorsement row mb-3';
  div.innerHTML = `
    <div class="col-md-3">
      <div class="form-group">
        <label>Ship Name</label>
        <input type="text" class="form-control" name="shipname[]" placeholder="Ship Name">
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-group">
        <label>Capacity</label>
        <input type="text" class="form-control" name="capacity[]" placeholder="Capacity">
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-group">
        <label>IMO Number</label>
        <input type="text" class="form-control" name="imo_number[]" placeholder="IMO NUMBER">
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-group">
        <label>Engagement</label>
        <input type="date" class="form-control" name="date_of_eng[]">
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-group">
        <label>Discharge</label>
        <input type="date" class="form-control" name="date_of_dis[]">
      </div>
    </div>
    <div class="col-md-1 d-flex justify-content-center align-items-center">
      <button type="button" class="form-control btn btn-danger d-flex justify-content-center align-items-center"
              onclick="removeEndorsement(this)">
        <i class="fas fa-minus-square"></i>
      </button>
    </div>
  `;
  container.appendChild(div);
}

function removeEndorsement(button) {
  button.closest('.endorsement').remove();
}


</script> 
<script>
  $("#quickForm2").on("submit", function(e){
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: "edit_user.php?id=<?= $id ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response){
            $("#successMessage").html("User updated successfully!").show();
            console.log(response);// চাইলে এখানে ফর্ম ফিল্ড আপডেট বা রিলোড করতে পারো
        }
    });
});

</script>

<?php
require_once 'footer.php';
?>