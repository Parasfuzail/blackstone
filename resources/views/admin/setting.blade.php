<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport"content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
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
                        <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M0.879412 8.90409H6.15588C6.63956 8.90409 7.03529 8.50341 7.03529 8.01368V0.890409C7.03529
                           0.400684 6.63956 0 6.15588 0H0.879412C0.395735 0 0 0.400684 0 0.890409V8.01368C0 8.50341 0.395735
                            8.90409 0.879412 8.90409ZM0.879412 16.0274H6.15588C6.63956 16.0274 7.03529 15.6267 7.03529
                             15.137V11.5753C7.03529 11.0856 6.63956 10.6849 6.15588 10.6849H0.879412C0.395735 10.6849 0 11.0856 
                             0 11.5753V15.137C0 15.6267 0.395735 16.0274 0.879412 16.0274ZM9.67353 16.0274H14.95C15.4337 16.0274
                              15.8294 15.6267 15.8294 15.137V8.01368C15.8294 7.52396 15.4337 7.12327 14.95 7.12327H9.67353C9.18985 
                              7.12327 8.79412 7.52396 8.79412 8.01368V15.137C8.79412 15.6267 9.18985 16.0274 9.67353 16.0274ZM8.79412 
                              0.890409V4.45205C8.79412 4.94177 9.18985 5.34245 9.67353 5.34245H14.95C15.4337 5.34245 15.8294 4.94177
                               15.8294 4.45205V0.890409C15.8294 0.400684 15.4337 0 14.95 0H9.67353C9.18985 0 8.79412 0.400684 8.79412 
                               0.890409Z" fill="#222222">
                              </path>
                        </svg>
                      </span>
                      <span class="mt-1 ms-2">Setting</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <div class="row pt-4">

              <div class="col-lg-6 position-relative">
                <div class="border-0">
                    <div class="card global-shadow p-4 w-100">
                        <h5 class="mb-0 pb-0">Profile</h5>
                        <hr>
                        <div class="position-relative w-block mb-4">
                          <div class="profile-img my-3">
                            <svg width="64" height="65" viewBox="0 0 64 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19.3337 19.4596C19.3337 12.4756 25.0163 6.79297 32.0003 6.79297C38.9843 6.79297 44.667 12.4756 44.667 
                                19.4596C44.667 26.4436 38.9843 32.1263 32.0003 32.1263C25.0163 32.1263 19.3337 26.4436 19.3337 19.4596ZM40.0003
                                 36.1263H24.0003C15.547 36.1263 8.66699 43.0063 8.66699 51.4596C8.66699 55.505 11.955 58.793 16.0003 58.793H48.0003C52.0457
                                  58.793 55.3337 55.505 55.3337 51.4596C55.3337 43.0063 48.4537 36.1263 40.0003 36.1263Z" fill="#C4C4C4"/>
                                </svg>
                            </div>
                            <div class="uploadimg">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.7004 6.6668L11.0486 5.01497V12.2918C11.0486 12.8672 10.5823 13.3335 10.0069 13.3335C9.43169 13.3335 8.96527 12.8672 8.96527 12.2918V5.01497L7.31339 6.66685C6.9066 7.07365 6.24705 7.07365 5.84025 6.66685C5.43346 6.26006 5.43346 5.60051 5.84025 5.19372L9.27036 1.7636C9.46569 1.56825 9.73069 1.4585 10.0069 1.4585C10.2832 1.4585 10.5482 1.56825 10.7435 1.7636L14.1736 5.19367C14.5804 5.60046 14.5804 6.26001 14.1736 6.6668C13.7668 7.0736 13.1073 7.0736 12.7004 6.6668Z" fill="#0F172A"/>
                                <path d="M16.6738 11.667C16.0985 11.667 15.6322 12.1333 15.6322 12.7087V15.6253H4.38216V12.7087C4.38216 12.1333 3.91579 11.667 3.34049 11.667C2.76519 11.667 2.29883 12.1333 2.29883 12.7087V15.8337C2.29883 16.8692 3.13829 17.7087 4.17383 17.7087H15.8405C16.876 17.7087 17.7155 16.8692 17.7155 15.8337V12.7087C17.7155 12.1333 17.2491 11.667 16.6738 11.667Z" fill="#0F172A"/>
                                </svg>
                            </div>
                          </div>
                            <div class="mb-3 mt-3">
                                <label for="formGroupExampleInput" class="form-label">First name</label>
                                <input type="text" class="form-control" placeholder="">
                              </div>
                             <div class="mb-3">
                                <label for="formGroupExampleInput2" class="form-label">Last name</label>
                                <input type="text" class="form-control" placeholder="">
                          </div>
                      <button class="border p-2 rounded vh bgpurple text-white px-3 mt-2">Save</button>
   
                  </div>
                </div>
              </div>

              <div class="col-lg-6 position-relative">
                <div class="border-0">
                    <div class="card global-shadow p-4 w-100">
                        <h5 class="mb-0 pb-0">Change password</h5>
                        <hr>
                        <div class="mb-4 position-relative">
                          <label class="form-label pb-1">Old password</label>
                          <input type="text" class="form-control ps-3" placeholder="Old password">
                          <div class="password-block">
                              <img src="assets/images/Eye.svg" alt=""/>
                          </div>
                        </div>
                        <div class="mb-4 position-relative">
                          <label class="form-label pb-1">New password</label>
                          <input type="text" class="form-control ps-3" placeholder="New password">
                          <div class="password-block">
                            <img src="assets/images/Eye.svg" alt=""/>
                        </div>
                        </div>
                        <div class="mb-3 position-relative">
                          <label class="form-label pb-1">Confirm password</label>
                          <input type="text" class="form-control ps-3" placeholder="Confirm password">
                          <div class="password-block">
                            <img src="assets/images/Eye.svg" alt=""/>
                        </div>
                        </div>
                        <button class="border p-2 rounded vh bgpurple text-white px-3 mt-2 mb-4">Save</button>
                    </div>
                  </div>
                </div>
        </div>
      </div>
    </div>
            <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Create a new branch </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Name Branch</label>
                    <input type="text" class="form-control" placeholder="">
                  </div>
                  <div class="mb-3">
                    <label for="formGroupExampleInput2" class="form-label">Address</label>
                    <input type="text" class="form-control"  placeholder="">
                  </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn border p-2 rounded vh bgpurple text-white px-3">Save</button>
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
                Response:true,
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
                  Response:true,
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
            data: [1 , 10, 4, 5, 6, 6, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17,],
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
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',  'Oct', 'Nov',' Dec'],
      datasets: [{
        label: '# of Votes',
        data: [100, 80, 60, 40, 20, 3, 50, 60, 70, 50, 11, 100, 80],
        backgroundColor: ['#89437E'],
      
        maxBarThickness:12,
        borderRadius:10,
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
    labels: ["Red","Green"],
    datasets: [
	   {
                label: '# of Votes',
                data: [33, 33],
                  barThickness:3,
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
                borderWidth:.1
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
