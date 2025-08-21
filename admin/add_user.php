<?php 
// Start session and include necessary files
$page_title = "Add New Seafarer";
require_once 'header.php';


$success = "";
$error = "";

// Handle Add User
if (isset($_POST["add_user"])) {
    $full_name = $_POST["full_name"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $passport_number = $_POST["passport_number"] ?? "";
    $nid = $_POST["nid"] ?? "";
    $cop_name = $_POST["cop_name"] ?? "";
    $cop_number = $_POST["cop_number"] ?? "";
    $cdc_number = $_POST["cdc_number"] ?? "";
    $dos_reg_no = $_POST["dos_reg_no"] ?? "";
    $status = $_POST["status"] ?? "";
    $date_of_issue = $_POST["date_of_issue"] ?? "";
    $expiry_date = $_POST["expiry_date"] ?? "";
    $father_name = $_POST["father_name"] ?? "";
    $mother_name = $_POST["mother_name"] ?? "";
    $rank = $_POST["rank"] ?? "";
    $place_of_issue = $_POST["place_of_issue"] ?? "";
    $cell = $_POST["cell"] ?? "";
    $email = $_POST["email"] ?? "";
    $religion = $_POST["religion"] ?? "";
    $place_of_birth = $_POST["place_of_birth"] ?? "";
    $nationality = $_POST["nationality"] ?? "";
    $height_meter = $_POST["height_meter"] ?? "";
    $height_cm = $_POST["height_cm"] ?? "";
    $eye_color = $_POST["eye_color"] ?? "";
    $hair_color = $_POST["hair_color"] ?? "";
    $complexion = $_POST["complexion"] ?? "";
    $distinguishing_marks = $_POST["distinguishing_marks"] ?? "";
    $village = $_POST["village"] ?? "";
    $post_office = $_POST["post_office"] ?? "";
    $thana = $_POST["thana"] ?? "";
    $district = $_POST["district"] ?? "";

    if (empty($full_name) || empty($dob)) {
        $error = "Full name and date of birth are required.";
    } else {

        // Handle photo upload
        $photo_name = null;
        if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
            $allowed_types = ["image/jpeg", "image/jpg", "image/png"];
            $file_type = $_FILES["photo"]["type"];
            $file_size = $_FILES["photo"]["size"];

            if (in_array($file_type, $allowed_types) && $file_size <= MAX_FILE_SIZE) {
                $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
                $upload_path = "../uploads/photos/" . $photo_name;

                if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $upload_path)) {
                    $error = "Failed to upload photo.";
                }
            } else {
                $error = "Invalid file type or size. Please upload JPG/PNG under 2MB.";
            }
        }

        // Handle cop image upload
        if (isset($_FILES["cop_image"]) && $_FILES["cop_image"]["error"] == 0) {
            $allowed_types = ["image/jpeg", "image/jpg", "image/png"];
            $file_type = $_FILES["cop_image"]["type"];
            $file_size = $_FILES["cop_image"]["size"];

            if (in_array($file_type, $allowed_types) && $file_size <= MAX_FILE_SIZE) {
                $cop_image_name = time() . "_cop_" . basename($_FILES["cop_image"]["name"]);
                $upload_path = "../uploads/cop/" . $cop_image_name;

                if (!move_uploaded_file($_FILES["cop_image"]["tmp_name"], $upload_path)) {
                    $error = "Failed to upload COP image.";
                }
            } else {
                $error = "Invalid COP file type or size. Please upload JPG/PNG under 2MB.";
            }
        }


        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO users (
                    full_name, dob, passport_number, nid, cop_name, cop_number, cdc_number, dos_reg_no,
                    status, date_of_issue, expiry_date, father_name, mother_name, rank, place_of_issue,
                    cell, email, religion, place_of_birth, nationality, height_meter, height_cm,
                    eye_color, hair_color, complexion, distinguishing_marks, village, post_office,
                    thana, district, photo, cop_image
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                $stmt->execute([
                    $full_name, $dob, $passport_number, $nid, $cop_name, $cop_number, $cdc_number, $dos_reg_no,
                    $status, $date_of_issue, $expiry_date, $father_name, $mother_name, $rank, $place_of_issue,
                    $cell, $email, $religion, $place_of_birth, $nationality, $height_meter, $height_cm,
                    $eye_color, $hair_color, $complexion, $distinguishing_marks, $village, $post_office,
                    $thana, $district, $photo_name, $cop_image_name
                ]);

                $user_id = $pdo->lastInsertId();

                // Handle voyages
                if (!empty($_POST['shipname']) && is_array($_POST['shipname'])) {
                    $voyages = $_POST['shipname'];
                    foreach ($voyages as $index => $ship_name) {
                        $capacity = $_POST['capacity'][$index] ?? "";
                        $imo_number = $_POST['imo_number'][$index] ?? "";
                        $date_of_eng = $_POST['date_of_eng'][$index] ?? "";
                        $date_of_dis = $_POST['date_of_dis'][$index] ?? "";

                        $vstmt = $pdo->prepare("INSERT INTO voyages (user_id, shipname, capacity, imo_number, date_of_eng, date_of_dis) VALUES (?, ?, ?, ?, ?, ?)");
                        $vstmt->execute([$user_id, $ship_name, $capacity, $imo_number, $date_of_eng, $date_of_dis]);
                    }
                }

                $success = "User added successfully!";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { // Duplicate entry
                    $error = "Passport number / NID / COP / CDC already exists.";
                } else {
                    $error = "Database error: " . $e->getMessage();
                }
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
          <h1>Add New Seafarer</h1>
        </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                  <a href="dashboard.php" class="btn btn-info mr-2">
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

  <?php if ($success): 
      echo '<script>
        Swal.fire({
          position: "top-center",
          icon: "success",
          title: "' . $success . '",
          showConfirmButton: false,
          timer: 2500
        });
      </script>';
    endif; ?>
        
        
    <?php if ($error): 
          echo '<script>
            Swal.fire({
              position: "top-center",
              icon: "error",
              title: "' . $error . '",
              showConfirmButton: false,
              timer: 2500
            });
          </script>';
    endif; ?>


  <section class="content">

    <div class="card card-primary card-outline">  
      <form method="POST" enctype="multipart/form-data" id="quickForm">
        <div class="card-body seafarer_info_form">
          <div class="row">
            <!-- Seafarer Basic Profile -->
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-4 mb-1">
                  <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="dob" class="form-control">
                  </div>
                </div>
                <div class="col-md-4 mb-1">
                  <div class="form-group">
                    <label>Passport Number</label>
                    <input type="text" name="passport_number" class="form-control">
                  </div>
                  <div class="form-group">
                    <label>National ID</label>
                    <input type="text" name="nid" class="form-control">
                  </div>
                </div>
              
                <div class="col-md-4 mb-1">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-image">  
                        <label for="copImageUpload">COP Image</label>
                        <input type="file" required name="cop_image" id="copImageUpload" accept="image/*" onchange="previewImage(event)" data-preview="copImagePreview" style="display: none;">
                        <div class="my-image-preview" onclick="triggerImageUpload('copImageUpload')">
                          <img id="copImagePreview" src="dist/img/placeholder-man.jpg" alt="Image Preview">
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-image">  
                        <label for="profileImageUpload">Profile Photo</label>
                        <input type="file" required name="photo" id="profileImageUpload" accept="image/*" onchange="previewImage(event)" data-preview="profileImagePreview" style="display: none;">
                        <div class="my-image-preview" onclick="triggerImageUpload('profileImageUpload')">
                          <img id="profileImagePreview" src="dist/img/placeholder-man.jpg" alt="Image Preview">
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
                <div class="col-md-4 mb-3"><div class="form-group"><label>COP Name</label><input type="text" name="cop_name" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>COP Number</label><input type="text" name="cop_number" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>CDC Number</label><input type="text" name="cdc_number" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>DoS Registration No</label><input type="text" name="dos_reg_no" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="Valid">Valid</option><option value="Invalid">Invalid</option></select></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Date of Issue</label><input type="date" name="date_of_issue" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Expiry Date</label><input type="date" name="expiry_date" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Father's Name</label><input type="text" name="father_name" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Mother's Name</label><input type="text" name="mother_name" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Rank/Rating</label><input type="text" name="rank" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Place of Issue</label><input type="text" name="place_of_issue" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Cell Phone</label><input type="text" name="cell" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Religion</label><input type="text" name="religion" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Place of Birth</label><input type="text" name="place_of_birth" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Nationality</label><input type="text" name="nationality" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Height (Meter)</label><input type="number" name="height_meter" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Height (CM)</label><input type="number" name="height_cm" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Color of Eyes</label><input type="text" name="eye_color" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Hair Color</label><input type="text" name="hair_color" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Complexion</label><input type="text" name="complexion" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Distinguishing Marks</label><input type="text" name="distinguishing_marks" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Village</label><input type="text" name="village" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Post Office</label><input type="text" name="post_office" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>Thana</label><input type="text" name="thana" class="form-control"></div></div>
                <div class="col-md-4 mb-3"><div class="form-group"><label>District</label><input type="text" name="district" class="form-control"></div></div>
              </div>
            </div>

            <!-- Seafarer Additional Info -->
            <div class="col-md-12">
              <h5 class="mb-3">🚢 Voyage Endorsement Info</h5>
              <!-- Voyage Endorsement Info -->
              <div class="col-md-12">
                
              <div id="endorsement-container">
                  <!-- Default endorsement without remove button -->
                  <div class="endorsement row mb-3">
                      <div class="col-md-3">
                          <div class="form-group">
                              <label for="shipname">Ship Name</label>
                              <input type="text" class="form-control" id="shipname" name="shipname[]" placeholder="Ship Name">
                              
                          </div>
                      </div>
                      <div class="col-md-2">
                          <div class="form-group">
                              <label for="capacity">CAPACITY</label>
                              <input type="text" class="form-control" id="capacity" name="capacity[]" placeholder="CAPACITY">
                          </div>
                      </div>
                      <div class="col-md-2">
                          <div class="form-group">
                              <label for="imo_number">IMO NUMBER</label>
                              <input type="text" class="form-control" id="imo_number" name="imo_number[]" placeholder="IMO NUMBER">
                          </div>
                      </div>
                      <div class="col-md-2">
                          <div class="form-group">
                              <label for="date_of_eng">DATE OF ENGAGEMENT</label>
                              <input type="date" class="form-control" id="date_of_eng" name="date_of_eng[]" placeholder="DATE OF ENGAGEMENT">
                          </div>
                      </div>
                      <div class="col-md-2">
                          <div class="form-group">
                              <label for="date_of_dis">DATE OF DISCHARGE</label>
                              <input type="date" class="form-control" id="date_of_dis" name="date_of_dis[]" placeholder="DATE OF DISCHARGE">
                          </div>
                      </div>
                      <div class="col-md-1 d-flex justify-content-center align-items-center">
                          <button type="button" class="form-control btn btn-info d-flex justify-content-center align-items-center" onclick="addEndorsement()"><i class="fas fa-plus-square"></i></button>
                      </div>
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
          <button type="submit" class="btn btn-primary" name="add_user">
            <i class="fas fas fa-save mr-2"></i>Add User
          </button>
          </div>
          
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

  // ফর্ম রিসেট হলে দুইটা ছবি রিসেট করো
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
        var container = document.getElementById('endorsement-container');
        var newEndorsement = document.createElement('div');
        newEndorsement.className = 'endorsement row mb-3';
        newEndorsement.innerHTML = `
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="shipname">Ship Name</label>
                        <input type="text" class="form-control" id="shipname" name="shipname[]" required placeholder="Ship Name">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="capacity">CAPACITY</label>
                        <input type="text" class="form-control" id="capacity" name="capacity[]" required placeholder="CAPACITY">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="imo_number">IMO NUMBER</label>
                        <input type="text" class="form-control" id="imo_number" name="imo_number[]" required placeholder="IMO NUMBER">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="date_of_eng">DATE OF ENGAGEMENT</label>
                        <input type="date" class="form-control" id="date_of_eng" name="date_of_eng[]" required placeholder="DATE OF ENGAGEMENT">
                    </div>
                </div>
                <div class="col-md-2">
                <label for="date_of_dis">DATE OF DISCHARGE</label>
                      <div class="form-group">
                        <input type="date" class="form-control" id="date_of_dis" name="date_of_dis[]" required placeholder="DATE OF DISCHARGE">
                    </div>
                </div>
				<div class="col-md-1 d-flex justify-content-center align-items-center">
					<button type="button" class="form-control btn btn-danger d-flex justify-content-center align-items-center" onclick="removeEndorsement(this)"><i class="fas fa-minus-square"></i></button>
				</div>
            `;
        container.appendChild(newEndorsement);
    }

    function removeEndorsement(button) {
        var endorsementDiv = button.parentNode.parentNode;
        endorsementDiv.remove();
    }

    

</script> 

<?php
require_once 'footer.php';
?>