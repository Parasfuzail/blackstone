@extends('admin/layouts.master') @section('content')

<div class="row">
                            <div class="global-content position-relative w-100">
                                <div class="border-0">
                                    <div class="card global-shadow p-4 w-100">

                                        <div class="d-flex justify-content-between align-items-center mb-0 flex-wrap gap-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <h5 class="mb-0 fw-600">Estimate</h5>
                                                <button class="btn btn-primary px-3 py-2 fw-normal border-0"
                                                    id="addLocationBtn" data-bs-toggle="modal"
                                                    data-bs-target="#addestimateModal">Add Estimate</button>
                                            </div>
                                             <div class="d-flex align-items-center gap-2">
                                                <span class="filter-label filter-block">Filter by:</span>
                                                <select class="js-example-basic-single" name="state">
                                                <option value="AL">Alabama</option>
                                                <option value="WY">Wyoming</option>
                                                 <option value="AL">Alabama</option>
                                                <option value="WY">Wyoming</option>
                                                 <option value="AL">Alabama</option>
                                                <option value="WY">Wyoming</option>
                                                 <option value="AL">Alabama</option>
                                                <option value="WY">Wyoming</option>
                                                 <option value="AL">Alabama</option>
                                                <option value="WY">Wyoming</option>
                                                </select>
                                                <select class="form-select form-select-sm" style="width: auto;">
                                                <option selected>All Designers</option>
                                                <option>Designer A</option>
                                                <option>Designer B</option>
                                                </select>
                                                <select class="form-select form-select-sm" style="width: auto;">
                                                <option selected>All Project Types</option>
                                                <option>Type A</option>
                                                <option>Type B</option>
                                                </select>
                                                <select class="form-select form-select-sm" style="width: auto;">
                                                <option selected>All Status</option>
                                                <option>Pending</option>
                                                <option>Completed</option>
                                                </select>
                                                <select class="form-select form-select-sm" style="width: auto;">
                                                <option selected>All Confidence</option>
                                                <option>High</option>
                                                <option>Low</option>
                                                </select>
                                            </div>
                                        </div>
                                        <table class="isplay w-100 blocktable" id="company-settings-table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Customer</th>
                                                    <th scope=" col">Porject Type</th>
                                                    <th scope="col">Title</th>
                                                    <th scope=" col">Designer</th>
                                                    <th scope="col">Confidence</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Status Date</th>
                                                    <th scope="col">Age</th>
                                                    <th scope=" col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Aakash akash</td>
                                                    <td>Reconstruction</td>
                                                    <td>Tesint</td>
                                                    <td>Neeraj Singh</td>
                                                    <td><span class="text-warning">Medium</span></td>
                                                    <td>
                                                       <span class="text-success">Created</span>
                                                        </td>
                                                    <td>06-26-2025</td>
                                                    <td>Today</td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <a href="estimate-details.html">
                                                             <img src="assets/images/eye-icon.svg" alt="">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                       <tr>
                                                    <td>Aakash akash</td>
                                                    <td>Reconstruction</td>
                                                    <td>Tesint</td>
                                                    <td>Neeraj Singh</td>
                                                    <td><span class="text-warning">Medium</span></td>
                                                    <td>
                                                       <span class="text-danger">Contracted</span>
                                                        </td>
                                                    <td>06-26-2025</td>
                                                    <td>Today</td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <a href="estimate-details.html">
                                                             <img src="assets/images/eye-icon.svg" alt="">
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
                    
                    <div class="modal fade" id="addestimateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Estimate Template</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                         <!-- Stepper Header -->
             <!-- Stepper Header -->
  <div class="d-flex justify-content-between mb-4" id="stepperHeader">
    <div class="text-center flex-fill step-header active" id="step-header-0">
      <div class="step-circle">1</div><small>Customer</small>
    </div>
    <div class="text-center flex-fill step-header" id="step-header-1">
      <div class="step-circle">2</div><small>Estimate</small>
    </div>
    <div class="text-center flex-fill step-header" id="step-header-2">
      <div class="step-circle">3</div><small>Options</small>
    </div>
  </div>

  <!-- Step Content -->
  <div class="step active" id="step-0">
   <div class="New_Section mb-4">
                        <div class="row g-4">
                         <div class="mb-3 text-start">
    <label class="form-label fw-bold pe-4">Create Estimate for</label>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="customerType" id="existingCustomer" value="existing" checked>
      <label class="form-check-label" for="existingCustomer">Existing Customer</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="customerType" id="newCustomer" value="new">
      <label class="form-check-label" for="newCustomer">New Customer</label>
    </div>
  </div>

  <!-- Existing Customer Form -->
  <div id="existingCustomerForm" class="form-section active mt-0 pt-0">
    <div class="mb-3">
      <label class="form-label text-start w-100">Select Customer</label>
      <select class="form-select">
        <option>Select...</option>
        <option>Customer A</option>
        <option>Customer B</option>
      </select>
    </div>
  </div>

  <!-- New Customer Form -->
  <div id="newCustomerForm" class="form-section">
    <div class="row g-3">
   <form>
    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label text-start w-100">First Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="First Name">
      </div>
      <div class="col-md-6">
        <label class="form-label text-start w-100">Last Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="Last Name">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label text-start w-100">Project Type <span class="text-danger">*</span></label>
      <select class="form-select">
        <option selected disabled>Select Project Type</option>
      </select>
    </div>

    <div class="mb-1">
      <label class="form-label text-start w-100">Assign User <span class="text-danger">*</span></label>
      <div class="form-text text-primary text-start w-100"><i class="bi bi-info-circle"></i> By default, the admin has access to this customer.</div>
    </div>
    <div class="mb-3">
      <select class="form-select">
        <option selected disabled>Select Assign User</option>
      </select>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <label class="form-label text-start w-100">Location <span class="text-danger">*</span></label>
        <select class="form-select">
          <option selected disabled>Select Location</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label text-start w-100">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" placeholder="Email">
      </div>
      <div class="col-md-4">
        <label class="form-label text-start w-100">Phone <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="(999)-999 9999">
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <label class="form-label text-start w-100">Lead Source</label>
        <select class="form-select">
          <option selected disabled>Select Lead Source</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label text-start w-100">Status <span class="text-danger">*</span></label>
        <select class="form-select">
          <option>Sold</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label text-start w-100">Confidence</label>
        <div class="confidence-bar mt-2">
          <span>Low</span>
          <span>Medium</span>
          <span>High</span>
        </div>
        <input type="range" class="form-range" min="0" max="100">
      </div>
    </div>

    <div class="mb-3 dotted-box">
      <label class="form-label text-start w-100">Address</label>
      <input type="text" class="form-control mb-2" placeholder="Address">
      <div class="row g-2">
        <div class="col-md-4">
          <input type="text" class="form-control" placeholder="City">
        </div>
        <div class="col-md-4">
          <input type="text" class="form-control" placeholder="State">
        </div>
        <div class="col-md-4">
          <input type="text" class="form-control" placeholder="Zip">
        </div>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label text-start w-100">Notes</label>
      <textarea class="form-control" rows="3" placeholder="Add any additional notes"></textarea>
    </div>
  </form>
    </div>
  </div>
                     
                        </div>      
                      </div>  
    <button class="btn btn-primary" onclick="nextStep()">Next</button>
  </div>

  <div class="step" id="step-1">
    <h5>Step 2: Contact</h5>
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
    <button class="btn btn-secondary" onclick="prevStep()">Back</button>
    <button class="btn btn-primary" onclick="nextStep()">Next</button>
  </div>

  <div class="step" id="step-2">
    <p>Create estimate from</p>
    <div class="d-flex gap-2 justify-content-center">
      <button class="btn btn-dark" onclick="addStep('Scratch')">Scratch</button>
      <button class="btn btn-dark" onclick="addStep('Using Template')">Using Template</button>
    </div>
    <button class="btn btn-secondary mt-3" onclick="prevStep()">Back</button>
  </div>

  <!-- Placeholder for Step 4 -->
  <div class="step" id="step-3"></div> 
                         


      </div>
     </div>
     </div>
   </div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>   
     <script>
  $( function() {
    $( "#speed" ).selectmenu();
 
    $( "#files" ).selectmenu();
 
    $( "#number" )
      .selectmenu()
      .selectmenu( "menuWidget" )
        .addClass( "overflow" );
 
    $( "#salutation" ).selectmenu();
  } );
  </script>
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
          const table = $('#company-settings-table').DataTable({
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
                  });
</script>
<script>
    $(document).ready(function() {
    $('.js-example-basic-single').select2();
});
</script>

 <script>
    let current = 0;
    function showStep(i) {
      document.querySelectorAll('.step').forEach((s, idx) =>
        s.classList.toggle('active', idx === i)
      );
      document.querySelectorAll('.step-header').forEach((h, idx) =>
        h.classList.toggle('active', idx === i)
      );
      current = i;
    }

    function nextStep() {
      showStep(current + 1);
    }

    function prevStep() {
      showStep(current - 1);
    }

    function addStep(type) {
      // Add header
      if (!document.getElementById('step-header-3')) {
        const header = document.createElement('div');
        header.className = 'text-center flex-fill step-header';
        header.id = 'step-header-3';
        header.innerHTML = `<div class="step-circle">4</div><small>${type}</small>`;
        document.getElementById('stepperHeader').appendChild(header);
      }

      // Add content
      const content = document.getElementById('step-3');
      content.innerHTML = `<p> <button class="btn btn-secondary">Add New Area</button></p>
      <div><img src="assets/images/noArea.png" alt=""/></div>
        <button class="btn btn-secondary" onclick="prevStep()">Back</button>
        <button class="btn btn-success">Submit</button>`;
      showStep(3);
    }
    showStep(0);
  </script>

    <script>
    const existingRadio = document.getElementById('existingCustomer');
    const newRadio = document.getElementById('newCustomer');
    const existingForm = document.getElementById('existingCustomerForm');
    const newForm = document.getElementById('newCustomerForm');
    function toggleForms() {
      if (existingRadio.checked) {
        existingForm.classList.add('active');
        newForm.classList.remove('active');
      } else {
        existingForm.classList.remove('active');
        newForm.classList.add('active');
      }
    }

    existingRadio.addEventListener('change', toggleForms);
    newRadio.addEventListener('change', toggleForms);
  </script>

    <script>
    function toggleFinanceDetails() {
      const checkbox = document.getElementById('financeToggle');
      const details = document.getElementById('financeFields');
      details.style.display = checkbox.checked ? 'block' : 'none';
    }
  </script>
@endsection
