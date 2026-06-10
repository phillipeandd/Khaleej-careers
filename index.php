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
  <link rel="stylesheet" href="./index.css">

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


    .search-field {
      position: relative;
      min-width: 130px;
    }

    .search-field i {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      color: #6c757d;
      font-size: 14px;
    }

    .search-field .form-control {
      padding-left: 35px;
      box-shadow: none;
    }

    @media(max-width:768px) {
      .search-box {
        flex-direction: column;
        align-items: stretch !important;
      }

      .search-field {
        width: 100%;
        border-right: 0 !important;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 10px;
      }

      .search-btn {
        width: 100% !important;
      }
    }


   .headline-highlight{
    position: relative;
    display: inline-block;
    z-index: 1;
  }

  .headline-highlight::after{
    content: "";
    position: absolute;
    left: 0;
    bottom: 8px;
    width: 100%;
    height: 14px;
    background: #f3df95;
    z-index: -1;
    border-radius: 4px;
  }

  @media(max-width:768px){
    .headline-highlight::after{
      height: 10px;
      bottom: 4px;
    }
  }

</style>
</head>

<body>


  <div id="navbar"></div>


  <!-- ===== HERO SECTION ===== -->
  <section class="hero-section py-5 m-0">
    <div class="container py-5">
      <div class="row align-items-center g-5">

        <!-- LEFT CONTENT -->
        <div class="col-lg-6">

          <span class="badge bg-light text-theam-color border rounded-pill px-3 py-2 fs-6" style="font-weight: 400">
            <!-- ✨ TRUSTED BY PROFESSIONALS -->
             ✨ Trusted by professionals across GCC
          </span>

          <h1 class="fw-bold mt-3 display-5">
            Find the right <br> <span class="headline-highlight text-theam-color"> opportunities, </span><br>
            not just job listings.
            <!-- Start being <span class="text-theam-color fst-italic">positioned.</span> -->
          </h1>

          <p class="text-muted mt-3">
            Khaleej Careers is a strategic career platform for mid, senior and leadership professionals across UAE, KSA,
            Qatar, Oman, Bahrain and Kuwait. Built around visibility, positioning and the hidden job market not the noise.
          </p>

          <!-- SEARCH (FIXED INLINE) -->
          <div class="bg-white shadow d-flex align-items-center gap-2 p-2 mt-4 search-box">

            <!-- Job Title -->
            <div class="search-field border-end">
              <i class="bi bi-search"></i>
              <input type="text" class="form-control border-0" placeholder="Job title">
            </div>

            <!-- Location -->
            <div class="search-field border-end">
              <i class="bi bi-geo-alt"></i>
              <input type="text" class="form-control border-0" placeholder="Location">
            </div>

            <!-- Experience -->
            <div class="search-field border-end">
              <i class="bi bi-briefcase"></i>
              <input type="text" class="form-control border-0" placeholder="Experience">
            </div>

            <!-- Button -->
            <div>
              <a href="./job.php" class="btn btn-success rounded-5 search-btn" style="width:150px;">
                Search Jobs →
              </a>
            </div>

          </div>

          <!-- BUTTONS -->
          <div class="mt-3 d-flex flex-wrap gap-2">
            <button class="btn btn-success text-white rounded-pill px-4"             
              data-bs-toggle="modal"
              data-bs-target="#applyJobModal"
              >Upload your CV</button>
            <button class="btn btn-outline-secondary rounded-pill px-4">
              Browse curated jobs →
            </button>
          </div>

          <!-- STATS -->
          <!-- STATS -->
          <div class="row mt-4 text-center text-md-start g-4">

            <div class="col-4">
              <div class="d-flex align-items-center gap-2 justify-content-center justify-content-md-start">
                <i class="bi bi-globe2 fs-4 text-theam-color"></i>
                <div class="stat fs-3 fw-semibold text-theam-color">1.3M+</div>
              </div>
              <small class="text-muted">Professionals</small>
            </div>

            <div class="col-4">
              <div class="d-flex align-items-center gap-2 justify-content-center justify-content-md-start">
                <i class="bi bi-bar-chart-line fs-4 text-theam-color"></i>
                <!-- <div class="stat fs-3 fw-semibold text-theam-color">~90%</div> -->
                <div class="stat fs-3 fw-semibold text-theam-color">480+</div>

              </div>
              <small class="text-muted">Verified recruiters</small>
            </div>

            <div class="col-4">
              <div class="d-flex align-items-center gap-2 justify-content-center justify-content-md-start">
                <i class="bi bi-geo-alt fs-4 text-theam-color"></i>
                <div class="stat fs-3 fw-semibold text-theam-color">6</div>
              </div>
              <small class="text-muted">Countries</small>
            </div>

          </div>

        </div>

        <!-- RIGHT IMAGE -->
        <div class="col-lg-6 text-center position-relative">

          <div class="hero-img-card pt-2">

            <!-- Image -->
            <img src="./images/homepageprofile.png" class="img-fluid" alt="profile">



          </div>

          <!-- Floating Card 1 -->
          <div class="floating-card card-1">
            <!-- <div class="fw-semibold">Match score</div>
              <div class="fs-5 fw-bold">92%</div>
              <small>via role brief</small> -->

            <div class="container">
              <div class="row g-4 justify-content-center">

                <!-- Card 1 -->
                <div class="col-12">
                  <div class="card card-green p-2 shadow border-0 rounded-4 text-start">
                    <small class="text-uppercase opacity-75"><i class="bi bi-file-earmark-check"></i> Resume
                      Parsed</small>
                    <h6 class="mt-1 mb-0">Match score</h6>

                    <h2 class="fw-bold m-0 text-white">92%</h2>
                    <small class="opacity-75">vs role brief</small>

                    <div class="progress mb-2" style="height: 6px;">
                      <div class="progress-bar" style="width: 92%"></div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                      <span class="badge-soft">Strategy</span>
                      <span class="badge-soft">SaaS</span>
                      <span class="badge-soft bg-white text-dark">+3 more</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Floating Card 2 -->
          <div class="floating-card card-2">
            <!-- <div class="fw-semibold">Career • Recruiter</div>
              <small>"Profile fits a Lead PM role"</small> -->

            <!-- Card 2 -->

            <div class="container">
              <div class="row g-4 justify-content-center"></div>
              <div class="col-12">
                <div class="card card-light p-2 shadow border-0 bg-white rounded-4">
                  <div class="d-flex justify-content-between align-items-start">
                    <div class="bg-theam-color rounded-circle align-items-center justify-content-center d-flex"
                      style="width: 40px; height: 40px">
                      <i class="bi bi-briefcase fs-5 text-white"></i>
                    </div>
                    <div class="text-start">
                      <h6 class="mb-0"> Careem · Recruiter</h6>
                      <small class="text-muted">Reached out · 2m ago</small>
                    </div>
                    <div class="align-items-center justify-content-center d-flex" style="width: 40px; height: 40px">
                      <span class="badge bg-theam-color text-white">NEW</span>
                    </div>
                  </div>

                  <p class="mt-3 mb-4 text-muted" style="text-align: left;">
                    "Your profile fits a Lead PM role we're hiring for in Riyadh."
                  </p>

                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-pill px-3">Decline</button>
                    <button class="btn btn-accept px-3 btn-success rounded-pill">Accept →</button>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>

    </div>
    </div>
  </section>



   

  <!-- ===== BRAND LOGO SECTION ===== -->
  <section class="brand-logo-section py-4">

    <div class="container mb-4 text-center">
      <h2 class="fw-bold">Candidates Hired in</h2>
     
    </div>

    <div class="brand-logo-slider">

      <div class="brand-logo-track">

        <!-- Repeat Logos -->
        <div class="brand-logo-item">
          <img src="./images/logo/aaibofficial_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/alkhayyatinvestments_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/amd_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/azadea grp.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/bakerhughes_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/bristol_myers_squibb_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/ceva_logistics_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/dp_world_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/DSV.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/emaar.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/fedex_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/indoramaventures_logo.jpeg" alt="logo">
        </div>

        <!-- Duplicate for smooth infinite scroll -->

        <div class="brand-logo-item">
          <img src="./images/logo/johnson__johnson_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/lifepharmacy_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/maaden_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/majid_al_futtaim_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/mashreq_uae_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/novo_nordisk_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/roche_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/Saudi aramco.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/sdaia.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/siemens_energy_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/spicejet_limited_logo.jpeg" alt="logo">
        </div>

        <div class="brand-logo-item">
          <img src="./images/logo/stc_logo.jpeg" alt="logo">
        </div>

      </div>

    </div>

  </section>




  <!-- ===== CATEGORY SECTION ===== -->
  <section class="category-section py-5 mt-5" style="display: none;">
    <div class="container">

      <!-- HEADER -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
          <h2 class="fw-bold">Browse by Category</h2>
          <p class="text-muted">Explore opportunities across high-growth industries.</p>
        </div>

        <button class="btn btn-outline-secondary rounded-3 mt-2 mt-md-0">
          View All Categories <i class="bi bi-arrow-right"></i>
        </button>
      </div>

      <!-- CARDS -->
      <div class="row g-4">

        <!-- CARD -->
        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-laptop fs-4"></i>
            </div>
            <div class="fw-semibold">Technology</div>
            <small class="text-muted">1.2k+ open positions</small>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-heart-pulse fs-4"></i>
            </div>
            <div class="fw-semibold">Healthcare</div>
            <small class="text-muted">850+ open positions</small>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-graph-up fs-4"></i>
            </div>
            <div class="fw-semibold">Finance</div>
            <small class="text-muted">640+ open positions</small>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-megaphone fs-4"></i>
            </div>
            <div class="fw-semibold">Marketing</div>
            <small class="text-muted">420+ open positions</small>
          </div>
        </div>

        <!-- remaining cards same as your original -->

      </div>

      <!-- CARDS -->
      <div class="row g-4 mt-3">

        <!-- CARD -->
        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-laptop fs-4"></i>
            </div>
            <div class="fw-semibold">Technology</div>
            <small class="text-muted">1.2k+ open positions</small>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-heart-pulse fs-4"></i>
            </div>
            <div class="fw-semibold">Healthcare</div>
            <small class="text-muted">850+ open positions</small>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-graph-up fs-4"></i>
            </div>
            <div class="fw-semibold">Finance</div>
            <small class="text-muted">640+ open positions</small>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="category-card bg-white shadow-sm rounded-4 p-4 text-center h-100">
            <div class="icon-box rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-megaphone fs-4"></i>
            </div>
            <div class="fw-semibold">Marketing</div>
            <small class="text-muted">420+ open positions</small>
          </div>
        </div>

        <!-- remaining cards same as your original -->

      </div>
    </div>
  </section>

  <section class="jobs-section py-5" style="display: none;">
    <div class="container">

      <!-- Header -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
          <h2 class="fw-bold">Featured Opportunities</h2>
          <p class="text-muted mb-0">Hand-picked positions from companies actively hiring.</p>
        </div>
        <a href="#" class="text-theam-color text-decoration-none mt-2 mt-md-0">
          View All Jobs <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <!-- Cards -->
      <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-md-6">
          <div class="job-card bg-white shadow-sm p-4 h-100">

            <div class="d-flex align-items-start mb-3">
              <div class="job-icon rounded d-flex align-items-center justify-content-center me-3">
                <i class="bi bi-building"></i>
              </div>
              <div>
                <h6 class="fw-semibold mb-0">Senior React Developer</h6>
                <small class="text-muted">TechFlow Solutions</small>
              </div>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-2">
              <span><i class="bi bi-geo-alt"></i> San Francisco, CA</span>
              <span><i class="bi bi-currency-dollar"></i> $120k - $160k</span>
            </div>

            <div class="mb-3">
              <span class="tag me-2">Full-time</span>
              <span class="tag tag-outline">Senior</span>
            </div>

            <p class="text-muted small">
              Join our team to build cutting-edge web applications using React and modern JavaScript frameworks.
            </p>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
              <a href="#" class="text-theam-color text-decoration-none">View Details</a>
              <i class="bi bi-arrow-right text-theam-color"></i>
            </div>

          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-6">
          <div class="job-card bg-white shadow-sm p-4 h-100">

            <div class="d-flex align-items-start mb-3">
              <div class="job-icon rounded d-flex align-items-center justify-content-center me-3">
                <i class="bi bi-building"></i>
              </div>
              <div>
                <h6 class="fw-semibold mb-0">Product Manager</h6>
                <small class="text-muted">Meridian Labs</small>
              </div>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-2">
              <span><i class="bi bi-geo-alt"></i> Remote</span>
              <span><i class="bi bi-currency-dollar"></i> $95k - $135k</span>
            </div>

            <div class="mb-3">
              <span class="tag me-2">Full-time</span>
              <span class="tag tag-outline">Mid</span>
            </div>

            <p class="text-muted small">
              Lead product strategy and development for our innovative SaaS platform.
            </p>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
              <a href="#" class="text-theam-color text-decoration-none">View Details</a>
              <i class="bi bi-arrow-right text-theam-color"></i>
            </div>

          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-6">
          <div class="job-card bg-white shadow-sm p-4 h-100">

            <div class="d-flex align-items-start mb-3">
              <div class="job-icon rounded d-flex align-items-center justify-content-center me-3">
                <i class="bi bi-building"></i>
              </div>
              <div>
                <h6 class="fw-semibold mb-0">UX Designer</h6>
                <small class="text-muted">Coastal Digital</small>
              </div>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-2">
              <span><i class="bi bi-geo-alt"></i> New York, NY</span>
              <span><i class="bi bi-currency-dollar"></i> $87k - $124k</span>
            </div>

            <div class="mb-3">
              <span class="tag me-2">Full-time</span>
              <span class="tag tag-outline">Mid</span>
            </div>

            <p class="text-muted small">
              Create beautiful, user-centered designs for web and mobile applications.
            </p>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
              <a href="#" class="text-theam-color text-decoration-none">View Details</a>
              <i class="bi bi-arrow-right text-theam-color"></i>
            </div>

          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-6">
          <div class="job-card bg-white shadow-sm p-4 h-100">

            <div class="d-flex align-items-start mb-3">
              <div class="job-icon rounded d-flex align-items-center justify-content-center me-3">
                <i class="bi bi-building"></i>
              </div>
              <div>
                <h6 class="fw-semibold mb-0 text-theam-color">DevOps Engineer</h6>
                <small class="text-muted">CloudScale Inc</small>
              </div>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-2">
              <span><i class="bi bi-geo-alt"></i> Austin, TX</span>
              <span><i class="bi bi-currency-dollar"></i> $105k - $145k</span>
            </div>

            <div class="mb-3">
              <span class="tag me-2">Full-time</span>
              <span class="tag tag-outline">Senior</span>
            </div>

            <p class="text-muted small">
              Build and maintain scalable cloud infrastructure for high-traffic applications.
            </p>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
              <a href="#" class="text-theam-color text-decoration-none">View Details</a>
              <i class="bi bi-arrow-right text-theam-color"></i>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="how-section py-5 text-center">
    <div class="container py-5 mt-5">

      <!-- Header -->
      <h2 class="fw-bold mb-2">How It Works</h2>
      <p class="text-muted mb-5">
        Your journey to a better career starts with three simple steps.
      </p>

      <!-- Steps -->
      <div class="row g-4">

        <!-- Step 1 -->
        <div class="col-md-4 col-sm-6">
          <div class="step-card bg-white shadow-sm p-4 position-relative h-100">
            <div class="step-number">01</div>
            <div class="step-icon rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-file-earmark-arrow-up fs-4"></i>

            </div>
            <h6 class="fw-semibold">CV Uploaded</h6>
            <p class="text-muted small mb-0">
              Share your profile securely. We capture your experience, role focus and target geography.
            </p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="col-md-4 col-sm-6">
          <div class="step-card bg-white shadow-sm p-4 position-relative h-100">
            <div class="step-number">02</div>
            <div class="step-icon rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-search fs-4"></i>

            </div>
            <h6 class="fw-semibold">Analyzing & Positioning</h6>
            <p class="text-muted small mb-0">
              Our team and AI engine reposition your profile for ATS, recruiter search and decision-makers.
            </p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="col-md-4 col-sm-6">
          <div class="step-card bg-white shadow-sm p-4 position-relative h-100">
            <div class="step-number">03</div>
            <div class="step-icon rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-person-plus fs-4"></i>

            </div>
            <h6 class="fw-semibold">Jobs Matched & Delivered</h6>
            <p class="text-muted small mb-0">
              Curated opportunities including hidden mandates surface to you and to recruiters who matter.
            </p>
          </div>
        </div>

        <!-- Step 4 -->
        <!-- <div class="col-md-3 col-sm-6">
          <div class="step-card bg-white shadow-sm p-4 position-relative h-100">
            <div class="step-number">04</div>
            <div class="step-icon rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
              <i class="bi bi-send fs-4"></i>
            </div>
            <h6 class="fw-semibold">Apply Easily</h6>
            <p class="text-muted small mb-0">
              Send your application to companies with a single click.
            </p>
          </div>
        </div> -->

      </div>
    </div>
  </section>




  <!-- ===== SERVICES ===== -->
  <section class="services-section py-5">
    <div class="container">

      <!-- Header -->
      <div class="row align-items-center mb-5">
        <div class="col-lg-7">
          <small class="service-tag text-theam-color d-block mb-2">CAREER SOLUTIONS</small>
          <h2 class="fw-bold">
            Five services. One <em>strategic</em> objective.
          </h2>
        </div>
        <div class="col-lg-5 text-muted">
          Each engagement is built around positioning, visibility and access — not volume.
        </div>
      </div>

      <!-- Cards -->
      <div class="row g-4">

        <!-- Card 1 -->

        <div class="col-md-6 col-lg-4">
          <a href="/resume-writing.php" class="text-decoration-none">
            <div class="service-card position-relative">
              <div class="arrow">↗</div>
              <small class="service-tag text-theam-color">SERVICE 01</small>
              <h5 class="mt-2 text-black">Resume Writing</h5>
              <p class="text-muted small mb-0">
                Recruiter Compatible, ATS Friendly. Reviewed by TA Experts who hire across the GCC.
                <!-- Positioned. Polished. Reviewed by recruiters who hire across the GCC. -->
              </p>
            </div>
          </a>
        </div>


        <!-- Card 2 -->
        <div class="col-md-6 col-lg-4">
          <a href="/linkedin-optimization.php" class="text-decoration-none">
            <div class="service-card position-relative">
              <div class="arrow">↗</div>
              <small class="service-tag text-theam-color">SERVICE 02</small>
              <h5 class="mt-2 text-black">LinkedIn Optimization</h5>
              <p class="text-muted small mb-0">
                SEO profile that surfaces in the right searches, at the right time and position you on top.
              </p>
            </div>
          </a>
        </div>

        <!-- Card 3 -->
        <div class="col-md-6 col-lg-4">
          <a href="/interview-preparation.php" class="text-decoration-none">
            <div class="service-card position-relative">
              <div class="arrow">↗</div>
              <small class="service-tag text-theam-color">SERVICE 03</small>
              <h5 class="mt-2 text-black">Interview Preparation</h5>
              <p class="text-muted small mb-0">
                Walk into the room with a clear narrative and a stronger presence.
              </p>
            </div>
          </a>
        </div>

        <!-- Card 4 -->
        <div class="col-md-6 col-lg-4">
          <a href="/career-navigator.php" class="text-decoration-none">
            <div class="service-card position-relative">
              <div class="arrow">↗</div>
              <small class="service-tag text-theam-color">SERVICE 04</small>
              <h5 class="mt-2 text-black">Career Navigator</h5>
              <p class="text-muted small mb-0">
                Stop applying. Start positioning yourself with the right connections and references.
              </p>
            </div>
          </a>
        </div>

        <!-- Card 5 -->
        <div class="col-md-6 col-lg-4">
          <a href="/leadership-aid.php" class="text-decoration-none">
            <div class="service-card position-relative">
              <div class="arrow">↗</div>
              <small class="service-tag text-theam-color">SERVICE 05</small>
              <h5 class="mt-2 text-black">Leadership Aid</h5>
              <p class="text-muted small mb-0">
                An end-to-end positioning programme for senior & C-suite professionals.
              </p>
            </div>
          </a>
        </div>

      </div>

    </div>
  </section>


  <section class="hero-section py-5 bg-white">
    <div class="container">
      <div class="row align-items-center g-5">

        <!-- LEFT CONTENT -->
        <div class="col-lg-6">
          <p class="eyebrow">LEADERSHIP AID</p>

          <h1 class="hero-title">
            Leadership AID Empowering Smarter Leadership Decisions
          </h1>

          <p class="hero-desc">

            Leadership AID is designed to help organizations strengthen decision-making, improve team performance, and
            drive business growth through intelligent leadership support solutions. By combining strategic insights,
            data-driven approaches, and modern technology, Leadership AID enables businesses to build confident leaders
            who can adapt, inspire, and lead effectively in a fast-changing business environment.
          </p>

          <ul class="feature-list">
            <li>Strategic Decision Support</li>
            <li>Enhanced Team Collaboration</li>
            <li>Performance-Driven Leadership</li>
            <li>Future-Ready Business Growth</li>
          </ul>

          <button class="btn btn-primary custom-btn">
            Start Now →
          </button>
        </div>

        <!-- RIGHT CARD -->
        <div class="col-lg-6">
          <div class="mock-card">

            <div class="card-header-text">
              <small>Leadership Track • Senior Sessions • Mock 14</small>
              <h5>Leadership Growth Program – Session 03</h5>
              <p>A practical leadership learning experience focused on decision-making, team collaboration, and strategic problem-solving for future-ready leaders.
              </p>
            </div>

            <div class="video-row">
              <div class="video-box bg-dark">
                 
                  <img src="./images/interview.jpeg" class="img-fluid w-100 h-100" />
              </div>

              <div class="chart-box">
                <!-- <div class="bars"></div>
                <span>YOU</span> -->
                <div>
                  <img src="./images/resume.jpg" class="img-fluid" />
                </div>
              </div>
            </div>

            <div class="progress-wrapper">
              <small>PROGRESS STATUS</small>
              <div class="progress">
                <div class="progress-bar" style="width: 60%"></div>
              </div>
            </div>

            <div class="question-box">
              <small>TODAY’S LEARNING TOPIC</small>
              <p>
                Discover effective leadership strategies to manage challenges, align teams, and achieve organizational goals with confidence
              </p>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="why-section py-5">
    <div class="container">

      <!-- Header -->
      <div class="mb-4">
        <h2 class="fw-bold">Why Choose Us</h2>
        <p class="text-muted mb-0">
          We build tools that empower your career growth, making the job hunt smoother and faster.
        </p>
      </div>

      <!-- Grid -->
      <div class="row g-4">

        <!-- Left Big Card -->
        <div class="col-lg-8">
          <div class="card-custom bg-green p-4 h-100 position-relative">
            <h5 class="fw-semibold">Smart Profile Matching</h5>
            <p class="small mb-0" style="max-width:400px;">
              Our advanced algorithms match your unique skills and experience with roles where you'll thrive,
              eliminating the noise.
            </p>
            <i class="bi bi-bullseye position-absolute top-0 end-0 m-4 fs-2 opacity-50"></i>
          </div>
        </div>

        <!-- Right Small Card -->
        <div class="col-lg-4">
          <div class="card-custom bg-white shadow-sm p-4 h-100">
            <div class="icon-box rounded d-flex align-items-center justify-content-center mb-3">
              <i class="bi bi-lightning"></i>
            </div>
            <h6 class="fw-semibold">1-Click Apply</h6>
            <p class="text-muted small mb-0">
              Save your resume once and apply to multiple positions instantly.
            </p>
          </div>
        </div>

        <!-- Bottom Left Card -->
        <div class="col-lg-4">
          <div class="card-custom bg-white shadow-sm p-4 h-100">
            <div class="icon-box rounded d-flex align-items-center justify-content-center mb-3">
              <i class="bi bi-shield-check"></i>
            </div>
            <h6 class="fw-semibold">Verified Employers</h6>
            <p class="text-muted small mb-0">
              Every company is vetted to ensure safe, legitimate opportunities.
            </p>
          </div>
        </div>

        <!-- Bottom Right Big Card -->
        <div class="col-lg-8">
          <div class="card-custom bg-green p-4 h-100 d-flex flex-column justify-content-center">
            <h5 class="fw-semibold">Real-time Job Alerts</h5>
            <p class="small">
              Never miss out. Get notified the second a relevant job is posted by your favorite companies.
            </p>
            <button class="btn btn-success btn-sm w-auto">Set Up Alerts</button>
          </div>
        </div>

      </div>
    </div>
  </section>






  <!-- ===== GCC JOBS ===== -->
  <section class="gcc-jobs-wrapper py-5" style="display: none;">
    <div class="container">

      <!-- Top Header -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-5">

        <div>
          <h2 class="fw-bold mb-2">
            1,030 active opportunities
          </h2>

          <p class="text-muted mb-0">
            across the Gulf's leading markets.
          </p>
        </div>

        <a href="#" class="gcc-view-btn mt-3 mt-md-0">
          View all jobs <i class="bi bi-arrow-right ms-1"></i>
        </a>

      </div>

      <!-- Job Grid -->
      <div class="row g-4">

        <!-- Job 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="gcc-job-box">

            <span class="gcc-job-badge">Mid-Level</span>

            <h4 class="fw-semibold mb-4">
              Senior Manager – Strategy
            </h4>

            <div class="text-muted mb-2">
              <i class="bi bi-briefcase me-2"></i>
              Confidential — Recruiter Engaged
            </div>

            <div class="text-muted">
              <i class="bi bi-geo-alt me-2"></i>
              Manama
            </div>

            <div class="gcc-job-line"></div>

            <div class="d-flex justify-content-between">
              <span class="fw-medium">Open for discussion</span>
              <a href="#" class="text-decoration-none text-dark">View</a>
            </div>

          </div>
        </div>

        <!-- Job 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="gcc-job-box">

            <span class="gcc-job-badge">Senior Management</span>

            <h4 class="fw-semibold mb-4">
              VP – HR
            </h4>

            <div class="text-muted mb-2">
              <i class="bi bi-building me-2"></i>
              NEOM
            </div>

            <div class="text-muted">
              <i class="bi bi-geo-alt me-2"></i>
              Doha
            </div>

            <div class="gcc-job-line"></div>

            <div class="d-flex justify-content-between">
              <span class="fw-medium">Open for discussion</span>
              <a href="#" class="text-decoration-none text-dark">View</a>
            </div>

          </div>
        </div>

        <!-- Job 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="gcc-job-box">

            <span class="gcc-job-badge">Senior Management</span>

            <h4 class="fw-semibold mb-4">
              Senior Director – Marketing
            </h4>

            <div class="text-muted mb-2">
              <i class="bi bi-briefcase me-2"></i>
              Confidential — Recruiter Engaged
            </div>

            <div class="text-muted">
              <i class="bi bi-geo-alt me-2"></i>
              Manama
            </div>

            <div class="gcc-job-line"></div>

            <div class="d-flex justify-content-between">
              <span class="fw-medium">Open for discussion</span>
              <a href="#" class="text-decoration-none text-dark">View</a>
            </div>

          </div>
        </div>

        <!-- Job 4 -->
        <div class="col-lg-4 col-md-6">
          <div class="gcc-job-box">

            <span class="gcc-job-badge">Leadership</span>

            <h4 class="fw-semibold mb-4">
              SVP – HR
            </h4>

            <div class="text-muted mb-2">
              <i class="bi bi-building me-2"></i>
              Al-Futtaim Group
            </div>

            <div class="text-muted">
              <i class="bi bi-geo-alt me-2"></i>
              Abu Dhabi
            </div>

            <div class="gcc-job-line"></div>

            <div class="d-flex justify-content-between">
              <span class="fw-medium">Open for discussion</span>
              <a href="#" class="text-decoration-none text-dark">View</a>
            </div>

          </div>
        </div>

        <!-- Job 5 -->
        <div class="col-lg-4 col-md-6">
          <div class="gcc-job-box">

            <span class="gcc-job-badge">Senior Management</span>

            <h4 class="fw-semibold mb-4">
              Director – Operations
            </h4>

            <div class="text-muted mb-2">
              <i class="bi bi-building me-2"></i>
              GEMS Education
            </div>

            <div class="text-muted">
              <i class="bi bi-geo-alt me-2"></i>
              Abu Dhabi
            </div>

            <div class="gcc-job-line"></div>

            <div class="d-flex justify-content-between">
              <span class="fw-medium">Open for discussion</span>
              <a href="#" class="text-decoration-none text-dark">View</a>
            </div>

          </div>
        </div>

        <!-- Job 6 -->
        <div class="col-lg-4 col-md-6">
          <div class="gcc-job-box">

            <span class="gcc-job-badge">Senior Management</span>

            <h4 class="fw-semibold mb-4">
              Senior Director – Technology
            </h4>

            <div class="text-muted mb-2">
              <i class="bi bi-briefcase me-2"></i>
              Confidential — Recruiter Engaged
            </div>

            <div class="text-muted">
              <i class="bi bi-geo-alt me-2"></i>
              Riyadh
            </div>

            <div class="gcc-job-line"></div>

            <div class="d-flex justify-content-between">
              <span class="fw-medium">Open for discussion</span>
              <a href="#" class="text-decoration-none text-dark">View</a>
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