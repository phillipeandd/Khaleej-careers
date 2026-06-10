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
       color: white !important;
    }
    
#expTabs .nav-link {
    color: #000 !important;
}

#expTabs .nav-link.active {
    background-color: #07351a !important;
    color: #fff !important;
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
                    <li class="breadcrumb-item">Resume Writing</li>
                </ol>
            </nav>

            <!-- <div class="text-uppercase small fw-semibold text-theam-color mb-2">Service 01</div> -->

            <h1 class="display-5 fw-medium">Resume Writing</h1>

            <p class="text-muted fs-5">
                Positioned. Polished. Reviewed by recruiters who hire across the GCC.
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
                          
                        <div class="">
                            <img class="img-fluid" src="./images/resume writing.jpg" />
                        </div>
                        <!-- <div class="bg-white rounded-3 shadow-sm mx-auto position-relative"
                            style="width:170px;height:230px;">

                            <div class="position-absolute top-0 start-0 m-3 bg-success rounded-pill"
                                style="height:6px;width:70%;"></div>

                            <div class="position-absolute top-0 end-0 translate-middle bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                                style="width:38px;height:38px;">
                                📄
                            </div>

                            <div
                                class="position-absolute bottom-0 start-50 translate-middle-x mb-n2 bg-dark text-white small px-2 py-1 rounded-pill">
                                ATS - 96
                            </div>

                        </div> -->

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
                        Your resume is often the first thing a recruiter sees, and in most cases, it decides whether you
                        move forward or get filtered out. With hundreds of applications for a single role, your CV needs
                        to do more than list your experience, it needs to clearly position you for the job you're
                        targeting. When we craft your resume, we don't just write, it's a strategic process. Each
                        document is aligned to your target industry, built with the right keywords to pass Applicant
                        Tracking Systems (ATS), and structured based on what recruiters actually look for.
                    </p>
                    <p>
                        Your resume is reviewed by industry experts and some of the top recruiters across the GCC and
                        Middle East, ensuring it's not just polished, but aligned with real hiring expectations. We
                        focus on presenting your achievements clearly, structuring your experience the right way, and
                        making sure your profile stands out in a competitive market. The end result is a resume that
                        gives you a stronger chance of getting shortlisted and moving forward in the hiring process.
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
                                <span>ATS-aligned keyword mapping for your target industry</span>
                            </div>

                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Reviewed by senior recruiters across GCC & Middle East</span>
                            </div>

                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Achievement-led structure based on real hiring patterns</span>
                            </div>

                            <div class="col-md-6 d-flex gap-2">
                                <span class="check">✓</span>
                                <span>Two rounds of refinement included</span>
                            </div>
                        </div>
                    </div>

                    <!-- NAV -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="./leadership-aid.php" class="text-decoration-none d-block">
                                <div class="bg-soft p-3 rounded-4 border h-100">
                                    <small class="text-muted text-uppercase">← Previous</small>
                                    <div>Leadership Aid</div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 text-md-end">
                            <a href="./linkedin-optimization.php" class="text-decoration-none d-block">
                                <div class="bg-soft p-3 rounded-4 border h-100">
                                    <small class="text-muted text-uppercase">Next →</small>
                                    <div>LinkedIn Optimization</div>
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