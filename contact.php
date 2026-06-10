<?php include './utils/sendMail.php'; ?>
<?php
require_once './includes/job-apply-handler.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Khaleej Careers</title>
  <link rel="icon" type="image/x-icon" href="images/favicon.ico.jpeg">

  <link rel="stylesheet" href="./about-us.css">
  <link rel="stylesheet" href="./includes/css/global.css">

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .text-theam-color {
      color: #07351a !important;
    }

    .bg-theam-color {
      background-color: #07351a !important;
    }

    /* Loader */
    .overlay-loader {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(255, 255, 255, 0.6);
      justify-content: center;
      align-items: center;
      z-index: 9999;
      flex-direction: column;
    }

    .spinner-loader {
      width: 50px;
      height: 50px;
      border: 6px solid #ddd;
      border-top: 6px solid #07351a;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-bottom: 10px;
    }

    @keyframes spin {
      from {
        transform: rotate(0deg);
      }

      to {
        transform: rotate(360deg);
      }
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <div id="navbar"></div>

  <!-- LOADER -->
  <div class="overlay-loader" id="overlay-loader">
    <div class="spinner-loader"></div>
    <div>Processing...</div>
  </div>

  <section>

    <div class="row py-5">
      <div class="container col-lg-8 col-10">
        <div class="row col-lg-10 mx-auto">
          <div class="mb-3">
            <small class="text-uppercase fw-semibold letter-spacing text-theam-color">Contact Us</small>
          </div>

          <h1 class="display-4 fw-normal mb-5">
            Built around <span class="text-theam-color fst-italic">people</span> who take
            their careers seriously.
          </h1>
        </div>
      </div>
    </div>

    <div class="row about-section py-5">
      <div class="container col-lg-8 col-10 py-5">

        <div class="row justify-content-center mb-5">
          <div class="col-lg-10">
            <div class="row g-4">

              <!-- LEFT INFO -->
              <div class="col-md-5">
                <div class="p-4 rounded-4 shadow-sm bg-white mb-3">
                  <i class="bi bi-envelope fs-4 text-theam-color"></i>
                  <p class="text-muted small mt-2 mb-1">EMAIL</p>
                  <h6 class="mb-0">info@khaleejcareers.com</h6>
                </div>

                <div class="p-4 rounded-4 shadow-sm bg-white mb-3">
                  <i class="bi bi-telephone fs-4 text-theam-color"></i>
                  <p class="text-muted small mt-2 mb-1">PHONE</p>
                  <h6 class="mb-0">+91 9038970462</h6>
                </div>

                <div class="p-4 rounded-4 shadow-sm bg-white">
                  <i class="bi bi-geo-alt fs-4 text-theam-color"></i>
                  <p class="text-muted small mt-2 mb-1">REGION</p>
                  <h6 class="mb-0">GCC · Middle East</h6>
                </div>
              </div>

              <!-- FORM -->
              <div class="col-md-7">
                <div class="p-4 p-md-5 rounded-4 shadow-sm bg-white">

                  <form method="POST" id="send">
                    <div class="row g-3">

                      <div class="col-md-6">
                        <label class="small text-muted">NAME</label>
                        <input name="name_contact" type="text" class="form-control rounded-3" required>
                      </div>

                      <div class="col-md-6">
                        <label class="small text-muted">EMAIL</label>
                        <input name="email" type="email" class="form-control rounded-3" required>
                      </div>

                      <div class="col-12">
                        <label class="small text-muted">PHONE</label>
                        <input name="phone" type="text" class="form-control rounded-3">
                      </div>

                      <div class="col-12">
                        <label class="small text-muted">MESSAGE</label>
                        <textarea name="message" class="form-control rounded-3" rows="4" required></textarea>
                      </div>

                      <div class="col-12 mt-3">
                        <button type="submit" name="sendbtn"
                          class="btn bg-theam-color text-white px-4 py-2 rounded-pill">
                          <i class="bi bi-send"></i> Send Message
                        </button>
                      </div>

                    </div>
                  </form>

                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>

  </section>

  <div id="footer"></div>

  <!-- LOAD NAV + FOOTER -->
<script src="./includes/main.js"></script>

  <!-- LOADER SCRIPT -->
  <script>
    document.getElementById("send").addEventListener("submit", function (e) {
      e.preventDefault();

      document.getElementById("overlay-loader").style.display = "flex";

      setTimeout(() => {
        e.target.submit();
      }, 600);
    });
  </script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["name_contact"]) {
    $name    = $_POST["name_contact"];
    $message = $_POST["message"];
    $email   = $_POST["email"];
    $phone   = $_POST["phone"];
    $toEmail = "khaleejcareersllp@gmail.com";
    if ($name && $message && $email) {

        $subject = "Enquiry from " . $name;
        $body    = "Name: $name <br> Phone: $phone <br> Email: $email <br> Message: $message";

        $status = sendMail($toEmail, $subject, $body);

        if ($status) {
            echo '<script>
              Swal.fire({
                title: "Success",
                text: "Thank you! Message sent.",
                icon: "success"
              });
            </script>';
        } else {
            echo '<script>
              Swal.fire({
                title: "Error",
                text: "Mail failed!",
                icon: "error"
              });
            </script>';
        }
    }
}
?>

</body>
</html>