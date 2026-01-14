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
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Lightbox2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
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
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.707107 11.7071C0.316582 11.3166 0.316582 10.6834 0.707107 10.2929L10.6066 0.393398C10.9971 0.00287454 11.6303 0.00287416 12.0208 0.393398C12.4113 0.783923 12.4113 1.41709 12.0208 1.80761L2.12132 11.7071C1.7308 12.0976 1.09763 12.0976 0.707107 11.7071Z"
                        fill="#0D0000" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.706956 0.707107C1.09748 0.316582 1.73064 0.316582 2.12117 0.707107L12.0207 10.6066C12.4112 10.9971 12.4112 11.6303 12.0207 12.0208C11.6301 12.4113 10.997 12.4113 10.6065 12.0208L0.706956 2.12132C0.316431 1.7308 0.316431 1.09763 0.706956 0.707107Z"
                        fill="#0D0000" />
                    </svg>
                </button>
            </div>
            <div class="list-group list-group-flush bg-transparent">
                <a class="list-group-item list-group-item-action list-group-item-light p-3 active" href="dashboard.html">
                    <span class="menu-icons"><img src="assets/images/dashborad.svg" alt=""/></span> Dashboard
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="customers.html">
                    <span class="menu-icons"><img src="assets/images/customer.svg" alt=""/></span> Customers
                </a>
                <!-- <a class="list-group-item list-group-item-action list-group-item-light p-3" href="estimates.html">
           <span class="menu-icons"><img src="assets/images/CurrencyCircleDollar.svg" alt=""/></span>
         Estimates
        </a> -->
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="project.html">
                    <span class="menu-icons"><img src="assets/images/project.svg" alt=""/></span> Projects
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="login.html">
                    <span class="menu-icons">
            <img src="assets/images/logout.svg" alt=""/>
          </span> Logout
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
                  1-1h10c.5523 0 1 .4477 1 1s-.4477 1-1 1h-10c-.55228 0-1-.4477-1-1zm0 6c0-.5523.44772-1 1-1h5c.55228 0 1 .4477 1 1s-.44772 1-1 1h-5c-.55228 0-1-.4477-1-1z" fill="rgb(0,0,0)" fill-rule="evenodd"></path>
                        </svg>
                    </button>
                    <h5 class="mb-0 pb-0 ps-2"><img src="assets/images/logo-blackstone.png" alt="Serv Logo" class="logo" style="width:130px" /></h5>
                    <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-profile d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="d-flex align-items-center">
                                    <div class="">
                                        <img src="assets/images/settings-dark.svg" alt="" width="24px" height="24px">
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end custom-dropdown" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="users.html">
                                    <img src="assets/images/User.svg" alt="" width="24px" height="24px"> Users
                                </a>
                                <a class="dropdown-item" href="roles.html">
                                    <img src="assets/images/User.svg" alt="" width="24px" height="24px"> Roles
                                </a>
                                <a class="dropdown-item" href="terms-and-conditions.html">
                                    <img src="assets/images/files.svg" alt="" width="24px" height="24px"> Terms and Conditions
                                </a>
                                <a class="dropdown-item" href="company-settings.html">
                                    <img src="assets/images/buildings.svg" alt="" width="24px" height="24px"> Company Settings
                                </a>
                                <a class="dropdown-item" href="global-settings.html">
                                    <img src="assets/images/globe.svg" alt="Global Settings" width="24px" height="24px"> Global Settings
                                </a>
                                <a class="dropdown-item" href="estimate-template.html">
                                    <img src="assets/images/CurrencyCircleDollar.svg" alt="Estimate Template" width="24px" height="24px"> Estimate Template
                                </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-profile d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="d-flex align-items-center me-3">
                                    <div class="avtar_01 me-2">
                                        <img src="assets/images/user-07.png" alt="" class="fir-img" />
                                    </div>
                                    <div class="">
                                        <p class="mb-0 colorBlack fw-600 lHeight">Armor Sios</p>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end custom-dropdown" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="login.html">
                                    <svg id="svg8" height="17" viewBox="0 0 6.3499999 6.3500002" width="17" xmlns="http://www.w3.org/2000/svg" xmlns:svg="http://www.w3.org/2000/svg">
                                        <g id="layer1" transform="translate(0 -290.65)">
                                            <path id="path52" d="m3.1721577 291.17917a.26463566.26580324 0 0 0 -.262025.26889v2.12674a.26486756.26603617 0 0 0 .5297351 0v-2.12674a.26463566.26580324 0 0 0 -.2677101-.26889zm1.5437259.53311a.26463566.26580324 0 0 0 -.025842.00052.26463566.26580324 0 0 0 -.1467753.46926c.4583643.39096.7483457.97287.7483479 1.62632.0000018 1.17989-.9432648 2.13089-2.1153231 2.13089-1.1720581 0-2.1173921-.951-2.1173901-2.13089.000002-.64967.2862991-1.22762.7400788-1.61853a.26467261.26584036 0 1 0 -.343681-.40438c-.5664588.48798-.92612958 1.21533-.92613207 2.02291-.00000238 1.46669 1.18858337 2.66244 2.64712517 2.66244 1.4585422 0 2.6445438-1.19575 2.6445414-2.66244-.0000027-.81229-.3632264-1.54263-.9354347-2.03069a.26463566.26580324 0 0 0 -.1695153-.0654z"
                                            font-variant-ligatures="normal" font-variant-position="normal" font-variant-caps="normal" font-variant-numeric="normal" font-variant-alternates="normal" font-feature-settings="normal" text-indent="0" text-align="start"
                                            text-decoration-line="none" text-decoration-style="solid" text-decoration-color="rgb(0,0,0)" text-transform="none" text-orientation="mixed" white-space="normal" shape-padding="0" isolation="auto" mix-blend-mode="normal"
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
                <div class="content-wrapper pb-3" id="dashboard">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="global-content position-relative w-100">
                                <div class="border-0">
                                    <div class="card global-shadow p-4 w-100">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <!-- Display mode -->
                                                <h4 id="nameDisplay" class="fw-bold mb-0 d-flex align-items-center gap-2">Arun</h4>
                                                <!-- Edit mode (hidden initially) -->
                                                <div id="editInputGroup" class="input-group" style="display: none;">
                                                    <input type="text" id="nameInput" class="form-control form-control-sm" value="Arun">
                                                    <div class="d-flex align-items-center gap-2 ms-3">
                                                        <a onclick="saveName()">
                                                            <img src="assets/images/save.svg" width="25px" alt="" />
                                                        </a>
                                                        <a onclick="cancelEdit()">
                                                            <img src="assets/images/close.svg" width="20px" alt="" />
                                                        </a>
                                                    </div>
                                                </div>
                                                <button class="btn text-white" onclick="enableEdit()">
                                                    <svg height="20px" viewBox="0 0 492.49284 492" width="20px" xmlns="http://www.w3.org/2000/svg" id="fi_1828911">
                                                        <path d="m304.140625 82.472656-270.976563 270.996094c-1.363281 1.367188-2.347656 3.09375-2.816406 4.949219l-30.035156
                                                             120.554687c-.898438 3.628906.167969 7.488282 2.816406 10.136719 2.003906 2.003906 4.734375 3.113281 7.527344 3.113281.855469
                                                              0 1.730469-.105468 2.582031-.320312l120.554688-30.039063c1.878906-.46875 3.585937-1.449219 4.949219-2.8125l271-270.976562zm0 0" fill="green">
                                                        </path>
                                                        <path d="m476.875 45.523438-30.164062-30.164063c-20.160157-20.160156-55.296876-20.140625-75.433594 0l-36.949219 36.949219 105.597656
                                                             105.597656 36.949219-36.949219c10.070312-10.066406 15.617188-23.464843 15.617188-37.714843s-5.546876-27.648438-15.617188-37.71875zm0 0" fill="green">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addareaModal">Add Area</button>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table align-middle" id="estimate-template-table">
                                                <thead>
                                                    <tr>
                                                        <th>Title</th>
                                                        <th>Qty</th>
                                                        <th>Unit</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Parent Block 1 -->
                                                    <tr class="accordion-toggle">
                                                        <td class="w-75">
                                                            <img class="toggle-icon" src="https://datatables.net/examples/resources/details_open.png" alt="Toggle Icon" onclick="toggleRow('category-1', ['category-2', 'category-3'], this)"> Test 1 <i class="bi bi-pencil ms-2"></i>
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Action</button>
                                                                <ul class="dropdown-menu custom-dropdown">
                                                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#additemsModal">Add Item</a></li>
                                                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#assemblyModal">Add Assembly</a></li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!-- Category 1 -->
                                                    <tr class="collapse-row category-1 accordion-toggle" id="category-1">
                                                        <td class="ps-4">
                                                            <img class="toggle-icon" src="https://datatables.net/examples/resources/details_open.png" alt="Toggle Icon" onclick="toggleNestedRow('category-2', this)"> Deepa Category 1
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteLocationModal">
                                                                <img src="assets/images/trash-white.svg" alt="">
                                                            </button>
                                                        </td>
                                                    </tr>

                                                    <!-- Item inside Category 1 -->
                                                    <tr class="collapse-row category-2" id="category-2">
                                                        <td class="ps-5">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <div>
                                                                    <h6 class="mb-1">Example Item 1</h6>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>2</td>
                                                        <td>Sqr ft</td>
                                                        <td>
                                                            <div class="d-flex gap-2 align-items-center">
                                                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteLocationModal">
                                                                    <img src="assets/images/trash-white.svg" alt="">
                                                                </button>
                                                                <button class="btn btn-secondary btn_32" data-bs-toggle="modal" data-bs-target="#noteModal">
                                                                    <img src="assets/images/note-white.svg" alt="">
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!-- Item inside Category 3 -->
                                                    <tr class="collapse-row category-3" id="category-3">
                                                        <td class="ps-5">
                                                            <div class="d-flex align-items-center gap-3 ps-5">
                                                                <div class="image-box">
                                                                    <img src="https://media.istockphoto.com/id/1147544807/vector/thumbnail-image-vector-graphic.jpg?s=612x612&w=0&k=20&c=rnCKVbdxqkjlcs3xH87-9gocETqpspHFXu5dIGB4wuM=" alt="Preview" class="w-100 h-100 object-fit-cover">
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-1">Example Item 2</h6>
                                                                    <a href="#">More Info</a>

                                                                    <p class="missing-info mb-0 d-flex align-items-center">Missing required info
                                                                        <button class="btn btn-sm btn-primary ms-1" data-bs-toggle="modal" data-bs-target="#confrimModal">Set as Main Item</button>

                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>2</td>
                                                        <td>Sqr ft</td>
                                                        <td>
                                                            <div class="d-flex gap-2 align-items-center">
                                                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteLocationModal">
                                                                    <img src="assets/images/trash-white.svg" alt="">
                                                                </button>
                                                                <button class="btn btn-secondary btn_32" data-bs-toggle="modal" data-bs-target="#noteModal">
                                                                    <img src="assets/images/note-white.svg" alt="">
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!-- Parent Block 2 -->
                                                    <tr class="accordion-toggle">
                                                        <td class="w-75">
                                                            <img class="toggle-icon" src="https://datatables.net/examples/resources/details_open.png" alt="Toggle Icon" onclick="toggleRow('category-3', this)"> Test 2 <i class="bi bi-pencil ms-2"></i>
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Action</button>
                                                                <ul class="dropdown-menu custom-dropdown">
                                                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#additemsModal">Add Item</a></li>
                                                                    <li><a class="dropdown-item" href="#">Add Assembly</a></li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!-- Category 2 -->
                                                    <tr class="collapse-row category-3 accordion-toggle">
                                                        <td class="ps-4">
                                                            <img class="toggle-icon" src="https://datatables.net/examples/resources/details_open.png" alt="Toggle Icon" onclick="toggleNestedRow('category-4', this)"> Deepa Category 2
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteLocationModal">
                                                                <img src="assets/images/trash-white.svg" alt="">
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <!-- Item inside Category 2 -->
                                                    <tr class="collapse-row category-4">
                                                        <td class="ps-5">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <div class="image-box">
                                                                    <img src="https://media.istockphoto.com/id/1147544807/vector/thumbnail-image-vector-graphic.jpg?s=612x612&w=0&k=20&c=rnCKVbdxqkjlcs3xH87-9gocETqpspHFXu5dIGB4wuM=" alt="Preview" class="w-100 h-100 object-fit-cover">
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-1">Example Item 2</h6>
                                                                    <a href="#">More Info</a> <span class="text-muted">|</span>
                                                                    <button class="btn btn-sm btn-primary ms-1">Add Suggestions</button>
                                                                    <p class="missing-info mb-0">Missing required info</p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>5</td>
                                                        <td>Sqr ft</td>
                                                        <td>
                                                            <div class="d-flex gap-2 align-items-center">
                                                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteLocationModal">
                                                                    <img src="assets/images/trash-white.svg" alt="">
                                                                </button>
                                                                <button class="btn btn-secondary btn_32" data-bs-toggle="modal" data-bs-target="#noteModal">
                                                                    <img src="assets/images/note-white.svg" alt="">
                                                                </button>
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
            </div>
        </div>

        <!-- Add Estimate Template Modal -->
        <div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Estimate Template</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" class="row g-4">
                            <div class="col-lg-12">
                                <label for="companyName" class="fieldrequired">Estimate Template Name</label>
                                <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter estimate template name">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Add</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Items Modal -->
        <div class="modal fade" id="editItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Item</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" class="row g-4">
                            <div class="col-lg-12">
                                <label for="companyName" class="fieldrequired">Name</label>
                                <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter items name">
                            </div>
                            <div class="col-lg-6">
                                <label for="companyName" class="fieldrequired block form-label">Category</label>
                                <select class="form-select me-2 mt-1">
                                    <option value="">Category</option>
                                    <option value="Replaced category">Replaced category</option>
                                    <option value="Deepa Category">Deepa Category</option>
                                    <option value="Navya">Navya</option>
                                    <option value="Jio">Jio</option>
                                    <option value="Tap">Tap</option>
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <label for="companyName" class="fieldrequired block form-label">Sub Category</label>
                                <select class="form-select me-2 mt-1">
                                    <option value="">Select Sub Category</option>
                                    <option value="Replaced category">Replaced category</option>
                                    <option value="Deepa Category">Deepa Category</option>
                                    <option value="Navya">Navya</option>
                                    <option value="Jio">Jio</option>
                                    <option value="Tap">Tap</option>
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex align-items-center gap-2 justify-content-between">
                                    <label for="companyName" class="fieldrequired block form-label">Unit</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Not Applicable
                                        </label>
                                    </div>
                                </div>
                                <select class="form-select me-2 mt-1">
                                    <option value="">Select Unit</option>
                                    <option value="Sqr ft">Sqr ft</option>
                                    <option value="Sqr m">Meter</option>
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <label for="companyName" class="fieldrequired block">Type</label>
                                <select class="form-select me-2 mt-1">
                                    <option value="">Select Type</option>
                                    <option value="Sqr ft">Labor</option>
                                    <option value="Sqr m">Material</option>
                                </select>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                                    <label class="form-check-label" for="flexCheckChecked">
                                        Do Not Add Margin
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label mb-0">Picture:</label>
                                <label class="custom-upload w-100 mt-1">
                                    <!-- Upload Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.6a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5V10.4a.5.5 0 0 1 1 0v2.6a1.5 1.5 0 0 1-1.5 1.5H1.5A1.5 1.5 0 0 1 0 13V10.4a.5.5 0 0 1 .5-.5z" />
                                        <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 1 1-.708.708L8.5 2.707V10.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z" />
                                    </svg>
                                    Click to Upload
                                    <input type="file" name="file" />
                                </label>
                                <span class="small text-muted">
                                    Only *.png, *.jpg and *.jpeg image files are accepted. Max image size: 500px x 500px
                                </span>
                            </div>
                            <div class=" col-lg-6">
                                <label for="companyName" class=" block">Vendor Link</label>
                                <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter items name">
                            </div>
                            <div class="col-lg-12">
                                <label for="companyName" class=" block">Description</label>
                                <textarea class="form-control mt-1" id="companyName" placeholder="Enter items name"></textarea>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked2">
                                    <label class="form-check-label" for="flexCheckChecked2">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Items Modal -->
        <div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Item</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <img src="assets/images/delete-items.svg" alt="delete-location" class="img-fluid mb-3">
                        </div>
                        <div class="">
                            <h5 class="mb-1 fw-600">Are you sure</h5>
                            <p class="mb-0"> You want to delete this item? This action cannot be undone.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-danger">Delete</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Add Suggestions Modal -->
        <div class="modal fade" id="addsuggestionsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Suggestions</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card">
                            <div class="row">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                                    <div>
                                        <button class="btn btn-sm btn-primary ms-1">Add Suggestions</button>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="datatable-custom-filters d-flex align-items-center"></div>
                                        <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">
                                    </div>
                                </div>
                                <table class="isplay w-100" id="company-settings-table">
                                    <thead>
                                        <tr>
                                            <th scope="col"></th>
                                            <th scope=" col">Qty</th>
                                            <th scope="col">Name</th>
                                            <th scope=" col">Unit</th>
                                            <th scope="col">Unit Price</th>
                                            <th scope=" col">Picture</th>
                                            <th scope="col">Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item </td>
                                            <td>meter</td>
                                            <td>$900.00</td>
                                            <td>
                                                <a href="http://217.15.168.139/images/PlaceHolderImage.jpg" data-lightbox="item-gallery" data-title="Item Image">
                                                    <img src="http://217.15.168.139/images/PlaceHolderImage.jpg" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                                </a>
                                            </td>
                                            <td>This is notes entered in item. </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item </td>
                                            <td>meter</td>
                                            <td>$900.00</td>
                                            <td>
                                                <a href="http://217.15.168.139/images/PlaceHolderImage.jpg" data-lightbox="item-gallery" data-title="Item Image">
                                                    <img src="http://217.15.168.139/images/PlaceHolderImage.jpg" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                                </a>
                                            </td>
                                            <td>This is notes entered in item. </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item </td>
                                            <td>meter</td>
                                            <td>$900.00</td>
                                            <td>
                                                <a href="http://217.15.168.139/images/PlaceHolderImage.jpg" data-lightbox="item-gallery" data-title="Item Image">
                                                    <img src="http://217.15.168.139/images/PlaceHolderImage.jpg" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                                </a>
                                            </td>
                                            <td>This is notes entered in item. </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item </td>
                                            <td>meter</td>
                                            <td>$900.00</td>
                                            <td>
                                                <a href="http://217.15.168.139/images/PlaceHolderImage.jpg" data-lightbox="item-gallery" data-title="Item Image">
                                                    <img src="http://217.15.168.139/images/PlaceHolderImage.jpg" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                                </a>
                                            </td>
                                            <td>This is notes entered in item. </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Add</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Confirmation Modal -->
        <div class="modal fade" id="confrimModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <!-- <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Estimate Template</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div> -->
                    <div class="modal-body">
                        <div class="text-center"><img src="assets/images/info12.svg" alt="" style="width: 100px; padding: 20px 0;" /></div>
                        <h4 class="text-center">Confirmation</h4>
                        <p class="text-center">Are you sure you want to set this as the main item?</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Add</button>
                    </div>
                </div>
            </div>
        </div>



        <!-- add area Modal -->
        <div class="modal fade" id="addareaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Area <button class="btn btn-sm btn-primary ms-1" onclick="showMoreCategories()">Add More</button></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 d-flex align-items-center gap-3">
                            <input type="text" class="form-control" placeholder="Enter area name">
                            <span>
                               <svg id="fi_4980658" height="40" viewBox="0 0 512 512" width="40" xmlns="http://www.w3.org/2000/svg" data-name="Layer 1">
                                <g fill-rule="evenodd"><path d="m443.3 0h-374.6a68.781 68.781 0 0 0 -68.7 68.7v374.6a68.779 68.779 0 0 0 68.7 68.7h374.6a68.778 68.778 0 0 0 68.7-68.7v-374.6a68.781 68.781 0 0 0 -68.7-68.7z" fill="#ff3f5b"></path>
                                    <path d="m359.45 168.73h-51v-12.86a36.913 36.913 0 0 0 -36.871-36.87h-31.158a36.913 36.913 0 0 0 -36.872 36.87v12.86h-51a12 12 0 0 0 0 24h6.44v168.38a31.932 31.932 0 0 0 31.89 31.89h130.241a31.93 31.93 0 0 0 31.889-31.89v-168.38h6.439a12 12 0 0 0 0-24zm-131.9-12.86a12.878 12.878 0 0 1 12.869-12.87h31.162a12.879 12.879 0 0 1 12.868 12.87v12.86h-56.9v-12.86zm101.46 205.24a8 8 0 0 1 -7.891 7.89h-130.238a8 8 0 0 1 -7.892-7.89v-168.38h146.021zm-111.87-28.02v-100.8a12 12 0 1 1 24 0v100.8a12 12 0 0 1 -24 0zm53.721 0v-100.8a12 12 0 1 1 24 0v100.8a12 12 0 1 1 -24 0z" fill="#fff"></path></g></svg>
                            </span>
                        </div>
                        <h5 class="mb-3">Select Category</h5>
                        <div class="row g-2">
                            <!-- Repeat this column block for each category -->
                            <div class="col-6 col-md-4">
                                <label class="category-box w-100">
                                    <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1404/1404945.png" class="category-icon" alt="Icon">
                                    <div>Navya</div>
                                </label>
                            </div>
                            <div class="col-6 col-md-4">
                                <label class="category-box w-100">
                                    <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995686.png" class="category-icon" alt="Icon">
                                    <div>Jio</div>
                                </label>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="category-box w-100">
                                    <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995565.png" class="category-icon" alt="Icon">
                                    <div>Replaced category</div>
                                </label>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="category-box w-100">
                                    <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995646.png" class="category-icon" alt="Icon">
                                    <div>Deepa Category</div>
                                </label>
                            </div>
                            <!-- Additional numbered categories -->
                            <div class="col-6 col-md-4">
                                <label class="category-box w-100">
                                    <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995477.png" class="category-icon" alt="Icon">
                                    <div>1</div>
                                </label>
                            </div>
                        </div>

                        <!-- Hidden category section -->
                        <div id="moreCategories" style="display: none;">
                            <div class="mb-3 d-flex align-items-center gap-3 mt-4">
                                <input type="text" class="form-control" placeholder="Enter area name">
                                <span>
                               <svg id="fi_4980658" height="40" viewBox="0 0 512 512" width="40" xmlns="http://www.w3.org/2000/svg" data-name="Layer 1">
                                <g fill-rule="evenodd"><path d="m443.3 0h-374.6a68.781 68.781 0 0 0 -68.7 68.7v374.6a68.779 68.779 0 0 0 68.7 68.7h374.6a68.778 68.778 0 0 0 68.7-68.7v-374.6a68.781 68.781 0 0 0 -68.7-68.7z" fill="#ff3f5b"></path>
                                    <path d="m359.45 168.73h-51v-12.86a36.913 36.913 0 0 0 -36.871-36.87h-31.158a36.913 36.913 0 0 0 -36.872 36.87v12.86h-51a12 12 0 0 0 0 24h6.44v168.38a31.932 31.932 0 0 0 31.89 31.89h130.241a31.93 31.93 0 0 0 31.889-31.89v-168.38h6.439a12 12 0 0 0 0-24zm-131.9-12.86a12.878 12.878 0 0 1 12.869-12.87h31.162a12.879 12.879 0 0 1 12.868 12.87v12.86h-56.9v-12.86zm101.46 205.24a8 8 0 0 1 -7.891 7.89h-130.238a8 8 0 0 1 -7.892-7.89v-168.38h146.021zm-111.87-28.02v-100.8a12 12 0 1 1 24 0v100.8a12 12 0 0 1 -24 0zm53.721 0v-100.8a12 12 0 1 1 24 0v100.8a12 12 0 1 1 -24 0z" fill="#fff"></path></g></svg>
                            </span>
                            </div>
                            <h5 class="mb-3">Select Category</h5>
                            <div class="row g-2 mt-3">
                                <div class="col-6 col-md-4">
                                    <label class="category-box w-100">
                                        <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                        <img src="https://cdn-icons-png.flaticon.com/512/1995/1995646.png" class="category-icon" alt="Icon">
                                        <div>Deepa Category</div>
                                    </label>
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="category-box w-100">
                                        <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                        <img src="https://cdn-icons-png.flaticon.com/512/1995/1995646.png" class="category-icon" alt="Icon">
                                        <div>Deepa Category</div>
                                    </label>
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="category-box w-100">
                                        <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                        <img src="https://cdn-icons-png.flaticon.com/512/1995/1995646.png" class="category-icon" alt="Icon">
                                        <div>Deepa Category</div>
                                    </label>
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="category-box w-100">
                                        <input type="checkbox" class="form-check-input" onchange="toggleSelect(this)">
                                        <img src="https://cdn-icons-png.flaticon.com/512/1995/1995646.png" class="category-icon" alt="Icon">
                                        <div>Deepa Category</div>
                                    </label>
                                </div>
                                <!-- Add more categories as needed -->
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button class="btn btn-dark">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add items-->
        <div class="modal fade" id="additemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600 fs-12" id="exampleModalLabel">Add Item</h1>
                        <div>
                            <button class="btn btn-sm btn-primary ms-1">Add to Estimate</button>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="card">
                            <div class="row">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="datatable-custom-filters d-flex align-items-center"></div>
                                        <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2 no-wrap">
                                            <label>Filter by:</label>
                                            <select class="form-select fs-14" aria-label="Default select example">
                                                <option selected>Filter by Category</option>
                                                <option value="1">Admin Category</option>
                                                <option value="2">Deepa Category</option>
                                                <option value="3">Amit Category</option>
                                            </select>
                                            <select class="form-select fs-14" aria-label="Default select example">
                                                <option selected>Filter by Sub Category</option>
                                                <option value="1">All Sub Category</option>
                                                <option value="2">Delhi</option>
                                                <option value="3">Chd</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <table class="isplay w-100" id="company-settings-table2">
                                    <thead>
                                        <tr>
                                            <th scope="col"></th>
                                            <th scope="col">Qty</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Category</th>
                                            <th scope="col">Sub Category</th>
                                            <th scope="col">Unit</th>
                                            <th scope="col">Unit Price</th>
                                            <th scope="col">Picture</th>
                                            <th scope="col">Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item </td>
                                            <td>Deepa Category</td>
                                            <td>Sub category 3june</td>
                                            <td>meter</td>
                                            <td>$500.00</td>
                                            <td>
                                                <a href="http://217.15.168.139/images/PlaceHolderImage.jpg" data-lightbox="item-gallery" data-title="Item Image">
                                                    <img src="http://217.15.168.139/images/PlaceHolderImage.jpg" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                                </a>
                                            </td>
                                            <td>This is notes entered in item. </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item </td>
                                            <td>Deepa Category</td>
                                            <td>Sub category 3june</td>
                                            <td>meter</td>
                                            <td>$500.00</td>
                                            <td>
                                                <a href="http://217.15.168.139/images/PlaceHolderImage.jpg" data-lightbox="item-gallery" data-title="Item Image">
                                                    <img src="http://217.15.168.139/images/PlaceHolderImage.jpg" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                                </a>
                                            </td>
                                            <td>This is notes entered in item. </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Add</button>
                    </div> -->
                </div>
            </div>
        </div>

        <!-- Assembly-->
        <div class="modal fade" id="assemblyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600 fs-12" id="exampleModalLabel">Assembly</h1>
                        <div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="card">
                            <div class="row">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="datatable-custom-filters d-flex align-items-center"></div>
                                        <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">
                                    </div>
                                </div>
                                <table class="isplay w-100" id="company-settings-table3">
                                    <thead>
                                        <tr>
                                            <th scope="col">Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><a href="javascript:;" data-bs-toggle="modal" data-bs-target="#assemblytwoModal">2</a></td>
                                        </tr>
                                        <tr>
                                            <td><a href="javascript:;" data-bs-toggle="modal" data-bs-target="#assemblytwoModal">3</a></td>
                                        </tr>
                                        <tr>
                                            <td>abc</td>
                                        </tr>
                                        <tr>
                                            <td>dasd</td>
                                        </tr>
                                        <tr>
                                            <td>Deepa Assembly</td>
                                        </tr>
                                        <tr>
                                            <td>Electricity</td>
                                        </tr>
                                        <tr>
                                            <td>Material</td>
                                        </tr>
                                        <tr>
                                            <td>Electricity</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assembly2-->
        <div class="modal fade" id="assemblytwoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600 fs-12" id="exampleModalLabel">Add Item</h1>
                        <div>

                            <button type="button" class="btn-close" data-bs-target="#assemblyModal" data-bs-toggle="modal" data-bs-dismiss="modal"></button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="card">
                            <div class="row">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="datatable-custom-filters d-flex align-items-center"></div>
                                        <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-outline-secondary py-1 fs-12" data-bs-target="#assemblyModal" data-bs-toggle="modal" data-bs-dismiss="modal">Back to List</button>
                                        <button class="btn btn-sm btn-primary ms-1">Add to Estimate</button>
                                    </div>
                                </div>
                                <table class="isplay w-100" id="company-settings-table4">
                                    <thead>
                                        <tr>
                                            <th scope="col"></th>
                                            <th scope="col">Qty</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Unit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>3rd june</td>
                                            <td>meter</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item</td>
                                            <td>meter</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item</td>
                                            <td>meter</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input class="form-check-input" type="checkbox">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control w-90">
                                            </td>
                                            <td>Aditi item</td>
                                            <td>meter</td>
                                        </tr>
                                    </tbody>
                                </table>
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
        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Lightbox2 JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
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
              $('#estimate-template-table').DataTable({
                dom: 't<"bottom"ip><"clear">',
                ordering: false,
                language: {
                  search: "",
                  searchPlaceholder: "Search items..."
                },
                autoWidth: false,
                columnDefs: [
                  { targets: '_all', className: 'text-nowrap' }
                ]
              });
            });
        
            function toggleRow(category, el) {
              const rows = document.querySelectorAll(`.collapse-row.${category}`);
              const isVisible = rows[0]?.classList.contains('show');
              rows.forEach(row => row.classList.toggle('show'));
              el.src = isVisible
                ? "https://datatables.net/examples/resources/details_open.png"
                : "https://datatables.net/examples/resources/details_close.png";
            }
        
            function toggleNestedRow(nestedCategory, el) {
              const rows = document.querySelectorAll(`.collapse-row.${nestedCategory}`);
              const isVisible = rows[0]?.classList.contains('show');
              rows.forEach(row => row.classList.toggle('show'));
              el.src = isVisible
                ? "https://datatables.net/examples/resources/details_open.png"
                : "https://datatables.net/examples/resources/details_close.png";
            }
        </script>
        
        <script>
            $(document).ready(function () {
                const table = $('#company-settings-table, #company-settings-table4').DataTable({
                    dom: 't<"bottom"ip><"clear">',
                    language: {
                        search: "",
                        searchPlaceholder: "Search items..."
                    },
                    autoWidth: false,
                    columnDefs: [
                        { targets: '_all', className: 'text-nowrap' }
                    ]
                });

                const filterRow = $('.datatable-custom-filters');
             

                $('#categoryDropdown, #subCategoryDropdown, #statusDropdown').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'resolve'
                });


                $('#categoryDropdown').on('change', function () {
                    table.column(3).search(this.value).draw();
                });
                $('#subCategoryDropdown').on('change', function () {
                    table.column(4).search(this.value).draw();
                });
                $('#statusDropdown').on('change', function () {
                    table.column(8).search(this.value).draw();
                });

                $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                });
            });
        </script>

        <script>
            function toggleSelect(checkbox) {
                const box = checkbox.closest('.category-box');
                if (checkbox.checked) {
                  box.classList.add('selected');
                } else {
                  box.classList.remove('selected');
                }
              }
        </script>
        <script>
            function showMoreCategories() {
                document.getElementById("moreCategories").style.display = "block";
              }
            
              function toggleSelect(checkbox) {
                const box = checkbox.closest('.category-box');
                if (checkbox.checked) {
                  box.classList.add('selected');
                } else {
                  box.classList.remove('selected');
                }
              }
        </script>

        <script>
            $(document).ready(function () {
                const table = $('#company-settings-table2 , #company-settings-table3').DataTable({
                    dom: 't<"bottom"ip><"clear">',
                    language: {
                        search: "",
                        searchPlaceholder: "Search items..."
                    },
                    autoWidth: false,
                    columnDefs: [
                        { targets: '_all', className: 'text-nowrap' }
                    ]
                });

                const filterRow = $('.datatable-custom-filters');

                $('#categoryDropdown, #subCategoryDropdown, #statusDropdown').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'resolve'
                });


                $('#categoryDropdown').on('change', function () {
                    table.column(3).search(this.value).draw();
                });
                $('#subCategoryDropdown').on('change', function () {
                    table.column(4).search(this.value).draw();
                });
                $('#statusDropdown').on('change', function () {
                    table.column(8).search(this.value).draw();
                });

                $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                });
            });
        </script>

        <script>
            function enableEdit() {
                document.getElementById('nameDisplay').style.display = 'none';
                document.getElementById('editInputGroup').style.display = 'flex';
                document.getElementById('nameInput').focus();
              }
              function saveName() {
                const newName = document.getElementById('nameInput').value.trim();
                if (newName !== "") {
                  document.getElementById('nameDisplay').childNodes[0].textContent = newName + " ";
                }
                cancelEdit(); // hide input and show label
              }
            
              function cancelEdit() {
                document.getElementById('editInputGroup').style.display = 'none';
                document.getElementById('nameDisplay').style.display = 'flex';
              }
        </script>
</body>
</html>