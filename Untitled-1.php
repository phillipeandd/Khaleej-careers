<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Find Jobs</title>
  <link rel="stylesheet" href="./about-us.css">
  <link rel="stylesheet" href="/includes/global.css">
    <link rel="stylesheet" href="./job.css">

  
  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
  </style>
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <div id="navbar"></div>

  <section>

    <div class="row py-5">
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
            Senior, leadership and selectively mid-level mandates. Many are confidential — <br> positioned for the candidates we represent.
         </p> 

        </div>


      </div>
    </div>

    <div class="row about-section py-5">
      <div class="container col-lg-8 col-10 py-5">
        <!-- Image -->



        <div class="row justify-content-center mb-5">
          <div class="col-lg-10">
            <div class="row g-4">
              
                 <div class="w-100">

  <!-- 🔍 FILTER BOX -->
  <div class="bg-white shadow-sm rounded-4 p-3 d-flex flex-wrap align-items-center gap-3">

    <!-- Search -->
    <div class="flex-grow-1 d-flex align-items-center border rounded-3 px-3 py-2">
      <i class="bi bi-search text-muted me-2"></i>
      <input type="text" class="form-control border-0 p-0"
        placeholder="Search title, industry or city...">
    </div>

    <!-- Level -->
    <select class="form-select rounded-3" style="max-width:200px;">
      <option>All Levels</option>
      <option>Junior</option>
      <option>Mid</option>
      <option>Senior</option>
    </select>

    <!-- Country -->
    <select class="form-select rounded-3" style="max-width:200px;">
      <option>All Countries</option>
      <option>UAE</option>
      <option>KSA</option>
      <option>Qatar</option>
    </select>

  </div>

  <!-- 📊 RESULT INFO -->
  <div class="d-flex justify-content-between mt-4 text-muted small">
    <span>0 roles match your filters</span>
    <span>Page 1 of 1</span>
  </div>

  <!-- ⬇️ PAGINATION -->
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
        <input type="text" placeholder="Search titles or companies...">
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
                <input type="radio" name="level" id="mid">
                <label for="mid">Mid-Level</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="level" id="senior">
                <label for="senior">Senior Management</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="level" id="leader">
                <label for="leader">Leadership</label>
              </div>
            </div>

            <!-- LOCATION -->
            <div class="exec-filter-group">
              <div class="exec-filter-label">Location</div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="location" id="dubai">
                <label for="dubai">Dubai</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="location" id="abu">
                <label for="abu">Abu Dhabi</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="location" id="riyadh">
                <label for="riyadh">Riyadh</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="location" id="jeddah">
                <label for="jeddah">Jeddah</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="location" id="doha">
                <label for="doha">Doha</label>
              </div>

              <div class="exec-radio-item d-flex align-items-center">
                <input type="radio" name="location" id="muscat">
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
const totalPages = pagesData.length;

function renderCards(page){

  content.innerHTML = `
    <div class="row g-4">

      ${pagesData[page-1].map(job => `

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
            <div class="exec-job-footer">Open for discussion</div>
           <a href="#" class="exec-job-link">Apply via Concierge</a>
          </div>

        </div>
      </div>

      `).join('')}

    </div>
  `;
}




// function renderPagination(){

//   pageNumbers.innerHTML = "";

//   for(let i=1;i<=totalPages;i++){

//     const pageBtn = document.createElement("div");

//     pageBtn.className = `exec-page-number ${i === currentPage ? 'active' : ''}`;

//     pageBtn.innerText = i;

//     pageBtn.addEventListener("click", () => {
//       currentPage = i;
//       updatePagination();
//     });

//     pageNumbers.appendChild(pageBtn);
//   }
// }



function renderPagination(){

  pageNumbers.innerHTML = "";

  // PREV 5 PAGES + DOTS + LAST PAGE
  for(let i = 1; i <= totalPages; i++){

    if(
      i <= 5 || 
      i === totalPages || 
      (i >= currentPage - 1 && i <= currentPage + 1)
    ){

      const pageBtn = document.createElement("div");

      pageBtn.className = `exec-page-number ${i === currentPage ? 'active' : ''}`;

      pageBtn.innerText = i;

      pageBtn.addEventListener("click", () => {
        currentPage = i;
        updatePagination();
      });

      pageNumbers.appendChild(pageBtn);

    }

    // ADD DOTS
    if(i === 5 && currentPage < totalPages - 2){

      const dots = document.createElement("div");
      dots.className = "px-2";
      dots.innerText = "...";
      pageNumbers.appendChild(dots);

    }

  }

}

function updatePagination(){
  renderCards(currentPage);
  renderPagination();
}

document.getElementById("prevPage").addEventListener("click", () => {
  if(currentPage > 1){
    currentPage--;
    updatePagination();
  }
});

document.getElementById("nextPage").addEventListener("click", () => {
  if(currentPage < totalPages){
    currentPage++;
    updatePagination();
  }
});

updatePagination();

</script>




<!-- ================= MODAL START ================= -->
<div class="modal fade" id="applyJobModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 overflow-hidden">

      <!-- HEADER -->
      <div class="modal-header border-0 px-4 pt-4 pb-2">
        <div>
          <h4 class="fw-bold mb-1 text-theam-color">Apply via Concierge</h4>
          <p class="text-muted mb-0 small">
            Submit your details and resume for this executive mandate.
          </p>
        </div>

        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body px-4 pb-4">

        <form>

          <!-- FIRST + LAST NAME -->
          <div class="row g-3 mb-3">

            <div class="col-md-6">
              <label class="form-label fw-semibold">First Name</label>
              <input type="text"
                class="form-control rounded-3 py-2"
                placeholder="Enter first name">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Last Name</label>
              <input type="text"
                class="form-control rounded-3 py-2"
                placeholder="Enter last name">
            </div>

          </div>

          <!-- EMAIL -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>

            <input type="email"
              class="form-control rounded-3 py-2"
              placeholder="Enter email address">
          </div>

          <!-- UPLOAD -->
          <div class="mb-4">
            <label class="form-label fw-semibold">Upload Resume</label>

            <input type="file"
              class="form-control rounded-3 py-2"
              accept=".pdf,.doc,.docx">
          </div>

          <!-- BUTTON -->
          <button type="submit"
            class="btn w-100 rounded-3 py-3 fw-semibold text-white bg-theam-color">
            Apply Job
          </button>

        </form>

      </div>

    </div>
  </div>
</div>
<!-- ================= MODAL END ================= -->





   



<div id="footer"></div>
<script src="./includes/main.js"></script>

</body>

</html>