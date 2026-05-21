@extends('layout.app')

@section('title', 'category')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <h1>Category</h1>

    <button type="button" class="btn btn-sm btn-primary"
        style="width: 10%;"
        onclick="opencategorymodel()">
        Add Category
    </button>
</div>

<!-- Modal -->
<div class="modal fade" id="categoryModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5">Add Category</h1>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form id="addctgry"
                    method="POST"
                    action="{{ route('category.store') }}">

                    @csrf

                    <div class="mb-3">
                        <label>Name</label>

                        <input type="text"
                            name="name"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Description</label>

                        <textarea name="description"
                            class="form-control"
                            rows="4"></textarea>
                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Close
                </button>

                <button type="submit"
                    form="addctgry"
                    class="btn btn-primary">
                    Save Category
                </button>

            </div>

        </div>
    </div>
</div>

<!-- Table -->
<div class="card mt-4">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($cats as $cat)

                    <tr>
                        <td>{{ $cat->id }}</td>

                        <td>{{ $cat->name }}</td>

                        <td>{{ $cat->description }}</td>

                        <td>{{ $cat->created_at->format('d-m-Y') }}</td>

                        <td><button type="button" class="btn btn-sm btn-primary"  data-bs-toggle="modal" style="width: 80%; height: 50%;" onclick="openeditcatmodel({{ $cat->id }},'{{ $cat->name }}',
                            '{{ $cat->description }}')">
                                Edit
                            </button>

                            <div class="modal fade" id="editcatModal" data-bs-backdrop="static" tabindex="-1">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Edit category</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <form id="editcatfrm" method="POST" action="">
                                                @csrf
                                                @method('PUT')

                                                <input type="hidden" name="id" id="edit_id">

                                                <label>Name</label>
                                                <input type="text" name="name" class="form-control" id="edit_name">

                                                <label>Description</label>
                                                <textarea name="description" id="edit_description" class="form-control"></textarea>

                                            </form>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Close
                                            </button>

                                            <button type="submit" form="editcatfrm" class="btn btn-primary">
                                                Update product
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <form action="/category/{{ $cat->id }}/delete" method="GET" onsubmit="return confirm('Are you sure')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No Categories Found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection


<script>

function opencategorymodel() {

    document.getElementById('addctgry').reset();

    document.getElementById('addctgry').action =
        "{{ route('category.store') }}";

    var modal = new bootstrap.Modal(
        document.getElementById('categoryModal')
    );

    modal.show();
}

function openeditcatmodel(id, name, description) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;

    document.getElementById('editcatfrm').action = "/category/" + id;

    var modal = new bootstrap.Modal(document.getElementById('editcatModal'));
    modal.show();
}


/*function openeditcatmodel(id, name, description) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;

    document.getElementById('editcatfrm').action = "/category/" + id;

    var modal = new bootstrap.Modal(document.getElementById('editcatModal'));
    modal.show();)*/
}
</script>