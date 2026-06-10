<?php include './utils/sendMail.php'; ?>
<?php
require_once './includes/job-apply-handler.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

         <title>Khaleej Careers</title>
  <link rel="icon" type="image/x-icon" href="images/favicon.ico.jpeg">

    <link rel="stylesheet" href="./about-us.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .bg-light-custom {
            background: #efeeec;
        }

        .bg-soft {
            background: #f7f6f4;
        }

        .hero {
            background: #e9e9e9;
        }

        .check {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid #4b5d2a;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4b5d2a;
            flex-shrink: 0;
        }
         .text-theam-color{
      color: #07351a !important;
    } 

            .active{
       background-color: #07351a !important;
    }
    </style>
</head>

<body>
<div id="navbar"></div>
    <!-- HERO -->
    <section class="hero">
        <div class="container py-lg-4">

            <nav>
                <ol class="breadcrumb small text-uppercase">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item">Career Solutions</li>
                    <li class="breadcrumb-item">Leadership Aid</li>
                </ol>
            </nav>

            <!-- <div class="text-uppercase small fw-semibold text-theam-color mb-2">Service 05</div> -->

            <h1 class="display-5 fw-medium">Leadership Aid</h1>

            <p class="text-muted fs-5">
              An end-to-end positioning programme for senior & C-suite professionals.
            </p>

        </div>
    </section>


    <!-- RESUME SECTION -->
    <section class="bg-light-custom py-5">
        <div class="container py-lg-4">

            <div class="row g-4">

                <!-- LEFT -->
                <div class="col-lg-8">
                   <div>
                        <img src="./images/leadership aid.jpg" class="img-fluid" />
                    </div>
                </div>

                 
                 
                   <div class="col-lg-4" id="">

                   <div class="container py-5">
                        <div class="pricing-card mx-auto">

                            <!-- Tabs -->
                            <ul class="nav nav-pills nav-fill exp-tabs" id="expTabs">
                                <li class="nav-item">
                                    <button class="nav-link active"
                                            data-price="$199"
                                            data-month="$14/month">
                                        Exp: 0-4
                                        <span>Years</span>
                                    </button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link"
                                            data-price="$249"
                                            data-month="$24/month">
                                        Exp: 4-8
                                        <span>Years</span>
                                    </button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link"
                                            data-price="$299"
                                            data-month="$39/month">
                                        Exp: 8-15
                                        <span>Years</span>
                                    </button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link"
                                            data-price="$349"
                                            data-month="$49/month">
                                        Exp: 15+
                                        <span>Years</span>
                                    </button>
                                </li>
                            </ul>

                            <!-- Content -->
                            <div class="pricing-body">
                               <div class="pb-5"><span class="price b-2 fw-semibold" style="color: black; font-size: 35px;"> Select plan<br><span  id="price" class="price my-5">$189</span> </div>
                                <!-- <div id="month" class="month">$14/month</div> -->

                                <button class="buy-btn" data-bs-toggle="modal"
                        data-bs-target="#contactModal">
                                    Buy Now
                                </button>
                                <div>
                                    <div class="d-flex align-items-center justify-content-center gap-2 mt-2" style="font-size: 14px;">
                                        <i class="bi bi-shield-fill-check"></i>
                                        <span>100% Safe and secure payments with Khaleej Careers</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


<!-- Buy Now Popup -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title">
                    Plan Information
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body text-center py-4">

                <div style="font-size:50px;">📧</div>

                <h4 class="mt-3">
                    Contact Us
                </h4>

                <p class="text-muted mb-3">
                    Reach out to us for more details about this plan.
                </p>

                <a href="mailto:info@khaleeljcareers.com"
                   class="btn btn-primary rounded-pill px-4">
                    info@khaleeljcareers.com
                </a>

            </div>

            <div class="modal-footer justify-content-center border-0">
                <button type="button"
                    class="btn btn-secondary rounded-pill px-4"
                    data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>



<script>
        const tabs = document.querySelectorAll('#expTabs .nav-link');
    const price = document.getElementById('price');
    const month = document.getElementById('month');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {

            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            price.textContent = this.dataset.price;
            month.textContent = this.dataset.month;
        });
    });
</script>
                   </div>

                <!-- RIGHT -->
                <!-- <div class="col-lg-4">
                    <div class="bg-soft p-4 rounded-4 shadow-sm">Loading...</div>
                </div> -->

            </div>

            <!-- TEXT -->
            <div class="row mt-5">
                <div class="col-lg-8 text-muted fs-5" style="line-height:1.7;">
                    <p>
                       Leadership Aid is our most strategic engagement, built for senior leaders and executives moving toward their next major role. It is not a transactional service. It is a complete positioning programme that brings together resume strategy, LinkedIn optimization, executive branding, Career Navigator, and direct headhunter access under one mandate.
                    </p>
                    <p>
                        We craft multiple resume versions tailored to different functions and geographies, rebuild your LinkedIn around executive-level search behaviour, and position your profile in front of decision-makers and search firms shaping the hidden leadership market across the GCC and Middle East. The objective is simple: present you as the leader you already are, in the rooms where senior decisions get made.
                    </p>
                </div>
            </div>

        </div>
    </section>


    <!-- INCLUDED SECTION -->
    <section class="bg-light-custom py-5">
        <div class="container">

            <div class="row">
                <div class="col-lg-8">

                    <!-- CARD -->
                    <div class="bg-soft p-4 rounded-4 border mb-4">
                        <h5 class="mb-4">What's included</h5>

                        <div class="row g-3">
                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Multiple resume versions across functions & geographies</span>
                            </div>

                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Executive-level LinkedIn SEO optimization</span>
                            </div>

                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Career Navigator + dedicated headhunter access</span>
                            </div>

                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Personal brand & narrative positioning for hidden leadership roles</span>
                            </div>
                        </div>
                    </div>

                    <!-- NAV -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="./career-navigator.php" class="text-decoration-none d-block">
                                <div class="bg-soft p-3 rounded-4 border h-100">
                                    <small class="text-muted text-uppercase">← Previous</small>
                                    <div>Career Navigator</div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 text-md-end">
                            <a href="./resume-writing.php" class="text-decoration-none d-block">
                                <div class="bg-soft p-3 rounded-4 border h-100">
                                    <small class="text-muted text-uppercase">Next →</small>
                                    <div>Resume Writing</div>
                                </div>
                            </a>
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