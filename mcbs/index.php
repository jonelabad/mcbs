<?php 
include 'database/connection.php';
session_start();

$get_users = "
    SELECT lastname, firstname, student_type, course, year_level, strand, contact FROM tbl_preelem
    UNION ALL
    SELECT lastname, firstname, student_type, course, year_level, strand, contact FROM tbl_elementary
    UNION ALL
    SELECT lastname, firstname, student_type, course, year_level, strand, contact FROM tbl_highschool
    UNION ALL
    SELECT lastname, firstname, student_type, course, year_level, strand, contact FROM tbl_seniorhigh
    ORDER BY lastname ASC"; 

$get_stmt = $conn->prepare($get_users);
$get_stmt->execute();
$users = $get_stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $course = $_POST['course'];
    $year_level = $_POST['year_level'] ?? '';
    $strand = $_POST['strand'] ?? ''; 
    $student_type = $_POST['student_type'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $suffix = $_POST['suffix'];
    $gender = $_POST['gender'];
    $dob = $_POST['DOB'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $fb_account = $_POST['fb_account'];
    $contact = $_POST['contact'];

    $tableName = "";
    switch ($course) {
        case 'Pre-Elementary': $tableName = "tbl_preelem"; break;
        case 'Elementary': $tableName = "tbl_elementary"; break;
        case 'High School': $tableName = "tbl_highschool"; break;
        case 'Senior High School': $tableName = "tbl_seniorhigh"; break;
    }

    if ($tableName != "") {
        $sql = "INSERT INTO $tableName (course, year_level, strand, student_type, lastname, firstname, middlename, suffix, gender, dob, address, email, fb_account, contact) 
                VALUES (:course, :year_level, :strand, :student_type, :lastname, :firstname, :middlename, :suffix, :gender, :dob, :address, :email, :fb_account, :contact)";

        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([
            ':course' => $course, ':year_level' => $year_level, ':strand' => $strand, 
            ':student_type' => $student_type, ':lastname' => $lastname, ':firstname' => $firstname, 
            ':middlename' => $middlename, ':suffix' => $suffix, ':gender' => $gender, 
            ':dob' => $dob, ':address' => $address, ':email' => $email, 
            ':fb_account' => $fb_account, ':contact' => $contact
        ]);

        if($result){
            $_SESSION['success_message'] = "Record inserted successfully!";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCBS - Enrollment System</title>
    <link rel="shortcut icon" href="images/mcbs-logo.jpg" type="image/mcbs-logo">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="mcbs.css">
    <script src="mcbs.js"></script>
</head>

<body>

    <div class="header-section text-center animate__animated animate__fadeInDown">
        <div class="container d-flex align-items-center justify-content-center">
            <img src="images/mcbs-logo.jpg"
                style="height:100px; width:100px; border-radius: 50%; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.3);"
                alt="Logo" />

            <div class="ms-4 text-start">
                <h1 class="mb-0 fw-bold" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5); color: white;">Mother Chiara
                    Biagiotti School, Inc.</h1>
                <p class="mb-2 opacity-90 text-white" style="font-size: 1rem;">Brgy. Santol, Mataasnakahoy Batangas,
                    Mataasnakahoy, Philippines, 4223</p>

                <div>
                    <a href="https://www.facebook.com/motherchiarabiagiotti" target="_blank"
                        class="text-white text-decoration-none d-flex align-items-center"
                        style="font-size: 0.95rem; background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; display: inline-flex !important;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-facebook me-2" viewBox="0 0 16 16">
                            <path
                                d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                        </svg>
                        <span class="fw-bold">Mother Chiara Biagiotti School Official</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-card animate__animated animate__fadeInUp">

                    <div class="title-container">
                        <h3 class="form-title text-uppercase">ONLINE ENROLLMENT SYSTEM FOR MCBS</h3>
                    </div>

                    <form id="admissionForm" method="post" action="">
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Education Category</label>
                                <select id="Course" name="course" class="form-select" required
                                    onchange="handleCategoryChange()">
                                    <option value="">-- Choose Category --</option>
                                    <option value="Pre-Elementary">Pre-Elementary</option>
                                    <option value="Elementary">Elementary</option>
                                    <option value="High School">High School (JHS)</option>
                                    <option value="Senior High School">Senior High School (SHS)</option>
                                </select>
                            </div>
                            <div class="col-md-4" id="gradeLevelContainer" style="display: none;">
                                <label class="form-label">Grade Level</label>
                                <select id="YearLevel" name="year_level" class="form-select" required>
                                    <option value="">-- Choose Level --</option>
                                </select>
                            </div>

                            <div class="col-md-4" id="strandContainer" style="display: none;">
                                <label class="form-label text-success fw-bold">SHS Strand</label>
                                <select id="Strand" name="strand" class="form-select">
                                    <option value="">-- Choose Strand --</option>
                                    <option value="STEM">STEM (Science & Tech)</option>
                                    <option value="ABM">ABM (Accountancy & Business)</option>
                                    <option value="HUMSS">HUMSS (Humanities & Social Science)</option>
                                    <option value="GAS">GAS (General Academic)</option>
                                    <option value="TVL">TVL (Tech-Voc)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Student Type</label>
                                <select name="student_type" class="form-select" required>
                                    <option value="">-- Choose Type --</option>
                                    <option value="New">New Student</option>
                                    <option value="Old">Old Student</option>
                                    <option value="Returnee">Returnee</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="lastname" class="form-control" required
                                    oninput="capitalizeFirstLetter(this)">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="firstname" class="form-control" required
                                    oninput="capitalizeFirstLetter(this)">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" name="middlename" class="form-control"
                                    oninput="capitalizeFirstLetter(this)">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Suffix</label>
                                <input type="text" name="suffix" class="form-control" placeholder="e.g. Jr.">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Sex</label>
                                <div class="d-flex gap-3 pt-1">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Male" id="m"
                                            required>
                                        <label class="form-check-label" for="m">Male</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Female"
                                            id="f">
                                        <label class="form-check-label" for="f">Female</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Birthdate</label>
                                <input type="date" name="DOB" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="contact" class="form-control" maxlength="11"
                                    placeholder="09123456789" required oninput="validateNumber(this)">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Complete Address</label>
                            <input type="text" name="address" class="form-control"
                                placeholder="House No., Street, Barangay, City" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Facebook Profile Link</label>
                                <input type="text" name="fb_account" class="form-control"
                                    placeholder="facebook.com/yourname">
                            </div>
                        </div>

                        <button type="submit" name="submit" class="btn btn-submit text-white w-100 shadow-sm">
                            SUBMIT ENROLLMENT
                        </button>
                    </form>
                </div>

                <div class="mt-5 animate__animated animate__fadeInUp animate__delay-1s">
                    <h4 class="fw-bold mb-3 text-success">Recent Registrations (All Departments)</h4>
                    <div class="table-responsive table-custom">
                        <table class="table table-hover bg-white mb-0">
                            <thead>
                                <tr>
                                    <th class="py-3 px-3">Student Name</th>
                                    <th class="py-3">Type</th>
                                    <th class="py-3">Grade & Strand</th>
                                    <th class="py-3">Contact</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)) : ?>
                                <?php foreach ($users as $user) : ?>
                                <tr>
                                    <td class="py-3 px-3 fw-bold">
                                        <?= htmlspecialchars($user['lastname'] . ", " . $user['firstname']) ?>
                                    </td>
                                    <td class="py-3"><span class="badge badge-type">
                                            <?= htmlspecialchars($user['student_type']) ?>
                                        </span></td>
                                    <td class="py-3">
                                        <?= htmlspecialchars($user['course'] . " - " . $user['year_level']) ?>
                                        <?= !empty($user['strand']) ? " (".htmlspecialchars($user['strand']).")" : "" ?>
                                    </td>
                                    <td class="py-3">
                                        <?= htmlspecialchars($user['contact']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else : ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No applications received yet.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function handleCategoryChange() {
            const course = document.getElementById('Course').value;
            const gradeLevelContainer = document.getElementById('gradeLevelContainer');
            const yearLevelSelect = document.getElementById('YearLevel');
            const strandContainer = document.getElementById('strandContainer');
            const yearLevelSelectEl = document.getElementById('YearLevel');

            yearLevelSelectEl.innerHTML = '<option value="">-- Choose Level --</option>';

            if (course === "") {
                gradeLevelContainer.style.display = "none";
                strandContainer.style.display = "none";
                return;
            }

            gradeLevelContainer.style.display = "block";
            let options = [];

            if (course === "Pre-Elementary") {
                options = ["Nursery", "Kinder 1", "Kinder 2"];
                strandContainer.style.display = "none";
            } else if (course === "Elementary") {
                options = ["Grade 1", "Grade 2", "Grade 3", "Grade 4", "Grade 5", "Grade 6"];
                strandContainer.style.display = "none";
            } else if (course === "High School") {
                options = ["Grade 7", "Grade 8", "Grade 9", "Grade 10"];
                strandContainer.style.display = "none";
            } else if (course === "Senior High School") {
                options = ["Grade 11", "Grade 12"];
                strandContainer.style.display = "block";
            }

            options.forEach(opt => {
                let el = document.createElement("option");
                el.textContent = opt;
                el.value = opt;
                yearLevelSelectEl.appendChild(el);
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.querySelector('.btn-submit');

            if (btn) {
                btn.addEventListener('click', function (event) {
                    const form = btn.closest('form');

                    if (form.checkValidity()) {
                        alert("Registration Successfully!");
                    } else {
                        console.log("Form is incomplete.");
                    }
                });
            }
        });
    </script>

</body>

</html>