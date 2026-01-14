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
                          <path d="M0.879412 8.90409H6.15588C6.63956 8.90409 7.03529 8.50341 7.03529 8.01368V0.890409C7.03529 0.400684 6.63956 0 6.15588 0H0.879412C0.395735 0 0 0.400684 0 0.890409V8.01368C0 8.50341 0.395735 8.90409 0.879412 8.90409ZM0.879412 16.0274H6.15588C6.63956 16.0274 7.03529 15.6267 7.03529 15.137V11.5753C7.03529 11.0856 6.63956 10.6849 6.15588 10.6849H0.879412C0.395735 10.6849 0 11.0856 0 11.5753V15.137C0 15.6267 0.395735 16.0274 0.879412 16.0274ZM9.67353 16.0274H14.95C15.4337 16.0274 15.8294 15.6267 15.8294 15.137V8.01368C15.8294 7.52396 15.4337 7.12327 14.95 7.12327H9.67353C9.18985 7.12327 8.79412 7.52396 8.79412 8.01368V15.137C8.79412 15.6267 9.18985 16.0274 9.67353 16.0274ZM8.79412 0.890409V4.45205C8.79412 4.94177 9.18985 5.34245 9.67353 5.34245H14.95C15.4337 5.34245 15.8294 4.94177 15.8294 4.45205V0.890409C15.8294 0.400684 15.4337 0 14.95 0H9.67353C9.18985 0 8.79412 0.400684 8.79412 0.890409Z" fill="#222222"></path>
                        </svg>
                      </span>
                      <span class="mt-1 ms-2">Staff Members</span>
                    </p>
                <p class="mb-0 colorGray"><button class="border p-2 rounded vh bgpurple text-white px-3" data-bs-toggle="modal" data-bs-target="#exampleModal">+ Add</button></p>
                  </div>
                </div>
              </div>
            </div>
                <div class="row pt-4">

              <div class="col-lg-12 position-relative">
                <div class="border-0">
                    <div class="card global-shadow p-4 w-100">
                        <table class="isplay w-100" id="upcomingReservation">
                            <thead>
                                <tr>
                                    <th scope="col">Name </th>
                                    <th scope="col">Email ID</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Andi Lane</td>
                                      <td>natialicraig@gmail.com</td>
                                      <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                                      <td>
                                          <div class="d-flex align-items-center">
                                              <span>
                                                  <a href="staff-members-detail.html">
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_3436)">
                                                      <path opacity="0.2" d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375ZM14 17.125C13.3819 17.125 12.7777 16.9417 12.2638 16.5983C11.7499 16.255 11.3494 15.7669 11.1129 15.1959C10.8764 14.6249 10.8145 13.9965 10.935 13.3903C11.0556 12.7842 11.3533 12.2273 11.7903 11.7903C12.2273 11.3533 12.7842 11.0556 13.3903 10.935C13.9965 10.8145 14.6249 10.8764 15.1959 11.1129C15.7669 11.3494 16.255 11.7499 16.5983 12.2638C16.9417 12.7777 17.125 13.3819 17.125 14C17.125 14.8288 16.7958 15.6237 16.2097 16.2097C15.6237 16.7958 14.8288 17.125 14 17.125Z" fill="#1C1C1C"/>
                                                      <path d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M14 17.125C15.7259 17.125 17.125 15.7259 17.125 14C17.125 12.2741 15.7259 10.875 14 10.875C12.2741 10.875 10.875 12.2741 10.875 14C10.875 15.7259 12.2741 17.125 14 17.125Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_3436">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                              <span>
                                                  <a href="javascript:;"></a>
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_4559)">
                                                      <path opacity="0.2" d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375H19.625Z" fill="#FF3B30"/>
                                                      <path d="M20.875 8.375H7.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M12.125 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M15.875 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M17.125 8.375V7.125C17.125 6.79348 16.9933 6.47554 16.7589 6.24112C16.5245 6.0067 16.2065 5.875 15.875 5.875H12.125C11.7935 5.875 11.4755 6.0067 11.2411 6.24112C11.0067 6.47554 10.875 6.79348 10.875 7.125V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_4559">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                          </div>
                                      </td>
                                  </tr>
                                  <tr>
                                    <td>Andi Lane</td>
                                      <td>natialicraig@gmail.com</td>
                                      <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                                      <td>
                                          <div class="d-flex align-items-center">
                                              <span>
                                                  <a href="staff-members-detail.html">
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_3436)">
                                                      <path opacity="0.2" d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375ZM14 17.125C13.3819 17.125 12.7777 16.9417 12.2638 16.5983C11.7499 16.255 11.3494 15.7669 11.1129 15.1959C10.8764 14.6249 10.8145 13.9965 10.935 13.3903C11.0556 12.7842 11.3533 12.2273 11.7903 11.7903C12.2273 11.3533 12.7842 11.0556 13.3903 10.935C13.9965 10.8145 14.6249 10.8764 15.1959 11.1129C15.7669 11.3494 16.255 11.7499 16.5983 12.2638C16.9417 12.7777 17.125 13.3819 17.125 14C17.125 14.8288 16.7958 15.6237 16.2097 16.2097C15.6237 16.7958 14.8288 17.125 14 17.125Z" fill="#1C1C1C"/>
                                                      <path d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M14 17.125C15.7259 17.125 17.125 15.7259 17.125 14C17.125 12.2741 15.7259 10.875 14 10.875C12.2741 10.875 10.875 12.2741 10.875 14C10.875 15.7259 12.2741 17.125 14 17.125Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_3436">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                              <span>
                                                  <a href="javascript:;"></a>
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_4559)">
                                                      <path opacity="0.2" d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375H19.625Z" fill="#FF3B30"/>
                                                      <path d="M20.875 8.375H7.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M12.125 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M15.875 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M17.125 8.375V7.125C17.125 6.79348 16.9933 6.47554 16.7589 6.24112C16.5245 6.0067 16.2065 5.875 15.875 5.875H12.125C11.7935 5.875 11.4755 6.0067 11.2411 6.24112C11.0067 6.47554 10.875 6.79348 10.875 7.125V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_4559">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                          </div>
                                      </td>
                                  </tr>
                                  <tr>
                                    <td>Andi Lane</td>
                                      <td>natialicraig@gmail.com</td>
                                      <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                                      <td>
                                          <div class="d-flex align-items-center">
                                              <span>
                                                  <a href="staff-members-detail.html">
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_3436)">
                                                      <path opacity="0.2" d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375ZM14 17.125C13.3819 17.125 12.7777 16.9417 12.2638 16.5983C11.7499 16.255 11.3494 15.7669 11.1129 15.1959C10.8764 14.6249 10.8145 13.9965 10.935 13.3903C11.0556 12.7842 11.3533 12.2273 11.7903 11.7903C12.2273 11.3533 12.7842 11.0556 13.3903 10.935C13.9965 10.8145 14.6249 10.8764 15.1959 11.1129C15.7669 11.3494 16.255 11.7499 16.5983 12.2638C16.9417 12.7777 17.125 13.3819 17.125 14C17.125 14.8288 16.7958 15.6237 16.2097 16.2097C15.6237 16.7958 14.8288 17.125 14 17.125Z" fill="#1C1C1C"/>
                                                      <path d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M14 17.125C15.7259 17.125 17.125 15.7259 17.125 14C17.125 12.2741 15.7259 10.875 14 10.875C12.2741 10.875 10.875 12.2741 10.875 14C10.875 15.7259 12.2741 17.125 14 17.125Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_3436">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                              <span>
                                                  <a href="javascript:;"></a>
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_4559)">
                                                      <path opacity="0.2" d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375H19.625Z" fill="#FF3B30"/>
                                                      <path d="M20.875 8.375H7.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M12.125 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M15.875 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M17.125 8.375V7.125C17.125 6.79348 16.9933 6.47554 16.7589 6.24112C16.5245 6.0067 16.2065 5.875 15.875 5.875H12.125C11.7935 5.875 11.4755 6.0067 11.2411 6.24112C11.0067 6.47554 10.875 6.79348 10.875 7.125V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_4559">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                          </div>
                                      </td>
                                  </tr>
                                  <tr>
                                    <td>Andi Lane</td>
                                      <td>natialicraig@gmail.com</td>
                                      <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                                      <td>
                                          <div class="d-flex align-items-center">
                                              <span>
                                                  <a href="staff-members-detail.html">
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_3436)">
                                                      <path opacity="0.2" d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375ZM14 17.125C13.3819 17.125 12.7777 16.9417 12.2638 16.5983C11.7499 16.255 11.3494 15.7669 11.1129 15.1959C10.8764 14.6249 10.8145 13.9965 10.935 13.3903C11.0556 12.7842 11.3533 12.2273 11.7903 11.7903C12.2273 11.3533 12.7842 11.0556 13.3903 10.935C13.9965 10.8145 14.6249 10.8764 15.1959 11.1129C15.7669 11.3494 16.255 11.7499 16.5983 12.2638C16.9417 12.7777 17.125 13.3819 17.125 14C17.125 14.8288 16.7958 15.6237 16.2097 16.2097C15.6237 16.7958 14.8288 17.125 14 17.125Z" fill="#1C1C1C"/>
                                                      <path d="M14 8.375C7.75 8.375 5.25 14 5.25 14C5.25 14 7.75 19.625 14 19.625C20.25 19.625 22.75 14 22.75 14C22.75 14 20.25 8.375 14 8.375Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M14 17.125C15.7259 17.125 17.125 15.7259 17.125 14C17.125 12.2741 15.7259 10.875 14 10.875C12.2741 10.875 10.875 12.2741 10.875 14C10.875 15.7259 12.2741 17.125 14 17.125Z" stroke="#1C1C1C" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_3436">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                              <span>
                                                  <a href="javascript:;"></a>
                                                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <g clip-path="url(#clip0_78_4559)">
                                                      <path opacity="0.2" d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375H19.625Z" fill="#FF3B30"/>
                                                      <path d="M20.875 8.375H7.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M12.125 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M15.875 12.125V17.125" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M19.625 8.375V20.25C19.625 20.4158 19.5592 20.5747 19.4419 20.6919C19.3247 20.8092 19.1658 20.875 19 20.875H9C8.83424 20.875 8.67527 20.8092 8.55806 20.6919C8.44085 20.5747 8.375 20.4158 8.375 20.25V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      <path d="M17.125 8.375V7.125C17.125 6.79348 16.9933 6.47554 16.7589 6.24112C16.5245 6.0067 16.2065 5.875 15.875 5.875H12.125C11.7935 5.875 11.4755 6.0067 11.2411 6.24112C11.0067 6.47554 10.875 6.79348 10.875 7.125V8.375" stroke="#FF3B30" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                      </g>
                                                      <defs>
                                                      <clipPath id="clip0_78_4559">
                                                      <rect width="20" height="20" fill="white" transform="translate(4 4)"/>
                                                      </clipPath>
                                                      </defs>
                                                      </svg>
                                                  </a>
                                              </span>
                                          </div>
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

            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Add Staff Members </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <div class="mb-3">
                          <label for="formGroupExampleInput" class="form-label">Name</label>
                          <input type="text" class="form-control" placeholder="">
                        </div>
                        <div class="mb-3">
                          <label for="formGroupExampleInput2" class="form-label">Select Branch  </label>
                          <select id="inputState" class="form-select">
                            <option selected>he</option>
                            <option>She</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label for="formGroupExampleInput2" class="form-label">Select type of project    </label>
                          <select id="inputState" class="form-select">
                            <option selected>Kitchen Type</option>
                            <option>Bathroom or both</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label for="formGroupExampleInput2" class="form-label">Email Id   </label>
                          <input type="text" class="form-control" placeholder="">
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
