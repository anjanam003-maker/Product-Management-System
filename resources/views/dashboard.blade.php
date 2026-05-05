@extends('layout.app')

@section('title', 'Products')

@section('content')
<div class="page-header">
    <h1>Products</h1>

    <button type="button" class="btn btn-sm btn-primary" style="
    width: 8%;" data-bs-toggle="modal" onclick="openaddmodel()"> 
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
                        <input type="hidden" name="category_id" class="form-control" value="{{ $cat->id }}">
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
@endsection


<script>
    function openaddmodel() {
    document.getElementById('addprdfrm').reset();
    document.getElementById('addprdfrm').action = "{{ route('products.store') }}";

    var modal = new bootstrap.Modal(document.getElementById('exampleModal'));
    modal.show();
}
</script>