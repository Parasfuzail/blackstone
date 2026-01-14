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
        <div class="content-wrapper pb-4" id="dashboard">
          <div class="row justify-content-center">
            <div class="col-lg-12">
              <div class="card global-shadow  w-100 mb-3 p-4 d-flex justify-content-between align-items-start flex-row">
                <div>
                  <h5 class="fw-600 mb-3 d-flex gap-2">Perposal: Kitchen renovation with new trends
                    <a href="#"  data-bs-toggle="modal" data-bs-target="#editDetailModal"
                      class="btn btn-sm btnRed rounded-pill d-flex align-items-center justify-content-center px-1">
                      <img src="assets/images/PencilSimple.svg" alt="">
                    </a>
                  </h5>
                  <p class="mb-2">
                    <img src="assets/images/MapPinArea.svg" alt="">
                    101 Collin Street, Melbourne 3000 VIC Australia
                  </p>
                  <p class="mb-0">
                    <img src="assets/images/User.svg" alt="">
                    Sales person: Francis Mitcham
                    <a href="#" class="btn btn-sm btnRed rounded-pill ms-2">In progress
                      <img src="assets/images/PencilSimple.svg" alt="">
                    </a>
                  </p>
                </div>

                <div class="">
                  <div class="d-flex gap-3 mb-3 justify-content-end">
                    <a href="" class="btn btn-primary">Save as Template</a>
                    <a href="" class="btn btn-success">Download</a>
                    <a href="" class="btn btn-dark">Email Estimate</a>
                    <a href="" class="btn btnRed ">Add Area</a>
                  </div>
                  <div class="d-flex gap-3">
                    <div href="" class="grey-outline-btn">Missing info rows: <span>4</span></div>
                    <div href="" class="grey-outline-btn">Expected Start Date: <span>Aug 19, 2024</span></div>
                    <div href="" class="grey-outline-btn">Duration: <span>12 Weeks</span></div>
                  </div>
                </div>
              </div>
              <div class="card global-shadow p-4  mb-3  gap-3 flex-row outline-btns">
                <div class="d-flex flex-row gap-3">
                  <div class="grey-outline-btn"> Final Cost: <span>$32,562</span>
                    <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                  </div>
                  <div class="grey-outline-btn"> Final Margin: <span>5%</span> </div>
                  <div class="grey-outline-btn"> Final Profit: <span>$32,254</span> </div>
                </div>
                <div class="d-flex flex-row gap-3">
                  <div class="grey-outline-btn"> Total Sell Price: <span>$6,840</span></div>
                  <div class="grey-outline-btn"> Discount: 
                    <div class="d-flex">
                      <span>15%</span><a href="" class="ms-2"><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                    </div>
                  </div>
                  <div class="grey-outline-btn"> Final Selling Price: <span>$7,584</span></div>
                  <div class="grey-outline-btn"> Margin: <span>2%</span></div>
                  <div class="grey-outline-btn"> Comm: <span>$2,587</span></div>
                  <div class="grey-outline-btn"> Profit:: <span>$1,240</span></div>
                </div>
              </div>

              <div class="card global-shadow p-4 d-flex  gap-4 flex-row">
                <div class="table-responsive w-100">
                  <table class="table accordion w-100 accordionTable mb-0">
                    <thead>
                      <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Cost</th>
                        <th scope="col">Sell Price</th>
                        <th scope="col">Total Sell Price</th>
                        <th scope="col">Profit</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="accordion-head">
                        <th scope="row" data-bs-toggle="collapse" data-bs-target="#r1">
                          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1437_21)">
                            <path d="M10 1.875C8.39303 1.875 6.82214 2.35152 5.486 3.24431C4.14985 4.1371 3.10844 5.40605 2.49348 6.8907C1.87852 8.37535 1.71762 10.009 2.03112 11.5851C2.34463 13.1612 3.11846 14.6089 4.25476 15.7452C5.39106 16.8815 6.8388 17.6554 8.41489 17.9689C9.99099 18.2824 11.6247 18.1215 13.1093 17.5065C14.594 16.8916 15.8629 15.8502 16.7557 14.514C17.6485 13.1779 18.125 11.607 18.125 10C18.1227 7.84581 17.266 5.78051 15.7427 4.25727C14.2195 2.73403 12.1542 1.87727 10 1.875ZM13.125 10.625H6.875C6.70924 10.625 6.55027 10.5592 6.43306 10.4419C6.31585 10.3247 6.25 10.1658 6.25 10C6.25 9.83424 6.31585 9.67527 6.43306 9.55806C6.55027 9.44085 6.70924 9.375 6.875 9.375H13.125C13.2908 9.375 13.4497 9.44085 13.5669 9.55806C13.6842 9.67527 13.75 9.83424 13.75 10C13.75 10.1658 13.6842 10.3247 13.5669 10.4419C13.4497 10.5592 13.2908 10.625 13.125 10.625Z" fill="#B3B3B3"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_1437_21">
                              <rect width="20" height="20" fill="white"/>
                            </clipPath>
                            </defs>
                            </svg>
                          Bathroom
                        </th>
                        <td>1</td>
                        <td>$10,000</td>
                        <td>$10,000</td>
                        <td>$10,000</td>
                        <td>$2,000</td>
                        <td>
                          <a href="" class="btn btnRed">Add</a>
                        </td>
                      </tr>
                      <tr class="collapse accordion-collapse " id="r1" data-bs-parent=".table">
                        <td class="ps-4 fw-600">Demolition </td>
                        <td> 1 </td>
                        <td> $2,000 </td>
                        <td> $10,000 </td>
                        <td> $10,000 </td>
                        <td> $500 </td>
                        <td>  </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r1" data-bs-parent=".table">
                        <td class="ps-4">
                          <div class="table-heading fw-500 mb-2">HRP Multi Octa square <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a></div>
                          <div class="mb-2">
                            <span><span class="fw-600">Color:</span>Brown</span> &nbsp &nbsp
                            <span ><span class="fw-600">Size:</span> 400x400 mm ft</span> &nbsp &nbsp
                            <span><span class="fw-600">Brand:</span> Geometric </span>
                          </div>
                          <div class="mb-2">
                            <a href="">Other Info</a> | <a href="">Suggestions (4)</a>
                          </div>
                          <div class="text-danger">
                            <img src="assets/images/InfoRed.svg" alt="">
                            Messing required info
                          </div>
                        </td>
                        <td> 1 </td>
                        <td> $1,000 </td>
                        <td> $1,000 </td>
                        <td> $10,000 </td>
                        <td> $250 </td>
                        <td> 
                          <div class="d-flex align-items-center gap-2">
                            <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                            <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                            <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                          </div>
                        </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r1" data-bs-parent=".table">
                        <td class="ps-4"> 
                          <div>
                            Demo Each additional Cabinet
                            <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                          </div> 
                          <div class="text-danger">
                            <img src="assets/images/InfoRed.svg" alt="">
                            Messing required info
                          </div>
                        </td>
                        <td> 1 </td>
                        <td> $1,000 </td>
                        <td> $10,000 </td>
                        <td> $10,000 </td>
                        <td> $250 </td>
                        <td> 
                          <div class="d-flex align-items-center gap-2">
                            <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                            <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                            <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                          </div>
                        </td>
                      </tr>


                      <tr class="collapse accordion-collapse " id="r1" data-bs-parent=".table">
                        <td class="ps-4 fw-600">Plumbing </td>
                        <td> 1 </td>
                        <td> $2,000 </td>
                        <td> $10,000 </td>
                        <td> $10,000 </td>
                        <td> $500 </td>
                        <td>  </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r1" data-bs-parent=".table">
                        <td class="ps-4">
                          <div class="table-heading fw-500 mb-2">Prestige spout & Head Shower Set <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a></div>
                          <div class="mb-2">
                            <span><span class="fw-600">Color:</span>Brown</span> &nbsp &nbsp
                            <span ><span class="fw-600">Material::</span> Brass</span> &nbsp &nbsp
                            <span><span class="fw-600">Brand:</span> Geometric </span>
                          </div>
                          <div class="text-danger">
                            <img src="assets/images/InfoRed.svg" alt="">
                            Messing required info
                          </div>
                        </td>
                        <td> 1 </td>
                        <td> $1,000 </td>
                        <td> $1,000 </td>
                        <td> $10,000 </td>
                        <td> $250 </td>
                        <td> 
                          <div class="d-flex align-items-center gap-2">
                            <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                            <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                            <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                          </div>
                        </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r1" data-bs-parent=".table">
                        <td class="ps-4"> 
                          <div>
                            Demo Each additional Cabinet
                            <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                          </div> 
                          <div class="text-danger">
                            <img src="assets/images/InfoRed.svg" alt="">
                            Messing required info
                          </div>
                        </td>
                        <td> 1 </td>
                        <td> $1,000 </td>
                        <td> $10,000 </td>
                        <td> $10,000 </td>
                        <td> $250 </td>
                        <td> 
                          <div class="d-flex align-items-center gap-2">
                            <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                            <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                            <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                          </div>
                        </td>
                      </tr>


                      <tr class="collapse accordion-collapse " id="r1" data-bs-parent=".table">
                        <td class="ps-4 fw-600">Carpentry </td>
                        <td> 1 </td>
                        <td> $2,000 </td>
                        <td> $10,000 </td>
                        <td> $10,000 </td>
                        <td> $500 </td>
                        <td>  </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r1" data-bs-parent=".table">
                        <td class="ps-4">
                          <div class="table-heading fw-500 mb-2">Kitchen Cabinet Cost <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a></div>
                          <div class="text-danger">
                            <img src="assets/images/InfoRed.svg" alt="">
                            Messing required info
                          </div>
                        </td>
                        <td> 1 </td>
                        <td> $1,000 </td>
                        <td> $1,000 </td>
                        <td> $10,000 </td>
                        <td> $250 </td>
                        <td> 
                          <div class="d-flex align-items-center gap-2">
                            <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                            <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                            <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                          </div>
                        </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r1" data-bs-parent=".table">
                        <td class="ps-4"> 
                          <div>
                            Door Stoppers
                            <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                          </div> 
                          <div class="text-danger">
                            <img src="assets/images/InfoRed.svg" alt="">
                            Messing required info
                          </div>
                        </td>
                        <td> 1 </td>
                        <td> $1,000 </td>
                        <td> $10,000 </td>
                        <td> $10,000 </td>
                        <td> $250 </td>
                        <td> 
                          <div class="d-flex align-items-center gap-2">
                            <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                            <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                            <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                          </div>
                        </td>
                      </tr>


                      <tr data-bs-toggle="collapse" data-bs-target="#r2" class="accordion-head">
                        <th scope="row">
                          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1437_21)">
                            <path d="M10 1.875C8.39303 1.875 6.82214 2.35152 5.486 3.24431C4.14985 4.1371 3.10844 5.40605 2.49348 6.8907C1.87852 8.37535 1.71762 10.009 2.03112 11.5851C2.34463 13.1612 3.11846 14.6089 4.25476 15.7452C5.39106 16.8815 6.8388 17.6554 8.41489 17.9689C9.99099 18.2824 11.6247 18.1215 13.1093 17.5065C14.594 16.8916 15.8629 15.8502 16.7557 14.514C17.6485 13.1779 18.125 11.607 18.125 10C18.1227 7.84581 17.266 5.78051 15.7427 4.25727C14.2195 2.73403 12.1542 1.87727 10 1.875ZM13.125 10.625H6.875C6.70924 10.625 6.55027 10.5592 6.43306 10.4419C6.31585 10.3247 6.25 10.1658 6.25 10C6.25 9.83424 6.31585 9.67527 6.43306 9.55806C6.55027 9.44085 6.70924 9.375 6.875 9.375H13.125C13.2908 9.375 13.4497 9.44085 13.5669 9.55806C13.6842 9.67527 13.75 9.83424 13.75 10C13.75 10.1658 13.6842 10.3247 13.5669 10.4419C13.4497 10.5592 13.2908 10.625 13.125 10.625Z" fill="#B3B3B3"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_1437_21">
                            <rect width="20" height="20" fill="white"/>
                            </clipPath>
                            </defs>
                            </svg>
                          Room
                        </th>
                        <td>1</td>
                        <td>$10,000</td>
                        <td>$10,000</td>
                        <td>$10,000</td>
                        <td>$2,000</td>
                        <td>
                          <a href="" class="btn btnRed">Add</a>
                        </td>
                      </tr>
                      <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                        <tr class="collapse accordion-collapse " id="r2" data-bs-parent=".table">
                          <td class="ps-4 fw-600">Demolition </td>
                          <td> 1 </td>
                          <td> $2,000 </td>
                          <td> $10,000 </td>
                          <td> $10,000 </td>
                          <td> $500 </td>
                          <td>  </td>
                        </tr>
                        <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                          <td class="ps-4">
                            <div class="table-heading fw-500 mb-2">HRP Multi Octa square <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a></div>
                            <div class="mb-2">
                              <span><span class="fw-600">Color:</span>Brown</span> &nbsp &nbsp
                              <span ><span class="fw-600">Size:</span> 400x400 mm ft</span> &nbsp &nbsp
                              <span><span class="fw-600">Brand:</span> Geometric </span>
                            </div>
                            <div class="mb-2">
                              <a href="">Other Info</a> | <a href="">Suggestions (4)</a>
                            </div>
                            <div class="text-danger">
                              <img src="assets/images/InfoRed.svg" alt="">
                              Messing required info
                            </div>
                          </td>
                          <td> 1 </td>
                          <td> $1,000 </td>
                          <td> $1,000 </td>
                          <td> $10,000 </td>
                          <td> $250 </td>
                          <td> 
                            <div class="d-flex align-items-center gap-2">
                              <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                              <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                              <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                            </div>
                          </td>
                        </tr>
                        <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                          <td class="ps-4"> 
                            <div>
                              Demo Each additional Cabinet
                              <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                            </div> 
                            <div class="text-danger">
                              <img src="assets/images/InfoRed.svg" alt="">
                              Messing required info
                            </div>
                          </td>
                          <td> 1 </td>
                          <td> $1,000 </td>
                          <td> $10,000 </td>
                          <td> $10,000 </td>
                          <td> $250 </td>
                          <td> 
                            <div class="d-flex align-items-center gap-2">
                              <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                              <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                              <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                            </div>
                          </td>
                        </tr>
  
  
                        <tr class="collapse accordion-collapse " id="r2" data-bs-parent=".table">
                          <td class="ps-4 fw-600">Plumbing </td>
                          <td> 1 </td>
                          <td> $2,000 </td>
                          <td> $10,000 </td>
                          <td> $10,000 </td>
                          <td> $500 </td>
                          <td>  </td>
                        </tr>
                        <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                          <td class="ps-4">
                            <div class="table-heading fw-500 mb-2">Prestige spout & Head Shower Set <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a></div>
                            <div class="mb-2">
                              <span><span class="fw-600">Color:</span>Brown</span> &nbsp &nbsp
                              <span ><span class="fw-600">Material::</span> Brass</span> &nbsp &nbsp
                              <span><span class="fw-600">Brand:</span> Geometric </span>
                            </div>
                            <div class="text-danger">
                              <img src="assets/images/InfoRed.svg" alt="">
                              Messing required info
                            </div>
                          </td>
                          <td> 1 </td>
                          <td> $1,000 </td>
                          <td> $1,000 </td>
                          <td> $10,000 </td>
                          <td> $250 </td>
                          <td> 
                            <div class="d-flex align-items-center gap-2">
                              <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                              <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                              <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                            </div>
                          </td>
                        </tr>
                        <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                          <td class="ps-4"> 
                            <div>
                              Demo Each additional Cabinet
                              <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                            </div> 
                            <div class="text-danger">
                              <img src="assets/images/InfoRed.svg" alt="">
                              Messing required info
                            </div>
                          </td>
                          <td> 1 </td>
                          <td> $1,000 </td>
                          <td> $10,000 </td>
                          <td> $10,000 </td>
                          <td> $250 </td>
                          <td> 
                            <div class="d-flex align-items-center gap-2">
                              <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                              <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                              <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                            </div>
                          </td>
                        </tr>
  
  
                        <tr class="collapse accordion-collapse " id="r2" data-bs-parent=".table">
                          <td class="ps-4 fw-600">Carpentry </td>
                          <td> 1 </td>
                          <td> $2,000 </td>
                          <td> $10,000 </td>
                          <td> $10,000 </td>
                          <td> $500 </td>
                          <td>  </td>
                        </tr>
                        <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                          <td class="ps-4">
                            <div class="table-heading fw-500 mb-2">Kitchen Cabinet Cost <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a></div>
                            <div class="text-danger">
                              <img src="assets/images/InfoRed.svg" alt="">
                              Messing required info
                            </div>
                          </td>
                          <td> 1 </td>
                          <td> $1,000 </td>
                          <td> $1,000 </td>
                          <td> $10,000 </td>
                          <td> $250 </td>
                          <td> 
                            <div class="d-flex align-items-center gap-2">
                              <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                              <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                              <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                            </div>
                          </td>
                        </tr>
                        <tr class="collapse accordion-collapse" id="r2" data-bs-parent=".table">
                          <td class="ps-4"> 
                            <div>
                              Door Stoppers
                              <a href=""><img src="assets/images/PencilSimpleBlack.svg" alt=""></a>
                            </div> 
                            <div class="text-danger">
                              <img src="assets/images/InfoRed.svg" alt="">
                              Messing required info
                            </div>
                          </td>
                          <td> 1 </td>
                          <td> $1,000 </td>
                          <td> $10,000 </td>
                          <td> $10,000 </td>
                          <td> $250 </td>
                          <td> 
                            <div class="d-flex align-items-center gap-2">
                              <a href="" class="btn-icon green"><img src="assets/images/FileIcon.svg" alt=""></a>
                              <a href=""class="btn-icon yellow"><img src="assets/images/ImageIcon.svg" alt=""></a>
                              <a href=""class="btn-icon danger"><img src="assets/images/TrashIcon.svg" alt=""></a>
                            </div>
                          </td>
                        </tr>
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


       <!-- Estimate detail Modal -->
        <div class="modal fade" id="editDetailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Edit Proposal</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                         <div class="row g-3 mb-3">
                          <div class="col-md-6">
                            <label class="form-label text-start w-100">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" value="Deepa Ji">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label text-start w-100">Designer</label>
                            <input type="text" class="form-control" value="Sharma">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label text-start w-100">Expected Start Date<span class="text-danger">*</span></label>
                               <input type="date" class="form-control">
                          </div>
                          <div class="col-md-6">
                            <label class="form-label text-start w-100">Duration <span class="text-danger">*</span></label>
                            <select class="form-select">
                              <option selected>Select duration</option>
                              <option selected>Select duration1</option>
                                     <option selected>Select duration2</option>
                            </select>
                          </div>
                         <div class="dotted-box mb-3">
                          <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="financeToggle" onchange="toggleFinanceDetails()">
                            <label class="form-check-label fw-bold text-start w-100" for="financeToggle">
                              Finance Details
                            </label>
                          </div>

                          <!-- Finance Fields -->
                          <div id="financeFields" style="display: none;">
                            <div class="mb-3">
                              <label class="form-label text-start w-100">Finance Company <span class="text-danger">*</span></label>
                              <select class="form-select">
                                <option selected disabled>Select finance company</option>
                                <option>Company A</option>
                                <option>Company B</option>
                              </select>
                            </div>

                            <div class="row g-3">
                              <div class="col-md-4">
                                <label class="form-label text-start w-100">Tenure <span class="text-danger">*</span></label>
                                <select class="form-select">
                                  <option selected disabled>Select tenure</option>
                                  <option>6 months</option>
                                  <option>12 months</option>
                                </select>
                              </div>
                              <div class="col-md-4">
                                <label class="form-label text-start w-100">Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" placeholder="Amount">
                              </div>
                              <div class="col-md-4">
                                <label class="form-label text-start w-100">Finance Fee</label>
                                <p class="mt-2 text-start w-100">$0.00</p>
                              </div>
                            </div>
                          </div>
                        </div>
                         <p class="text-start w-100 pb-0 mb-0 text-start w-100">Pricing Visibility to Customer</p>
                          <div class="d-flex justify-content-start">
                           <div class="d-flex align-items-center gap-2">
                           <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                             <label class="form-check-label text-start w-100" for="checkboxNoLabel2">Only Total Price</label>
                             </div>
                             <div class="d-flex align-items-center gap-2">
                              <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                               <label class="form-check-label text-start w-100" for="checkboxNoLabel2">Price for Each Category</label>
                             </div>
                               <div class="d-flex align-items-center gap-2">
                                 <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                                 <label class="form-check-label text-start w-100" for="checkboxNoLabel2">Complete Breakdown</label>
                                </div>
                           </div>
                             <div class="address-box">
                          <div class="d-flex align-items-center mb-2">
                            <label class="form-label me-2 mb-0 text-start">Billing Address <span class="text-danger">*</span></label>
                            <div class="form-check d-flex align-items-center gap-2">
                              <input class="form-check-input" type="checkbox" id="sameAddress">
                              <label class="form-check-label text-start w-100" for="sameAddress">
                                Same as Customer Address
                              </label>
                            </div>
                          </div>

                          <div class="mb-2">
                            <input type="text" class="form-control" placeholder="Address Line 1">
                          </div>

                          <div class="row g-2">
                            <div class="col-md-4">
                              <input type="text" class="form-control" placeholder="City">
                            </div>
                            <div class="col-md-4">
                              <select class="form-select">
                                <option selected>Select State</option>
                                <option>Maharashtra</option>
                                <option>Delhi</option>
                                <option>Karnataka</option>
                              </select>
                            </div>
                            <div class="col-md-4">
                              <input type="text" class="form-control" placeholder="Pincode">
                            </div>
                          </div>
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <a href="add-estimate-template.html" role="button" class="btn btn-primary">Continue</a>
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
        <script>
    function toggleFinanceDetails() {
      const checkbox = document.getElementById('financeToggle');
      const details = document.getElementById('financeFields');
      details.style.display = checkbox.checked ? 'block' : 'none';
    }
  </script>
</body>

</html>