<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>BlackStone</title>
  <!-- Core theme CSS (includes Bootstrap)-->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
  <!-- custom css-->
  <link rel="stylesheet" href="assets/css/style.css" />
  <!-- datatable css-->
  <link rel="stylesheet" href="assets/css/jquery.dataTables.min.css" />
  <link rel="stylesheet" href="assets/css/dataTables.responsive.css">
</head>

<body>
  <div class="d-flex" id="wrapper">
    <div class="overlay"></div>
    <!-- Sidebar-->
 <div class="sidebgleft" id="sidebar-wrapper">
      <div class="sidebar-heading text-center pb-3">
        <img src="assets/images/logo-blackstone.png" alt="Serv Logo" class="logo" />
        <button class="btn p-0" id="closeSidebar">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
              d="M0.707107 11.7071C0.316582 11.3166 0.316582 10.6834 0.707107 10.2929L10.6066 0.393398C10.9971 0.00287454 11.6303 0.00287416 12.0208 0.393398C12.4113 0.783923 12.4113 1.41709 12.0208 1.80761L2.12132 11.7071C1.7308 12.0976 1.09763 12.0976 0.707107 11.7071Z"
              fill="#0D0000" />
            <path fill-rule="evenodd" clip-rule="evenodd"
              d="M0.706956 0.707107C1.09748 0.316582 1.73064 0.316582 2.12117 0.707107L12.0207 10.6066C12.4112 10.9971 12.4112 11.6303 12.0207 12.0208C11.6301 12.4113 10.997 12.4113 10.6065 12.0208L0.706956 2.12132C0.316431 1.7308 0.316431 1.09763 0.706956 0.707107Z"
              fill="#0D0000" />
          </svg>
        </button>
      </div>
      <div class="list-group list-group-flush bg-transparent">
        <a class="list-group-item list-group-item-action list-group-item-light p-3 active" href="dashboard.html">
          <span class="menu-icons"><img src="assets/images/dashborad.svg" alt=""/></span>
          Dashboard
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3" href="customers.html">
           <span class="menu-icons"><img src="assets/images/customer.svg" alt=""/></span>
          Customers
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3" href="estimates.html">
           <span class="menu-icons"><img src="assets/images/CurrencyCircleDollar.svg" alt=""/></span>
         Estimates
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3"
          href="project.html">
           <span class="menu-icons"><img src="assets/images/project.svg" alt=""/></span>
          Projects
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3" href="login.html">
          <span class="menu-icons">
            <img src="assets/images/logout.svg" alt=""/>
          </span>
          Logout
        </a>
      </div>
    </div>

    <!-- Page content wrapper-->
    <div id="page-content-wrapper">
      <!-- Top navigation-->
      <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container-fluid px-4">
             <button class="btn p-0" id="sidebarToggle">
                <svg fill="none" height="40" viewBox="0 0 24 24" width="40" xmlns="http://www.w3.org/2000/svg" id="fi_9091429">
                  <path clip-rule="evenodd" d="m3 6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1s-.4477 1-1 1h-16c-.55228 0-1-.44772-1-1zm0 6c0-.5523.44772-1 
                  1-1h10c.5523 0 1 .4477 1 1s-.4477 1-1 1h-10c-.55228 0-1-.4477-1-1zm0 6c0-.5523.44772-1 1-1h5c.55228 0 1 .4477 1 1s-.44772 1-1 1h-5c-.55228 0-1-.4477-1-1z" 
                  fill="rgb(0,0,0)" fill-rule="evenodd"></path></svg>
            </button>
            <h5 class="mb-0 pb-0 ps-2"><img src="assets/images/logo-blackstone.png" alt="Serv Logo" class="logo" style="width:130px" /></h5>
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle user-profile d-flex align-items-center"
                        id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="assets/images/settings-dark.svg" alt="" width="24px" height="24px">
                            </div>
                        </div>
                    </a>
                          <div class="dropdown-menu dropdown-menu-end custom-dropdown"
                                aria-labelledby="navbarDropdown">
                                 <a class="dropdown-item" href="users.html">
                                    <img src="assets/images/User.svg" alt="" width="24px" height="24px">
                                    Users
                                </a>
                                <a class="dropdown-item" href="roles.html">
                                    <img src="assets/images/User.svg" alt="" width="24px" height="24px">
                                  Roles
                                </a>
                                <a class="dropdown-item" href="terms-and-conditions.html">
                                    <img src="assets/images/files.svg" alt="" width="24px" height="24px">
                                    Terms and Conditions
                                </a>
                                <a class="dropdown-item" href="company-settings.html">
                                    <img src="assets/images/buildings.svg" alt="" width="24px" height="24px">
                                    Company Settings
                                </a>
                                <a class="dropdown-item" href="global-settings.html">
                                    <img src="assets/images/globe.svg" alt="Global Settings" width="24px" height="24px">
                                    Global Settings
                                </a>
                                <a class="dropdown-item" href="estimate-template.html">
                                    <img src="assets/images/CurrencyCircleDollar.svg" alt="Estimate Template"
                                        width="24px" height="24px">
                                    Estimate Template
                                </a>
                            </div>
                </li>



                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle user-profile d-flex align-items-center"
                        id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <div class="d-flex align-items-center me-3">
                            <div class="avtar_01 me-2">
                                <img src="assets/images/user-07.png" alt="" class="fir-img" />
                            </div>
                            <div class="">
                                <p class="mb-0 colorBlack fw-600 lHeight">Armor Sios</p>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end custom-dropdown"
                        aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="login.html">
                            <svg id="svg8" height="17" viewBox="0 0 6.3499999 6.3500002" width="17"
                                xmlns="http://www.w3.org/2000/svg" xmlns:svg="http://www.w3.org/2000/svg">
                                <g id="layer1" transform="translate(0 -290.65)">
                                    <path id="path52"
                                        d="m3.1721577 291.17917a.26463566.26580324 0 0 0 -.262025.26889v2.12674a.26486756.26603617 0 0 0 .5297351 0v-2.12674a.26463566.26580324 0 0 0 -.2677101-.26889zm1.5437259.53311a.26463566.26580324 0 0 0 -.025842.00052.26463566.26580324 0 0 0 -.1467753.46926c.4583643.39096.7483457.97287.7483479 1.62632.0000018 1.17989-.9432648 2.13089-2.1153231 2.13089-1.1720581 0-2.1173921-.951-2.1173901-2.13089.000002-.64967.2862991-1.22762.7400788-1.61853a.26467261.26584036 0 1 0 -.343681-.40438c-.5664588.48798-.92612958 1.21533-.92613207 2.02291-.00000238 1.46669 1.18858337 2.66244 2.64712517 2.66244 1.4585422 0 2.6445438-1.19575 2.6445414-2.66244-.0000027-.81229-.3632264-1.54263-.9354347-2.03069a.26463566.26580324 0 0 0 -.1695153-.0654z"
                                        font-variant-ligatures="normal" font-variant-position="normal"
                                        font-variant-caps="normal" font-variant-numeric="normal"
                                        font-variant-alternates="normal" font-feature-settings="normal"
                                        text-indent="0" text-align="start" text-decoration-line="none"
                                        text-decoration-style="solid" text-decoration-color="rgb(0,0,0)"
                                        text-transform="none" text-orientation="mixed" white-space="normal"
                                        shape-padding="0" isolation="auto" mix-blend-mode="normal"
                                        solid-color="rgb(0,0,0)" solid-opacity="1" vector-effect="none" />
                                </g>
                            </svg>
                            Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
      <!-- Page content-->
      <div class="container-fluid">
        <div class="content-wrapper" id="dashboard">
          <div class="row">
            <div class="col-12">
              <div class="header">
                <div class="d-block d-sm-flex align-items-center justify-content-between">
                  <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown">
                    <span>
                      <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_66_2980)">
                          <path opacity="0.2" d="M3 7.70105L12 12.951L21 7.70105L12 2.45105L3 7.70105Z" fill="black" />
                          <path d="M3 16.701L12 21.951L21 16.701" stroke="black" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M3 12.201L12 17.451L21 12.201" stroke="black" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M3 7.70105L12 12.951L21 7.70105L12 2.45105L3 7.70105Z" stroke="black"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                          <clipPath id="clip0_66_2980">
                            <rect width="24" height="24" fill="white" transform="translate(0 0.20105)" />
                          </clipPath>
                        </defs>
                      </svg>
                    </span>
                    <span class="mt-1 ms-2"><strong>Projects</strong></span>
                  </p>
                  <a href="add-project.html" role="button" class="btn btnRed px-3 py-2 fw-500 border-0">Add Project</a>

                </div>
              </div>
            </div>
          </div>

          <div class="row pt-4">
            <div class="col-lg-12 position-relative">
              <div class="border-0">
                <div class="card global-shadow p-4 w-100">
                  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                      <button class="nav-link active" id="All-tab" data-bs-toggle="tab" data-bs-target="#All"
                        type="button" role="tab" aria-controls="All" aria-selected="true">All</button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="Ongoing-tab" data-bs-toggle="tab" data-bs-target="#Ongoing"
                        type="button" role="tab" aria-controls="Ongoing" aria-selected="false">Ongoing</button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="Completed-tab" data-bs-toggle="tab" data-bs-target="#Completed"
                        type="button" role="tab" aria-controls="Completed" aria-selected="false">Completed</button>
                    </li>

                  </ul>
                  <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="All" role="tabpanel" aria-labelledby="All-tab">
                      <div class="table-responsive">
                        <table class="display w-100" id="upcomingReservation">
                          <thead>
                            <tr>
                              <th scope="col">Project Name</th>
                              <th scope="col">Type</th>
                              <th scope="col">Customer name</th>
                              <th scope="col">Staff Member Name</th>
                              <th scope="col">Status</th>
                              <th scope="col">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="Ongoing" role="tabpanel" aria-labelledby="Ongoing-tab">
                      <div class="table-responsive">
                        <table class="isplay w-100" id="upcomingReservation2">
                          <thead>
                            <tr>
                              <th scope="col">Project Name</th>
                              <th scope="col">Type</th>
                              <th scope="col">Customer name</th>
                              <th scope="col">Staff Member Name</th>
                              <th scope="col">Status</th>
                              <th scope="col">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill signed">Ongoing</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="Completed" role="tabpanel" aria-labelledby="Completed-tab">
                      <div class="table-responsive">
                        <table class="isplay w-100" id="upcomingReservation3">
                          <thead>
                            <tr>
                              <th scope="col">Project Name</th>
                              <th scope="col">Type</th>
                              <th scope="col">Customer name</th>
                              <th scope="col">Staff Member Name</th>
                              <th scope="col">Status</th>
                              <th scope="col">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                            <tr>
                              <td>Armstrong Flooring</td>
                              <td>Kitchen</td>
                              <td>Kate Morrison</td>
                              <td>John Deo</td>
                              <td>
                                <span class="badge rounded-pill completed">Completed</span>
                              </td>
                              <td>
                                <a href="project-detail.html">
                                  <img src="./assets/images/eye-two-tone.svg" alt="">
                                </a>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>



    <!-- Bootstrap core JS-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery-3.6.1.min.js"></script>
    <script src="assets/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/dataTables.responsive.js"></script>
    <!-- Core theme JS-->
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      $(document).ready(function () {
        $('#upcomingReservation').dataTable({
          Response: true,
          language: {
            paginate: {
              next: '<img src="assets/images/next.svg">',
              previous: '<img src="assets/images/prev.svg">'
            }
          }
        });
      });
    </script>
    <script>
      $(document).ready(function () {
        $('#upcomingReservation2').dataTable({
          Response: true,
          language: {
            paginate: {
              next: '<img src="assets/images/next.svg">',
              previous: '<img src="assets/images/prev.svg">'
            }
          }
        });
      });
    </script>
        <script>
          $(document).ready(function () {
            $('#upcomingReservation3').dataTable({
              Response: true,
              language: {
                paginate: {
                  next: '<img src="assets/images/next.svg">',
                  previous: '<img src="assets/images/prev.svg">'
                }
              }
            });
          });
        </script>
    <script>
      const ctx = document.getElementById('myChart');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          datasets: [{
            data: [1, 10, 4, 5, 6, 6, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17,],
            borderWidth: 3,
            backgroundColor: [
              'rgba(255, 99, 132, 0.2)',
              'rgba(255, 159, 64, 0.2)',
              'rgba(255, 205, 86, 0.2)',
              'rgba(75, 192, 192, 0.2)',
              'rgba(54, 162, 235, 0.2)',
              'rgba(153, 102, 255, 0.2)',
              'rgba(201, 203, 207, 0.2)'
            ],
            borderColor: [
              'rgb(255, 99, 132)',
              'rgb(255, 159, 64)',
              'rgb(255, 205, 86)',
              'rgb(75, 192, 192)',
              'rgb(54, 162, 235)',
              'rgb(153, 102, 255)',
              'rgb(201, 203, 207)'
            ],
          }]
        },
        options: {
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    </script>
    <script>
      const ctx2 = document.getElementById('bar');
      new Chart(ctx2, {
        type: 'bar',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', ' Dec'],
          datasets: [{
            label: '# of Votes',
            data: [100, 80, 60, 40, 20, 3, 50, 60, 70, 50, 11, 100, 80],
            backgroundColor: ['#89437E'],

            maxBarThickness: 12,
            borderRadius: 10,
            borderWidth: 1
          }]
        },
        options: {
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    </script>
    <script>
      var options1 = {
        type: 'doughnut',
        data: {
          labels: ["Red", "Green"],
          datasets: [
            {
              label: '# of Votes',
              data: [33, 33],
              barThickness: 3,
              backgroundColor: [
                'rgba(231, 76, 60, 1)',
                'rgba(255, 164, 46, 1)',
                'rgba(46, 204, 113, 1)'
              ],
              borderColor: [
                'rgba(255, 255, 255 ,1)',
                'rgba(255, 255, 255 ,1)',
                'rgba(255, 255, 255 ,1)'
              ],
              borderWidth: .1
            }
          ]
        },
        options: {
          rotation: 1 * Math.PI,
          circumference: 1 * Math.PI,
          legend: {
            display: false
          },
          tooltip: {
            enabled: false
          },
          cutoutPercentage: 90
        }
      }

      var ctx1 = document.getElementById('chartJSContainer').getContext('2d');
      new Chart(ctx1, options1);
    </script>
</body>

</html>