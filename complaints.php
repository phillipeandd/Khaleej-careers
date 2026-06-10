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

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .bg-success {
      background-color: #07351a !important;
    }

    .text-theam-color {
      color: #07351a !important;
    }

      body{
      background:#f5f3ee;
    }

    .complaint-box{
      max-width:720px;
    }

    .complaint-box h2,
    .complaint-box h3{
      color:#0b2f17;
      font-family:Georgia, serif;
    }

    .complaint-box p,
    .complaint-box li{
      color:#6e735f;
      line-height:1.8;
    }

    .complaint-box ul li::marker{
      color:#c8ccc2;
    }

    @media(max-width:768px){

      .complaint-box h2{
        font-size:32px !important;
      }

      .complaint-box h3{
        font-size:26px !important;
      }

      .complaint-box p,
      .complaint-box li{
        font-size:15px !important;
      }

    }

     .esc-section{
      background:#f5f3ee;
      padding:70px 15px;
    }

    .esc-card{
      max-width:720px;
      margin:auto;
      border-radius:20px;
    }

    .esc-input{
      height:52px;
      border-radius:12px;
      background:#faf9f6;
    }

    .esc-input:focus{
      box-shadow:none;
      border-color:#244600;
    }

    .esc-textarea{
      height:180px;
      resize:none;
    }

    .esc-btn{
      height:54px;
      border-radius:14px;
      background:#244600;
      border:none;
    }
  </style>
</head>

<body>
  <!-- ===== NAVBAR ===== -->

  <div id="navbar"></div>

    <section class="py-5">
    <div class="container py-lg-5">

      <div class="complaint-box mx-auto">

        <h1>
          Complaints & Escalation
        </h1>

        <p class="fs-5 mb-5">
          We hold ourselves to an executive standard. If you feel our services,
          communication, or positioning strategies have fallen short of this
          standard, we have a structured escalation path to address your concerns.
        </p>

        <h1>
          Our Commitment
        </h1>

        <ul class="ps-3 fs-5">

          <li class="mb-3">
            <strong class="text-dark">48-Hour Response:</strong>
            All formal complaints receive a preliminary response from a senior
            director within 48 hours.
          </li>

          <li class="mb-3">
            <strong class="text-dark">Objective Review:</strong>
            Escalations are reviewed independently of the consultant or concierge
            team member assigned to your profile.
          </li>

          <li>
            <strong class="text-dark">Confidentiality:</strong>
            Complaints are handled with the same strict confidentiality as your
            career data.
          </li>

        </ul>

      </div>

    </div>
  </section>

  <div id="footer"></div>
  <script src="./includes/main.js"></script>

</body>


</html>
