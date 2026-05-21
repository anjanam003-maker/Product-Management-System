@extends('layout.app')

@section('title', 'Products')

@section('content')
<div class="page-header">
    <h1>Products</h1>

    <button type="button" class="btn-add-product" data-bs-toggle="modal" onclick="openaddmodel()">
        Add product
    </button>

    <div class="modal fade" id="exampleModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5">Add product</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="addprdfrm" method="POST" action="{{ route('products.store') }}">
                         @csrf

                        <label>Name</label>
                        <input type="text" name="name" class="form-control">

                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>

                        <label>Price</label>
                        <input type="number" step="0.01" name="price" class="form-control">

                        <label>Category</label>
                        <select name="category_id" class="form-control">
                            @foreach($cat as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" form="addprdfrm" class="btn btn-primary">
                        Save product
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pro as $prdct)

                    <tr>
                        <td>{{ $prdct->id }}</td>

                        <td>{{ $prdct->name }}</td>

                        <td>{{ $prdct->price }}</td>

                        <td>{{ $prdct->description }}</td>

                        <td>{{ $prdct->category->name ?? 'No Category' }}</td>

                        <td>{{ $prdct->created_at->format('d-m-Y') }}</td>

                        <td><div class="action-buttons">
                                <button type="button" class="btn-action btn-edit" onclick="openeditprdtmodel({{ $prdct->id }})">
                                    Edit
                                </button>
                                <div class="modal fade" id="editprdtModal" data-bs-backdrop="static" tabindex="-1">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5">Edit product</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <form id="editprdtfrm" method="POST" action="/products/{{ $prdct->id }}/update">
                                                    @csrf
                                                    @method('PUT')

                                                    <input type="hidden" name="id" id="editprdt_id">

                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ old('name',$prdct->name) }}">

                                                    <label>Description</label>
                                                    <textarea name="description" class="form-control" >{{ old('description',$prdct->description) }}</textarea>

                                                    <label>Price</label>
                                                    <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price',$prdct->price) }}">

                                                    <label>Category</label>
                                                    <select name="category_id" class="form-control" value="{{ old('category_id',$prdct->category_id) }}">
                                                    <option value="">------Select------</option>    
                                                    @foreach($cat as $category)
                                                            <option selected value="{{ $category->id }}">
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Close
                                                </button>

                                                <button type="submit" form="editprdtfrm" class="btn btn-primary">
                                                    Update product
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <form action="/products/{{ $prdct->id }}/delete" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No Product Found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection


<script>
    function openaddmodel() {
    document.getElementById('addprdfrm').reset();
    document.getElementById('addprdfrm').action = "{{ route('products.store') }}";

    var modal = new bootstrap.Modal(document.getElementById('exampleModal'));
    modal.show();
    }
    function openeditprdtmodel(id) {
        document.getElementById('editprdtfrm').reset();
        document.getElementById('editprdtfrm').action = "/products/" + id + "/update";

        var modal = new bootstrap.Modal(document.getElementById('editprdtModal'));
        modal.show();
    }
</script>