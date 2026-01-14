@extends('admin/layouts.master') @section('content')
<div class="row">
    <div class="w-100">
        <div class="card global-shadow p-4 w-100">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0 fw-600">Roles</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-primary px-3 py-2 fw-bold border-0" href="{{route('add.roles')}}">Add Roles</a>
                </div>
            </div>
            <table class="isplay w-100" id="company-settings-table">
                <thead>
                    <tr>
                        <th scope="col">Role</th>
                        <th scope="col">Description </th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Reconstruction</td>
                        <td>This is description of asset. and also need to check if everything is working fine. </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a class="btn btn-success btn_32" href="{{route('edit.roles')}}">
                                    <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                </a>
                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                                    <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Reconstruction</td>
                        <td>Testing </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a class="btn btn-success btn_32" href="{{route('edit.roles')}}">
                                    <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                </a>
                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                                    <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Reconstruction</td>
                        <td>Testing </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a class="btn btn-success btn_32" href="{{route('edit.roles')}}">
                                    <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                </a>
                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                                    <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Items Modal -->
<div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Confirm Deletion</h5>
                    <p class="mb-0 pb-3"> Are you sure you want to delete this employee?</p>
                    <select id="select2-categories-2" class="form-select" multiple>
                        <option value="mumbai">Mumbai</option>
                        <option value="pune">Pune</option>
                        <option value="delhi">Delhi</option>
                        <option value="bangalore">Bangalore</option>
                        <option value="hyderabad">Hyderabad</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">Confirm</button>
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
<script>
    $(document).ready(function () {
      $('#select2-categories-1').select2({
        placeholder: "Select categories"
      });

      $('#select2-categories-2').select2({
        placeholder: "Select cities"
      });
    });
</script>
@endsection