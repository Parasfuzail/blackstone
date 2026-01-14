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
                        <h5 class="mb-0 fw-600">Category</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Category</button>
                        <input type="search" class="form-control" placeholder="Search category..." id="customSearchBox" style="width: 200px;">
                    </div>
                </div>
                <table class="isplay w-100" id="company-settings-table">
                    <thead>
                        <tr>
                            <th scope="col" class="w-75">Category</th>
                            <th scope="col" class="w-25">Icon</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach( $categories as $category )
                        <tr>
                            <td>{{ $category->category_name }}</td>
                            <td>
                                <img src="{{ asset('resources/images/category/' . $category->icon) }}" alt="icon" width="32" height="32" data-bs-toggle="modal" data-bs-target="#iconModal{{ $category->id }}" style="cursor: pointer;">
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                   <button class="btn btn-success btn_32" data-bs-toggle="modal" data-bs-target="#editItemsModal{{ $category->id }}">
                                        <img src="{{ asset('resources/images/pencil-white.svg') }}" alt="icon">
                                    </button>
                                    <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal{{ $category->id }}">
                                        <img src="{{asset('resources/images/trash-white.svg')}}" alt="icon">
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <div class="modal fade" id="iconModal{{ $category->id }}" tabindex="-1" aria-labelledby="iconModalLabel{{ $category->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="iconModalLabel{{ $category->id }}">Category Icon</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('resources/images/category/' . $category->icon) }}" alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Items Modal -->
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('add.category') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Category</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="category_name" placeholder="Enter category name" required>
                    </div>
                    <div class="icon-group d-flex flex-wrap gap-2">
                        @php 
                            $icons = [ 
                                ['value' => 'faucet.png', 'label' => 'Plumber'], 
                                ['value' => 'home.png', 'label' => 'Construction'], 
                                ['value' => 'bathroom.png', 'label' => 'Bathroom'], 
                                ['value' => 'blocks.png', 'label' => 'Maison'], 
                                ['value' => 'beautiful.png', 'label' => 'Construction'], 
                                ['value' => 'paint-roller.png', 'label' => 'Painting'], 
                                ['value' => 'cable.png', 'label' => 'Electrical'], 
                                ['value' => 'carpenter.png', 'label' => 'Carpenter'], 
                                ['value' => 'concrete.png', 'label' => 'Concrete'],
                                ['value' => 'green-building.png', 'label' => 'Construction'], 
                                ['value' => 'farm.png', 'label' => 'Farm'], 
                            ]; 
                        @endphp 
                        @foreach ( $icons as $index => $icon )
                        <div class="category_icons text-center">
                            <input type="radio" name="icon" id="icon{{ $index }}" value="{{ $icon['value'] }}" class="icon-radio" required>
                            <label for="icon{{ $index }}" class="icon-label">
                                <img src="{{ asset('resources/images/category/' . $icon['value']) }}" alt="icon" class="img-fluid">
                            </label>
                            <div class="small mt-1">{{ $icon['label'] }}</div>
                        </div>
                        @endforeach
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

<!-- Edit Items Modal -->
@foreach($categories as $category)
    <div class="modal fade" id="editItemsModal{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryLabel{{ $category->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="editCategoryLabel{{ $category->id }}">Edit Category</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('edit.category', $category->id) }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="categoryName{{ $category->id }}">Category</label>
                            <input type="text" class="form-control mt-1" id="categoryName{{ $category->id }}" name="category_name" placeholder="Enter category" value="{{ $category->category_name }}">
                        </div>
                       <div class="icon-group d-flex flex-wrap gap-2">
                        @php 
                            $icons = [ 
                                ['value' => 'faucet.png', 'label' => 'Plumber'], 
                                ['value' => 'home.png', 'label' => 'Construction'], 
                                ['value' => 'bathroom.png', 'label' => 'Bathroom'], 
                                ['value' => 'blocks.png', 'label' => 'Maison'], 
                                ['value' => 'beautiful.png', 'label' => 'Construction'], 
                                ['value' => 'paint-roller.png', 'label' => 'Painting'], 
                                ['value' => 'cable.png', 'label' => 'Electrical'], 
                                ['value' => 'carpenter.png', 'label' => 'Carpenter'], 
                                ['value' => 'concrete.png', 'label' => 'Concrete'],
                                ['value' => 'green-building.png', 'label' => 'Construction'], 
                                ['value' => 'farm.png', 'label' => 'Farm'], 
                            ]; 
                        @endphp 
                        
                        @foreach ( $icons as $index => $icon )
                        <div class="category_icons text-center">
                            <input type="radio" name="icon" id="icon{{ $category->id }}_{{ $index }}" value="{{ $icon['value'] }}" class="icon-radio" required 
                            @if ($category->icon === $icon['value']) checked @endif>
                            <label for="icon{{ $category->id }}_{{ $index }}" class="icon-label">
                                <img src="{{ asset('resources/images/category/' . $icon['value']) }}" alt="icon" class="img-fluid">
                            </label>
                            <div class="small mt-1">{{ $icon['label'] }}</div>
                        </div>
                        @endforeach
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

<!-- Delete Items Modal -->
@foreach( $categories as $category )
<div class="modal fade" id="deleteItemsModal{{ $category->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Category</h1>
                <button type="button" name="category_name" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('delete.category', $category->id) }}" method="POST">
                @csrf

                <div class="modal-body text-center">
                    <div class="d-flex justify-content-center align-items-center">
                        <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                    </div>
                    <div class="">
                        <h5 class="mb-1 fw-600">Are you sure?</h5>
                        <p class="mb-0"> You want to delete this category. This action cannot be undone.
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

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
            ],
            order: []
        });

        $('#customSearchBox').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
@endsection