@extends('admin/layouts.master') @section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="alertSuccess">
    <div class="alert-body">
        {{ session('success') }}
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="row">
    <div class="d-flex gap-4 items-start col-12">
        <div class="global-sidebar position-relative">
            <div class="card global-shadow p-0 w-300">
                <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown p-3 border-bottom">
                    <span>
                        <img src="{{asset('resources/images/globe.svg')}}" alt="Global Settings" width="24px" height="24px">
                    </span>
                    <span class="mt-0 ms-2 fw-600">Global Settings</span>
                </p>
                @include('admin.layouts.settings-nav')
            </div>
        </div>
        <div class="w-100">
            <div class="card global-shadow p-4 w-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="mb-0 fw-600">Finance Company</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addIFinanceCompanyModal">Add Finance Company</button>
                        <input type="search" class="form-control" placeholder="Search finance company..." id="customSearchBox" style="width: 200px;">
                    </div>
                </div>
                <table id="finance-company" class="table  nowrap" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Finance Name</th>
                            <th>Status</th>
                            <th>Tenure (Months)</th>
                            <th>Finance Fee</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $finances as $finance )
                        <tr data-tenures='@json($finance->tenures)'>
                            <td class="details-control"></td>
                            <td>{{ $finance->company_name }}</td>
                            <td>
                                @if( $finance->status === 'active' )
                                    <span class="badge bg-success">{{ ucfirst( $finance->status ) }}</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst( $finance->status ) }}</span>
                                @endif
                            </td>
                            <td></td>
                            <td></td>
                            <td class="action-buttons">
                                <div class="d-flex align-items-center gap-2 ">
                                    <button class="btn btn-success btn_32 m-0" data-bs-toggle="modal" data-bs-target="#editIFinanceCompanyModal{{ $finance->id }}">
                                        <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                    </button>
                                   <button class="btn btn-dark btn_32 m-0 add-tenure-btn" data-bs-toggle="modal" data-bs-target="#addIEnterTenureModal" data-finance-id="{{ $finance->id }}">
                                        <img src="{{ asset('resources/images/plus-white.svg') }}" alt="">
                                    </button>
                                    <button class="btn btn-danger btn_32 m-0" data-bs-toggle="modal" data-bs-target="#deleteFinanceCompanyModal{{ $finance->id }}">
                                        <img src="{{ asset( 'resources/images/trash-white.svg' ) }}" alt="">
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Finace Company Modal -->
<div class="modal fade" id="addIFinanceCompanyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Finance Company</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route( 'add.finance.company' ) }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Finance Company</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="company_name" placeholder="Enter Finance company" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Select status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Finace Company Modal -->
@foreach ( $finances as $finance )
<div class="modal fade" id="editIFinanceCompanyModal{{ $finance->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Estimate Status</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('edit.finance.company', $finance->id ) }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Finance Company</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="company_name" value="{{ $finance->company_name }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Status</label>
                        <select class="form-select" name="status">
                            <option value="">Select status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Finace Company Modal -->
@foreach ( $finances as $finance )
<div class="modal fade" id="deleteFinanceCompanyModal{{ $finance->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Estimate Status</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <form action="{{ route( 'delete.finance.company', $finance->id ) }}" method="post">
                    @csrf
                    <div class="d-flex justify-content-center align-items-center">
                        <img src="{{ asset( 'resources/images/delete-items.svg' ) }}" alt="delete-location" class="img-fluid mb-3">
                    </div>
                    <div class="">
                        <h5 class="mb-1 fw-600">Are you sure</h5>
                        <p class="mb-0"> You want to delete this finace company? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Add Tenure Modal -->
<div class="modal fade" id="addIEnterTenureModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Tenure</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route( 'add.finance.tenure' ) }}" method="post">
                    @csrf
                    <input type="hidden" name="finance_id" id="financeIdInput">
                    <div class="form-group mb-3">
                        <label for="companyName">Tenure</label>
                        <input type="number" class="form-control mt-1" id="companyName" name="tenure_period" placeholder="Enter tenure period">
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Finance Fee</label>
                        <input type="number" class="form-control mt-1" id="companyName" name="tenure_fee" placeholder="Enter finance fee">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Edit Tenure Modal -->
@foreach ( $finances as $finance )
@foreach ( $finance->tenures as $tenure )
<div class="modal fade" id="EditTenureModal{{ $tenure->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Edit Tenure</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route( 'edit.finance.tenure', $tenure->id ) }}" method="post">
                    <input type="hidden" name="finance_id" value="{{ $finance->id }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Tenure</label>
                        <input type="number" class="form-control mt-1" name="tenure_period" value="{{ $tenure->tenure_period }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Finance Fee</label>
                        <input type="number" class="form-control mt-1" id="companyName" name="tenure_fee" value="{{ $tenure->tenure_fee }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endforeach

<!-- Delete Tenure Modal -->
@foreach ($finances as $finance)
@foreach($finance->tenures as $tenure)
<div class="modal fade" id="deleteTenureModal{{ $tenure->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Tenure</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <form action="{{ route( 'delete.finance.tenure', $tenure->id ) }}" method="post">
                    <input type="hidden" name="finance_id" value="{{ $finance->id }}">
                    @csrf
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{ asset( 'resources/images/delete-items.svg' ) }}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Are you sure</h5>
                    <p class="mb-0"> You want to delete this tenure? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endforeach

<script>

   function formatTenureRows( tenures ) {
        let rows = '';
    
        if (tenures.length === 0) {
            rows = `
                <tr>
                    <td colspan="12" class="text-center text-muted">No tenure found</td>
                </tr>
            `;
        } else {
            tenures.forEach(tenure => {
                rows += `
                    <tr>
                        <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                        <td>${tenure.tenure_period} Months</td>
                        <td>${parseFloat(tenure.tenure_fee) % 1 === 0 ? parseInt(tenure.tenure_fee) : parseFloat(tenure.tenure_fee)}%</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-success btn_32" data-bs-toggle="modal" data-bs-target="#EditTenureModal${tenure.id}">
                                    <img src="{{ asset( 'resources/images/pencil-white.svg' ) }}" alt="">
                                </button>
                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteTenureModal${ tenure.id }">
                                    <img src="{{ asset( 'resources/images/trash-white.svg' ) }}" alt="">
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
        }
    
        return `<table class="table mb-0 mt-2">${rows}</table>`;
    }
        
    $(document).ready(function () {
        const table = $('#finance-company').DataTable({
            dom: 't<"bottom"ip><"clear">',
            ordering: false,
            autoWidth: false,
            language: {
                search: "",
                searchPlaceholder: "Search items..."
            },
            columnDefs: [
                { targets: '_all', className: 'text-nowrap' }
            ]
        });
        
        // Custom search box
        $('#customSearchBox').on('keyup', function () {
            table.search(this.value).draw();
        });
        
        // Toggle child rows on click
        $('#finance-company tbody').on('click', 'td.details-control', function () {
            const tr = $(this).closest('tr');
            const row = table.row(tr);
            const tenures = JSON.parse(tr.attr('data-tenures') || '[]');
            
            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                row.child(formatTenureRows(tenures)).show();
                tr.addClass('shown');
            }
        });
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Select all add-tenure-btn buttons
    const buttons = document.querySelectorAll('.add-tenure-btn');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const financeId = this.getAttribute('data-finance-id');
            // Set finance_id input value in modal form
            document.getElementById('financeIdInput').value = financeId;
        });
    });
});
</script>
@endsection