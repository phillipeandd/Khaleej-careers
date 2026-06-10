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

  .bg-success{
    background-color: #07351a !important;
  } 
  
  .text-theam-color{
      color: #07351a !important;
    } 
    
</style>
</head>
<body>
     <!-- ===== NAVBAR ===== -->
   
    <div id="navbar"></div> 

<section class="pt-3">

  <div class="row py-3">
  <div class="container col-lg-8 col-10">

    <div class="row col-lg-10 mx-auto">
    <!-- Top Label -->
    <div class="mb-3">
      <small class="text-uppercase text-theam-color fw-semibold letter-spacing">About Us</small>
    </div>

    <!-- Heading -->
    <h1 class="display-4 fw-normal mb-5">
      Built around <span class="text-theam-color fst-italic">people</span> who take
      their careers seriously.
    </h1>

    </div>


  </div>
  </div>
    
    <div class="row about-section py-5"> 
    <div class="container col-lg-8 col-10 py-5">
    <!-- Image -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-10">
        <img src="/images/about.jpg"
             class="img-fluid rounded-4 shadow-sm w-100"
             alt="Office Image">
      </div>
    </div>

    <!-- Content -->
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <p class="mb-4 text-muted">
          Khaleej Careers was founded in 2021 with a clear purpose, to support individuals who are serious about building and growing their careers. What started as a small initiative has grown into a trusted career support platform, working with professionals across the MENA and Southeast Asia regions.
        </p>

        <p class="mb-4 text-muted">
          We work closely with people at different stages of their careers. Some are just starting out. Some are looking for a change. Others are stepping into more senior roles. Wherever someone stands, we focus on giving them clear and honest support.
        </p>

        <p class="mb-4 text-muted">
          At Khaleej Careers, everything we do is practical and personalized. We help refine resumes, improve LinkedIn profiles, manage job applications, and prepare candidates for interviews.
        </p>

        <p class="text-muted">
          Khaleej Careers is not just a career service provider. It is a support system for people who are serious about taking the next step.
        </p>
      </div>
    </div>

    <!-- Stats -->
    <div class="row justify-content-center">
      <div class="col-lg-10 px-0">
     
        <div class="row px-0 justify-content-center text-center mt-5 g-4">
      <div class="col-md-4">
        <div class="stat-box p-4 rounded-4 h-100">
          <h2 class="fw-semibold mb-1 text-theam-color">2021</h2>
          <small class="text-uppercase text-muted">Founded</small>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-box p-4 rounded-4 h-100">
          <h2 class="fw-semibold mb-1 text-theam-color">MENA</h2>
          <small class="text-uppercase text-muted">Region Focus</small>
        </div>
      </div>

      <div class="col-md-4">
        <div class="stat-box p-4 rounded-4 h-100">
          <h2 class="fw-semibold mb-1 text-theam-color">Senior+</h2>
          <small class="text-uppercase text-muted">Specialisation</small>
        </div>
      </div>
      </div>
      </div>
    </div>
    </div>

    </div>


</section>



<div id="footer"></div>
<script src="./includes/main.js"></script>

</body>
</html>