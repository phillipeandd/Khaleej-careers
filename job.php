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
  <link rel="stylesheet" href="/includes/global.css">
  <link rel="stylesheet" href="./job.css">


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

    .form-control:focus,
    .form-select:focus {
      box-shadow: none;
      border-color: #07351a;
    }

    .btn-success {
      background-color: #8a9478;
      border: none;
    }

    .btn-success:hover {
      background-color: #07351a;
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

  <!-- ===== NAVBAR ===== -->
  <div id="navbar"></div>

  <!-- LOADER -->
  <div class="overlay-loader" id="overlay-loader">
    <div class="spinner-loader"></div>
    <div>Processing...</div>
  </div>

  <section>

    <div class="row pt-5">
      <div class="container col-lg-8 col-10">

        <div class="row col-lg-10 mx-auto">
          <!-- Top Label -->
          <div class="mb-3">
            <small class="text-uppercase fw-semibold letter-spacing text-theam-color">Find Jobs</small>
          </div>

          <!-- Heading -->
          <h1 class="display-4 fw-normal mb-3">
            curated roles across the GCC
          </h1>

          <p class="text-muted fs-5">
            Senior, leadership and selectively mid-level mandates. Many are confidential — <br> positioned for the
            candidates we represent.
          </p>

        </div>


      </div>
    </div>

    <div class="row about-section py-5" style="display: none;">
      <div class="container col-lg-8 col-10 py-5">




        <div class="row justify-content-center mb-5">
          <div class="col-lg-10">
            <div class="row g-4">

              <div class="w-100">


                <div class="bg-white shadow-sm rounded-4 p-3 d-flex flex-wrap align-items-center gap-3">

                  <!-- Search -->
                  <div class="flex-grow-1 d-flex align-items-center border rounded-3 px-3 py-2">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" class="form-control border-0 p-0"
                      placeholder="Search title, industry or city...">
                  </div>


                  <select class="form-select rounded-3" style="max-width:200px;">
                    <option>All Levels</option>
                    <option>Junior</option>
                    <option>Mid</option>
                    <option>Senior</option>
                  </select>


                  <select class="form-select rounded-3" style="max-width:200px;">
                    <option>All Countries</option>
                    <option>UAE</option>
                    <option>KSA</option>
                    <option>Qatar</option>
                  </select>

                </div>

                <div class="d-flex justify-content-between mt-4 text-muted small">
                  <span>0 roles match your filters</span>
                  <span>Page 1 of 1</span>
                </div>


                <div class="d-flex justify-content-center mt-5 gap-3">
                  <button class="btn btn-light rounded-pill px-4" disabled>
                    Previous
                  </button>

                  <button class="btn btn-success rounded-pill px-4">
                    Next
                  </button>
                </div>

              </div>

            </div>
          </div>
        </div>

      </div>
    </div>


  </section>

  <section class="exec-board-section">
    <div class="container">

      <!-- TOP -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">

        <div>
          <h2 class="exec-board-title">Executive Mandates</h2>
          <p class="exec-board-subtitle mb-0">
            Discover 1030 curated opportunities across the GCC.
          </p>
        </div>

        <div class="exec-search-box d-flex align-items-center" style="max-width:350px;width:100%;">
          <i class="bi bi-search text-muted me-2"></i>
          <input type="text" id="execSearch" placeholder="Search titles or companies...">
        </div>

      </div>

      <div class="row g-5">

        <!-- LEFT FILTER -->
        <div class="col-lg-3">

          <div class="exec-filter-wrap">

            <div class="exec-filter-box">

              <!-- LEVEL -->
              <div class="exec-filter-group">
                <div class="exec-filter-label">Level</div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="level" id="allLevels" value="" checked>
                  <label for="allLevels">All</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="level" id="mid" value="MID-LEVEL">
                  <label for="mid">Mid-Level</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="level" id="senior" value="SENIOR MANAGEMENT">
                  <label for="senior">Senior Management</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="level" id="leader" value="LEADERSHIP">
                  <label for="leader">Leadership</label>
                </div>
              </div>

              <!-- LOCATION -->
              <div class="exec-filter-group">
                <div class="exec-filter-label">Location</div>


                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="allLocations" value="" checked>
                  <label for="allLocations">All</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="dubai" value="Dubai">
                  <label for="dubai">Dubai</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="abu" value="Abu Dhabi">
                  <label for="abu">Abu Dhabi</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="riyadh" value="Riyadh">
                  <label for="riyadh">Riyadh</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="jeddah" value="Jeddah">
                  <label for="jeddah">Jeddah</label>
                </div>

                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="doha" value="Doha">
                  <label for="doha">Doha</label>
                </div>



                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="Kuwait" value="Kuwait">
                  <label for="Kuwait">Kuwait</label>
                </div>




                <div class="exec-radio-item d-flex align-items-center">
                  <input type="radio" name="location" id="muscat" value="Muscat">
                  <label for="muscat">Muscat</label>
                </div>

              </div>

            </div>

          </div>

        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-lg-9">

          <div id="execPaginationContent"></div>

          <!-- PAGINATION -->
          <div class="exec-pagination d-flex justify-content-center align-items-center gap-2 flex-wrap">

            <div class="exec-page-btn" id="prevPage">
              <i class="bi bi-chevron-left"></i>
            </div>

            <div id="execPageNumbers" class="d-flex align-items-center gap-2 flex-wrap justify-content-center"></div>

            <div class="exec-page-btn" id="nextPage">
              <i class="bi bi-chevron-right"></i>
            </div>

          </div>

        </div>

      </div>

    </div>
  </section>

  <script src="./includes/jobdata.js"></script>

  <script>
    const content = document.getElementById("execPaginationContent");
    const pageNumbers = document.getElementById("execPageNumbers");

    let currentPage = 1;

    // KEEP YOUR EXISTING PAGINATION COUNT
    const totalPages = 6;

    // ALL JOBS
    const allJobs = pagesData.flat();

    let filteredJobs = [];
    let isFiltering = false;

    /* ==========================
       RENDER CARDS
    ========================== */
    function renderCards(page) {

      let jobsToRender = [];

      if (isFiltering) {

        const start = (page - 1) * 6;
        const end = start + 6;

        jobsToRender = filteredJobs.slice(start, end);

      } else {

        jobsToRender = pagesData[page - 1] || [];

      }

      if (jobsToRender.length === 0) {

        content.innerHTML = `
      <div class="text-center py-5">
        <h4>No jobs found</h4>
      </div>
    `;

        return;
      }

      content.innerHTML = `
    <div class="row g-4">

      ${jobsToRender.map(job => `

      <div class="col-md-6">
        <div class="exec-job-card">

          <div class="d-flex justify-content-between align-items-center">
            <span class="exec-job-badge">${job.badge}</span>
            <span class="exec-job-date">${job.date}</span>
          </div>

          <h3 class="exec-job-title">${job.title}</h3>

          <div class="exec-job-info">
            <i class="bi bi-briefcase me-2"></i>
            ${job.company}
          </div>

          <div class="exec-job-info">
            <i class="bi bi-geo-alt me-2"></i>
            ${job.location}
          </div>

          <div class="exec-job-divider"></div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="exec-job-footer">
              Open for discussion
            </div>

            <a href="#"
              class="exec-job-link"
              data-bs-toggle="modal"
              data-bs-target="#applyJobModal"
              >
              Apply via Concierge
            </a>
          </div>

        </div>
      </div>

      `).join('')}

    </div>
  `;
    }

    /* ==========================
       KEEP EXISTING PAGINATION
    ========================== */
    function renderPagination() {

      pageNumbers.innerHTML = "";

      for (let i = 1; i <= totalPages; i++) {

        if (
          i <= 5 ||
          i === totalPages ||
          (i >= currentPage - 1 && i <= currentPage + 1)
        ) {

          const pageBtn = document.createElement("div");

          pageBtn.className =
            `exec-page-number ${i === currentPage ? 'active' : ''}`;

          pageBtn.innerText = i;

          pageBtn.addEventListener("click", () => {

            currentPage = i;

            if (isFiltering) {

              renderCards(currentPage);

            } else {

              updatePagination();

            }

          });

          pageNumbers.appendChild(pageBtn);
        }

        if (i === 5 && currentPage < totalPages - 2) {

          const dots = document.createElement("div");

          dots.className = "px-2";
          dots.innerText = "...";

          pageNumbers.appendChild(dots);
        }
      }
    }

    /* ==========================
       FILTER FUNCTION
    ========================== */
    function applyFilters() {

      const search =
        document.getElementById("execSearch")
          ?.value
          .trim()
          .toLowerCase() || "";

      const level =
        document.querySelector('input[name="level"]:checked')
          ?.value || "";

      const location =
        document.querySelector('input[name="location"]:checked')
          ?.value || "";

      filteredJobs = allJobs.filter(job => {

        const matchSearch =
          !search ||
          (job.title || "").toLowerCase().includes(search) ||
          (job.company || "").toLowerCase().includes(search) ||
          (job.location || "").toLowerCase().includes(search);

        const matchLevel =
          !level ||
          (job.badge || "").toUpperCase() === level;

        const matchLocation =
          !location ||
          (job.location || "")
            .toLowerCase()
            .includes(location.toLowerCase());

        return (
          matchSearch &&
          matchLevel &&
          matchLocation
        );
      });

      isFiltering =
        search !== "" ||
        level !== "" ||
        location !== "";

      currentPage = 1;

      renderCards(currentPage);
    }

    /* ==========================
       UPDATE PAGINATION
    ========================== */
    function updatePagination() {

      renderCards(currentPage);
      renderPagination();
    }

    /* ==========================
       PREVIOUS
    ========================== */
    document
      .getElementById("prevPage")
      .addEventListener("click", () => {

        if (currentPage > 1) {

          currentPage--;

          if (isFiltering) {
            renderCards(currentPage);
          } else {
            updatePagination();
          }
        }
      });

    /* ==========================
       NEXT
    ========================== */
    document
      .getElementById("nextPage")
      .addEventListener("click", () => {

        if (currentPage < totalPages) {

          currentPage++;

          if (isFiltering) {
            renderCards(currentPage);
          } else {
            updatePagination();
          }
        }
      });

    /* ==========================
       SEARCH
    ========================== */
    document
      .getElementById("execSearch")
      ?.addEventListener("input", applyFilters);

    /* ==========================
       LEVEL FILTER
    ========================== */
    document
      .querySelectorAll('input[name="level"]')
      .forEach(item => {

        item.addEventListener("change", applyFilters);

      });

    /* ==========================
       LOCATION FILTER
    ========================== */
    document
      .querySelectorAll('input[name="location"]')
      .forEach(item => {

        item.addEventListener("change", applyFilters);

      });

    /* ==========================
       INITIAL LOAD
    ========================== */
    updatePagination();
  </script>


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









  <div id="footer"></div>
  <script src="./includes/main.js"></script>

</body>

</html>