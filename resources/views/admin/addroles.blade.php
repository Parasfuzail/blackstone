@extends('admin/layouts.master') @section('content')
<div class="content-wrapper pb-3 w-75 mx-auto" id="dashboard">
<div class="bg-white rounded p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Add Role</h5>
        <div>
            <button class="btn btn-outline-danger btn-sm">Discard</button>
            <button class="btn btn-primary btn-sm">Save</button>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Role <span class="text-danger">*</span></label>
            <input type="text" class="form-control" placeholder="Role">
        </div>
        <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" placeholder="Description">
        </div>
    </div>
</div>

<!-- Permission Section -->
<div class="bg-white rounded p-3 mb-3">
    <div class="section-title">Dashboard & Reporting</div>
    <div class="form-check pb-3">
        <input type="checkbox" class="form-check-input" id="dashboard">
        <label class="form-check-label" for="dashboard">Dashboard</label>
    </div>
    <div class="mt-2 pb-3"><strong>Reports</strong></div>
    <div class="permission-group">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="sales">
            <label class="form-check-label" for="sales">Sales</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="commission">
            <label class="form-check-label" for="commission">Commission</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="payroll">
            <label class="form-check-label" for="payroll">Payroll</label>
        </div>
    </div>
</div>
<div class="bg-white rounded p-3 mb-3">
    <div class="section-title pb-2">Customer Management</div>
    <div class="d-flex align-items-center">
        <div class="mb-2 w-50">Customer</div>
        <div class="permission-group">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="cust-view">
                <label class="form-check-label" for="cust-view">View</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="cust-add">
                <label class="form-check-label" for="cust-add">Add</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="cust-edit">
                <label class="form-check-label" for="cust-edit">Edit</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="cust-delete">
                <label class="form-check-label" for="cust-delete">Delete</label>
            </div>
        </div>
    </div>
    <hr>
    <div class="d-flex align-items-center">
        <div class="mt-2 w-50">Todo</div>
        <div class="permission-group">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="todo-view">
                <label class="form-check-label" for="todo-view">View</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="todo-add">
                <label class="form-check-label" for="todo-add">Add</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="todo-edit">
                <label class="form-check-label" for="todo-edit">Edit</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="todo-delete">
                <label class="form-check-label" for="todo-delete">Delete</label>
            </div>
        </div>
    </div>
</div>
<div class="bg-white rounded p-3 mb-3">
    <div class="section-title pb-2">Estimates and Change Order</div>
    <div class="d-flex align-items-center">
        <div class="mb-1 w-50">Estimate</div>
        <div class="permission-group">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="est-view">
                <label class="form-check-label" for="est-view">View</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="est-add">
                <label class="form-check-label" for="est-add">Add</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="est-edit">
                <label class="form-check-label" for="est-edit">Edit</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="est-del">
                <label class="form-check-label" for="est-del">Delete</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="est-super">
                <label class="form-check-label" for="est-super">Super Admin Access</label>
            </div>
        </div>
    </div>
    <div class="text-info small mt-1">
        Contracted estimate becomes non-editable. With <strong>Super Admin Access</strong>, status can be changed and access granted to update/remove cost and dates.
    </div>
    <div class="text-info small mt-1">
        With <strong>"Super Admin Access",</strong> Status can be changed even if it's contracted. Also have access to add/ update/remove final cost and finish date.
    </div>
    <hr>
    <div class="d-flex align-items-center">
        <div class="mt-3 w-50">Change Order</div>
        <div class="permission-group">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="chg-view">
                <label class="form-check-label" for="chg-view">View</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="chg-add">
                <label class="form-check-label" for="chg-add">Add</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="chg-edit">
                <label class="form-check-label" for="chg-edit">Edit</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="chg-del">
                <label class="form-check-label" for="chg-del">Delete</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="chg-super">
                <label class="form-check-label" for="chg-super">Super Admin Access</label>
            </div>
        </div>
    </div>
</div>
<div class="card p-3 mb-3">
    <div class="section-title text-black mb-3">Company, User and Pricing Management</div>

    <!-- Company Setting -->
    <div class="mb-2 d-flex align-items-center">
        <div class="text-black mb-1 w-50">Company Setting</div>
        <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="company-view">
                <label class="form-check-label text-black" for="company-view">View</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="company-add">
                <label class="form-check-label text-black" for="company-add">Add</label>
            </div>
        </div>
    </div>
    <hr>
    <!-- User List -->
    <div class="mb-2 d-flex align-items-center">
        <div class="text-black mb-1 w-50">User List</div>
        <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="user-view">
                <label class="form-check-label text-black" for="user-view">View</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="user-add">
                <label class="form-check-label text-black" for="user-add">Add</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="user-edit">
                <label class="form-check-label text-black" for="user-edit">Edit</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="user-delete">
                <label class="form-check-label text-black" for="user-delete">Delete</label>
            </div>
        </div>
    </div>
    <hr>
    <!-- Financial Setting -->
    <div>
        <div class="d-flex align-items-center">
            <div class="text-black mb-1 w-50">Financial Setting</div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="cost-price">
                <label class="form-check-label text-black" for="cost-price">Cost Price</label>
            </div>
        </div>
        <div class="text-info small mt-1">
            <i class="bi bi-info-circle"></i> Uncheck Cost price will remove Cost Price, Profit and Margin field from the entire system wherever applicable in the entire platform.
        </div>
    </div>
</div>
<div class="card p-3 mb-3">
    <div class="section-title text-black mb-3">Other</div>

    <!-- Roles -->
    <div class="mb-2 d-flex align-items-center">
        <div class="text-black mb-1 w-50">Roles</div>
        <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="roles-view">
                <label class="form-check-label text-black" for="roles-view">View</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="roles-add">
                <label class="form-check-label text-black" for="roles-add">Add</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="roles-edit">
                <label class="form-check-label text-black" for="roles-edit">Edit</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="roles-delete">
                <label class="form-check-label text-black" for="roles-delete">Delete</label>
            </div>
        </div>
    </div>
    <hr>

    <!-- Estimate Template -->
    <div class="mb-2 d-flex align-items-center">
        <div class="text-black mb-1 w-50">Estimate Template</div>
        <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="estimate-view">
                <label class="form-check-label text-black" for="estimate-view">View</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="estimate-add">
                <label class="form-check-label text-black" for="estimate-add">Add</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="estimate-edit">
                <label class="form-check-label text-black" for="estimate-edit">Edit</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="estimate-delete">
                <label class="form-check-label text-black" for="estimate-delete">Delete</label>
            </div>
        </div>
    </div>
    <hr>
    <!-- Folder Template -->
    <div class="mb-2 d-flex align-items-center">
        <div class="text-black mb-1 w-50">Folder Template</div>
        <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="folder-view">
                <label class="form-check-label text-black" for="folder-view">View</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="folder-add">
                <label class="form-check-label text-black" for="folder-add">Add</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="folder-edit">
                <label class="form-check-label text-black" for="folder-edit">Edit</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="folder-delete">
                <label class="form-check-label text-black" for="folder-delete">Delete</label>
            </div>
        </div>
    </div>
    <hr>
    <!-- Terms And Condition -->
    <div class="mb-3 d-flex align-items-center">
        <div class="text-black mb-1 w-50">Terms And Condition</div>
        <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms-view">
                <label class="form-check-label text-black" for="terms-view">View</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms-edit">
                <label class="form-check-label text-black" for="terms-edit">Edit</label>
            </div>
        </div>
    </div>
    <hr>
    <!-- Global Setting -->
    <div>
        <div class="section-title text-black">Global Setting</div>
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-2">
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="assembly">
                    <label class="form-check-label text-black" for="assembly">Assembly</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="category">
                    <label class="form-check-label text-black" for="category">Category</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="change-order">
                    <label class="form-check-label text-black" for="change-order">Change Order Status</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="customer-status">
                    <label class="form-check-label text-black" for="customer-status">Customer Status</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="department">
                    <label class="form-check-label text-black" for="department">Department</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="duration">
                    <label class="form-check-label text-black" for="duration">Duration</label>
                </div>
            </div>

            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="estimate-status">
                    <label class="form-check-label text-black" for="estimate-status">Estimate Status</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="finance-company">
                    <label class="form-check-label text-black" for="finance-company">Finance Company</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="item-list">
                    <label class="form-check-label text-black" for="item-list">Item List</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="lead-source">
                    <label class="form-check-label text-black" for="lead-source">Lead Source</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="project-type">
                    <label class="form-check-label text-black" for="project-type">Project Type</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="questionnaire">
                    <label class="form-check-label text-black" for="questionnaire">Questionnaire</label>
                </div>
            </div>

            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="sub-category">
                    <label class="form-check-label text-black" for="sub-category">Sub Category</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="todo-status">
                    <label class="form-check-label text-black" for="todo-status">Todo Status</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="todo-type">
                    <label class="form-check-label text-black" for="todo-type">Todo Type</label>
                </div>
            </div>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="unit">
                    <label class="form-check-label text-black" for="unit">Unit</label>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Add Items Modal -->
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Project Type</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="">
                    <div class="form-group mb-3">
                        <label for="companyName">Project Type</label>
                        <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter project type">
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Project Type</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="">
                    <div class="form-group mb-3">
                        <label for="companyName">Project Type</label>
                        <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter project type" value="New">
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
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Project Type</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="assets/images/delete-items.svg" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Are you sure</h5>
                    <p class="mb-0"> You want to delete this project type? This action cannot be undone.</p>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>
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
                  $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                  });
                });
</script>
@endsection