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
                      <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M0.879412 8.90409H6.15588C6.63956 8.90409 7.03529 8.50341 7.03529 8.01368V0.890409C7.03529 0.400684 6.63956 0 6.15588 0H0.879412C0.395735 0 0 0.400684 0 0.890409V8.01368C0 8.50341 0.395735 8.90409 0.879412 8.90409ZM0.879412 16.0274H6.15588C6.63956 16.0274 7.03529 15.6267 7.03529 15.137V11.5753C7.03529 11.0856 6.63956 10.6849 6.15588 10.6849H0.879412C0.395735 10.6849 0 11.0856 0 11.5753V15.137C0 15.6267 0.395735 16.0274 0.879412 16.0274ZM9.67353 16.0274H14.95C15.4337 16.0274 15.8294 15.6267 15.8294 15.137V8.01368C15.8294 7.52396 15.4337 7.12327 14.95 7.12327H9.67353C9.18985 7.12327 8.79412 7.52396 8.79412 8.01368V15.137C8.79412 15.6267 9.18985 16.0274 9.67353 16.0274ZM8.79412 0.890409V4.45205C8.79412 4.94177 9.18985 5.34245 9.67353 5.34245H14.95C15.4337 5.34245 15.8294 4.94177 15.8294 4.45205V0.890409C15.8294 0.400684 15.4337 0 14.95 0H9.67353C9.18985 0 8.79412 0.400684 8.79412 0.890409Z"
                          fill="#222222"></path>
                      </svg>
                    </span>
                    <span class="mt-1 ms-2">Customers</span>
                  </p>
                  <button type="button" class="btn btnRed px-3 py-2 fw-500 border-0" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">Add Customer</button>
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
                        <th scope="col">Name</th>
                        <th scope="col">Email Id</th>
                        <th scope="col">Project Type</th>
                        <th scope="col">Location</th>
                        <th scope="col">Lead Source</th>
                        <th scope="col">Status</th>
                        <th scope="col">Pricing Visibility</th>
                        <th scope="col">Phone </th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>Andi Lane</td>
                        <td>natialicraig@gmail.com</td>
                        <td>Project name</td>
                        <td>99, Sector 33, SAS Nagar, Punjab , India</td>
                        <td>Lead Source</td>
                        <td>Active</td>
                        <td>Only Total Price</td>
                        <td>+1 9989985685</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">
                              <img src="assets/images/edit-Icon.svg" alt="">
                            </a>
                            <a href="customers-detail.html">
                              <img src="assets/images/eye-icon.svg" alt="">
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">
                              <img src="assets/images/trash-icon.svg" alt="">
                            </a>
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

    <!--Add Customer Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">First name</label>
                <input type="text" class="form-control" placeholder="Enter first name">
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Last name</label>
                <input type="text" class="form-control" placeholder="Enter last name">
              </div>
            </div>

            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Project type</label>
                <select name="" id="" class="form-control">
                  <option value="Select unit">Select project type</option>
                  <option value="Project type 01">Project type 01</option>
                  <option value="Project type 02">Project type 01</option>
                </select>
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Location</label>
                <select name="" id="" class="form-control">
                  <option value="Select unit">Select location</option>
                  <option value="">Location 01</option>
                  <option value="">Location 01</option>
                </select>
              </div>
            </div>


            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Email address</label>
                <input type="text" class="form-control" placeholder="Enter email address">
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Phone number</label>
                <input type="text" class="form-control" placeholder="Enter phone number">
              </div>
            </div>

            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Lead Source</label>
                <select name="" id="" class="form-control">
                  <option value="Select type">Select</option>
                  <option value="Lead source 01">Lead source 01</option>
                  <option value="Lead source 02">Lead source 02</option>
                </select>
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Status</label>
                <select name="" id="" class="form-control">
                  <option value="Select type">Select</option>
                  <option value="">Option 01</option>
                  <option value="">Option 02</option>
                </select>
              </div>
            </div>

            <h6>Pricing Visibility to customer</h6>
            <div class="d-flex gap-3 ">

              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                <label class="form-check-label" for="flexCheckDefault">
                  Only Total Price
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                <label class="form-check-label" for="flexCheckChecked">
                  Price for Each Category
                </label>
              </div>
            </div>
            <h6 class="mt-3 mb-2">Confidence</h6>
            <div class="range-slider">
              <input class="range-slider__range" type="range" min="1" max="3" step="1" value="1">
              <span class="range-slider__value"></span>

              <div class="range-labels">
                <span>Low</span>
                <span>Medium</span>
                <span>High</span>
              </div>
            </div>

            <hr>
            <div class="mb-3">
              <label for="formGroupExampleInput" class="form-label">Address</label>
              <input type="text" class="form-control mb-3" placeholder="Address">
              <div class="row">
                <div class="col-lg-4">
                  <input type="text" class="form-control" placeholder="City">
                </div>
                <div class="col-lg-4">
                  <input type="text" class="form-control" placeholder="State">
                </div>
                <div class="col-lg-4">
                  <input type="text" class="form-control" placeholder="Zip">
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="formGroupExampleInput" class="form-label">Notes</label>
              <textarea name="" id="" rows="2" class="form-control" placeholder="Enter note"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn border p-2 rounded vh bgpurple text-white px-3">Add</button>
          </div>
        </div>
      </div>
    </div>

    <!--Edit Customer Modal -->
    <div class="modal fade" id="EditCustomerModal" tabindex="-1" aria-labelledby="EditCustomerModalLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">First name</label>
                <input type="text" class="form-control" placeholder="Enter first name">
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Last name</label>
                <input type="text" class="form-control" placeholder="Enter last name">
              </div>
            </div>

            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Project type</label>
                <select name="" id="" class="form-control">
                  <option value="Select unit">Select project type</option>
                  <option value="Project type 01">Project type 01</option>
                  <option value="Project type 02">Project type 01</option>
                </select>
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Location</label>
                <select name="" id="" class="form-control">
                  <option value="Select unit">Select location</option>
                  <option value="">Location 01</option>
                  <option value="">Location 01</option>
                </select>
              </div>
            </div>


            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Email address</label>
                <input type="text" class="form-control" placeholder="Enter email address">
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Phone number</label>
                <input type="text" class="form-control" placeholder="Enter phone number">
              </div>
            </div>

            <div class="mb-3 row">
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Lead Source</label>
                <select name="" id="" class="form-control">
                  <option value="Select type">Select</option>
                  <option value="Lead source 01">Lead source 01</option>
                  <option value="Lead source 02">Lead source 02</option>
                </select>
              </div>
              <div class="col-lg-6">
                <label for="formGroupExampleInput" class="form-label">Status</label>
                <select name="" id="" class="form-control">
                  <option value="Select type">Select</option>
                  <option value="">Option 01</option>
                  <option value="">Option 02</option>
                </select>
              </div>
            </div>

            <h6>Pricing Visibility to customer</h6>
            <div class="d-flex gap-3 ">

              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                <label class="form-check-label" for="flexCheckDefault">
                  Only Total Price
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                <label class="form-check-label" for="flexCheckChecked">
                  Price for Each Category
                </label>
              </div>
            </div>


            <h6 class="mt-3 mb-2">Confidence</h6>
            <div class="range-slider">
              <input class="range-slider__range" type="range" min="1" max="3" step="1" value="1">
              <span class="range-slider__value"></span>

              <div class="range-labels">
                <span>Low</span>
                <span>Medium</span>
                <span>High</span>
              </div>
            </div>
            <hr>
            <div class="mb-3">
              <label for="formGroupExampleInput" class="form-label">Address</label>
              <input type="text" class="form-control mb-3" placeholder="Address">
              <div class="row">
                <div class="col-lg-4">
                  <input type="text" class="form-control" placeholder="City">
                </div>
                <div class="col-lg-4">
                  <input type="text" class="form-control" placeholder="State">
                </div>
                <div class="col-lg-4">
                  <input type="text" class="form-control" placeholder="Zip">
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="formGroupExampleInput" class="form-label">Notes</label>
              <textarea name="" id="" rows="2" class="form-control" placeholder="Enter note"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn border p-2 rounded vh bgpurple text-white px-3">Save</button>
          </div>
        </div>
      </div>
    </div>

    <!--Delete customer Modal -->
    <div class="modal fade" id="DeleteCustomerModal" tabindex="-1" aria-labelledby="DeleteCustomerLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Delete Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <span>


              <img src="assets/images/trash.svg" alt="" class="img-fluid mb-3">

            </span>
            <h4>Are you sure</h4>
            <p class="mb-0">You want to delete this customer?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-danger rounded text-white px-3">Yes, Sure</button>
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
      const settings = {
        fill: '#c49d59',
        background: '#F4F4F4'
      }

      const sliders = document.querySelectorAll('.range-slider');

      Array.prototype.forEach.call(sliders, (slider) => {

        slider.querySelector('input').addEventListener('input', (event) => {
          slider.querySelector('span').innerHTML = event.target.value;
          applyFill(event.target);
        });
        applyFill(slider.querySelector('input'));
      });
      function applyFill(slider) {
        const percentage = 100 * (slider.value - slider.min) / (slider.max - slider.min);
        const bg = `linear-gradient(90deg, ${settings.fill} ${percentage}%, ${settings.background} ${percentage + 0.1}%)`;
        slider.style.background = bg;
      }
    </script>
</body>

</html>