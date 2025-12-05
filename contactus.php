<?php
$conn = new mysqli("localhost", "smartintro_db", "smartintro_db", "smartintro_db");
$result = $conn->query("SELECT * FROM customers");
?>

<!-- Add list -->
<?php
$conn = new mysqli("localhost", "smartintro_db", "smartintro_db", "smartintro_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM customers");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Company Information</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .action-btns {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .action-btn {
            padding: 5px 10px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 3px;
        }
        .status-active {
            color: #28a745;
            font-weight: 500;
        }
        .status-inactive {
            color: #dc3545;
            font-weight: 500;
        }
        .detail-label {
            font-weight: 600;
            color: #495057;
        }
        .social-link {
            color: #0d6efd;
            text-decoration: none;
        }
        .social-link:hover {
            text-decoration: underline;
        }
        .modal-social-icons {
            font-size: 1.2rem;
            margin-right: 8px;
            width: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>DASHMIN</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Jhon Doe</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="index.html" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="aboutus.html" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>About Us</a>
                    <a href="ourclients.html" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Our Clients</a>
                    <a href="contactus.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Contact Us</a>
                    <!-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Elements</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="button.html" class="dropdown-item">Buttons</a>
                            <a href="typography.html" class="dropdown-item">Typography</a>
                            <a href="element.html" class="dropdown-item">Other Elements</a>
                        </div>
                    </div> -->
                    <!-- <a href="widget.html" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Widgets</a>
                    <a href="form.html" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Forms</a>
                    <a href="table.html" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Tables</a>
                    <a href="aboutus.html" class="nav-item nav-link"><i class="fa fa-table me-2"></i>About Us</a>
                    <a href="chart.html" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Charts</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Pages</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="signin.html" class="dropdown-item">Sign In</a>
                            <a href="signup.html" class="dropdown-item">Sign Up</a>
                            <a href="404.html" class="dropdown-item">404 Error</a>
                            <a href="ablank.html" class="dropdown-item">Blank Page</a>
                            
                            
                        </div> -->
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all message</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notification</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Profile updated</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all notifications</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">John Doe</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">My Profile</a>
                            <a href="#" class="dropdown-item">Settings</a>
                            <a href="#" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Company Information Table Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row">
                    <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="mb-0">Company Information</h6>
                                <!-- <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Add New
                                </button> -->
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCompanyModal">+ Add New</button>
                                <!-- Add Company Modal -->
                        <div class="modal fade" id="addCompanyModal" tabindex="-1" aria-labelledby="addCompanyModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                            
                                <!-- Modal Header -->
                                <div class="modal-header">
                                <h5 class="modal-title" id="addCompanyModalLabel">Add New Company</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                
                                <!-- Modal Body With Form -->
                                 <!-- Modal Body With Form -->
                                <div class="modal-body">
                                    
                                    <form id="contactForm" action="submit.php" method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                        <label for="fullName">Full Name *</label>
                                        <input type="text" class="form-control" id="fullName" name="fullName" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                        <label for="email">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                        <label for="companyName">Company Name *</label>
                                        <input type="text" class="form-control" id="companyName" name="companyName" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                        <label for="companyDesignation">Company Designation *</label>
                                        <input type="text" class="form-control" id="companyDesignation" name="companyDesignation" required>
                                        </div>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="address">Address *</label>
                                        <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="profileImage">Upload Profile Image (optional)</label>
                                        <input type="file" class="form-control" id="profileImage" name="profileImage" accept="image/*">
                                    </div>
                                
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                        <label for="mobileNumber">Mobile Number *</label>
                                        <input type="text" class="form-control" id="mobileNumber" name="mobileNumber" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                        <label for="websiteName">Website Link</label>
                                        <input type="url" class="form-control" id="websiteName" name="websiteName">
                                        </div>
                                    </div>
                                
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                        <label for="facebookLink">Facebook Link</label>
                                        <input type="url" class="form-control" id="facebookLink" name="facebookLink">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                        <label for="tiktokLink">TikTok Link</label>
                                        <input type="url" class="form-control" id="tiktokLink" name="tiktokLink">
                                        </div>
                                    </div>
                                
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                        <label for="youtubeLink">YouTube Link</label>
                                        <input type="url" class="form-control" id="youtubeLink" name="youtubeLink">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                        <label for="linkedin">LinkedIn Link</label>
                                        <input type="url" class="form-control" id="linkedin" name="linkedin">
                                        </div>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="companyDescription">Company Short Description *</label>
                                        <textarea class="form-control" id="companyDescription" name="companyDescription" rows="3" required></textarea>
                                    </div>
                                
                                    <div class="text-end">
                                        <center><button type="submit" class="btn btn-success">Submit</button></center>
                                    </div>
                                    </form>
                                </div>

                                
                            </div>
                            </div>
                        </div> 
                            </div>
                            <div class="table-responsive">
                            <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Company</th>
                                    <th>Designation</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <!-- This code is add -->
                                <tbody>
                                    <?php
                                    $i = 1;
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $i . "</td>";
                                        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['company_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['company_designation']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['mobile_number']) . "</td>";
                                        echo "<td><span class='badge bg-success'>Active</span></td>";
                                        echo "<td>
                                            <div class='action-btns'>
                                                <button class='btn btn-primary btn-sm action-btn' onclick='viewRecord(" . json_encode($row) . ")'>
                                                    <i class='fas fa-eye'></i> View
                                                </button>
                                               <a href='create_nfc.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm action-btn'>
                <i class='fas fa-id-card'></i> Create NFC
            </a>
                                                <button class='btn btn-danger btn-sm action-btn' onclick='deleteRecord(" . $row['id'] . ")'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </div>
                                        </td>";
                                        echo "</tr>";

                                        $i++;
                                    }
                                    ?>
                                </tbody>
                                    <!-- This code is dealet -->
                                     <tbody>
            <?php
            $i = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $i . "</td>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['company_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['company_designation']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['mobile_number']) . "</td>";
                echo "<td><span class='badge bg-success'>Active</span></td>";
                echo "<td>
                        <div class='action-btns'>
                            <button class='btn btn-primary btn-sm action-btn' onclick='viewRecord(" . json_encode($row) . ")'><i class='fas fa-eye'></i> View</button>
                            <button class='btn btn-warning btn-sm action-btn'><i class='fas fa-edit'></i> Edit</button>
                            <button class='btn btn-danger btn-sm action-btn' onclick='deleteRecord(" . $row['id'] . ")'><i class='fas fa-trash'></i></button>
                        </div>
                      </td>";
                echo "</tr>";
                $i++;
            }
            ?>
        </tbody>
                                     
                </table>

                            </div>
                            <!-- Pagination -->
                            <nav aria-label="Page navigation" class="mt-3">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Company Information Table End -->

            <!-- View Details Modal -->
            <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="detailsModalLabel">
                                <i class="fas fa-building me-2"></i>Company Details
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><span class="detail-label">Full Name:</span> Md. Razibul Islam</p>
                                    <p><span class="detail-label">Company Name:</span> Muktomart</p>
                                    <p><span class="detail-label">Address:</span> Agrabad, Chittagong</p>
                                    <p><span class="detail-label">Mobile:</span> 01959297700</p>
                                    <p><span class="detail-label">Email:</span> razibulislamantor@gmail.com</p>
                                </div>
                                <div class="col-md-6">
                                    <p><span class="detail-label">Designation:</span> CEO</p>
                                    <p><span class="detail-label">Website:</span> muktomart.com</p>
                                    <p><span class="detail-label">Status:</span> <span class="badge bg-success">Active</span></p>
                                    <p><span class="detail-label">Last Updated:</span> <span id="detailLastUpdated"></span></p>
                                </div>
                            </div>
                            
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <i class="fas fa-info-circle me-2"></i>Company Description
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">New making NFC card</p>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header bg-light">
                                    <i class="fas fa-share-alt me-2"></i>Social Media Links
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p>
                                                <i class="fab fa-facebook-f modal-social-icons"></i> 
                                                <a href="https://www.facebook.com/" class="social-link" target="_blank">Facebook</a>
                                            </p>
                                            <p>
                                                <i class="fab fa-youtube modal-social-icons"></i> 
                                                <a href="https://www.facebook.com/" class="social-link" target="_blank">YouTube</a>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p>
                                                <i class="fab fa-linkedin-in modal-social-icons"></i> 
                                                <a href="https://www.facebook.com/" class="social-link" target="_blank">LinkedIn</a>
                                            </p>
                                            <p>
                                                <i class="fab fa-tiktok modal-social-icons"></i> 
                                                <a href="https://www.facebook.com/" class="social-link" target="_blank">TikTok</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Close
                            </button>
                            <button type="button" class="btn btn-primary" onclick="editRecord(1)">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- View Details Modal End -->

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved. 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            Designed By <a href="#">NFC</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    
    <script>
        // View record function
        function viewRecord(id) {
            // Set current date/time for last updated
            document.getElementById('detailLastUpdated').textContent = new Date().toLocaleString();
            
            // Show the modal
            var detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
            detailsModal.show();
        }
        
        // Edit record function
        function editRecord(id) {
            alert('Editing record with ID: ' + id);
            // Add your edit functionality here
        }
        
        // Delete record function
        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                alert('Record deleted with ID: ' + id);
                // Add your delete functionality here
            }
        }
        
        // Initialize tooltips
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
    <!-- Show From Button -->
    <script>
        function showForm() {
          document.getElementById("contactFormContainer").style.display = "block";
        }
      </script>

<script>
    $(document).ready(function () {
      $("#contactForm").on("submit", function (e) {
        e.preventDefault();
    
        var formData = new FormData(this);
    
        $.ajax({
          type: "POST",
          url: "submit.php",
          data: formData,
          contentType: false,
          processData: false,
          success: function (response) {
     
            $("#successMessage").removeClass("d-none");
    
          
            var myModal = bootstrap.Modal.getInstance(document.getElementById('addCompanyModal'));
            myModal.hide();
    
           
            $('#contactForm')[0].reset();
          },
          error: function () {
            alert("❌ Something went wrong. Please try again.");
          }
        });
      });
    });
    </script>
    <!-- Delete js -->
   <script>
        function deleteRecord(id) {
        if (confirm("Are you sure you want to delete this information?")) {
            fetch('delete.php?id=' + id)
                .then(response => response.text())
                .then(data => {
                    if (data.trim() === "success") {
                        alert(" The information has been deleted.");
                        location.reload(); 
                    } else {
                        alert("❌ There was a problem deleting the information.");
                    }
                });
        }
        }
</script>

</body>
</html>

