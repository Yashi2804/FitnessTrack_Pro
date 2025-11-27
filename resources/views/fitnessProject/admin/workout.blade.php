@extends('fitnessProject.layouts.admin.master')

@section('content')

<style>
    /* MAIN WRAPPER */
    .workout-wrapper {
        padding: 25px;
        background: #f2f6fa;
        min-height: 100vh;
    }

    /* CARD STYLE */
    .card-box {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .card-box:hover {
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    /* HEADINGS */
    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    /* FORM INPUTS */
    .form-control {
        border-radius: 12px;
        padding: 10px 14px;
    }

    /* BUTTONS */
    .btn-custom {
        background: #0066ff;
        color: white;
        padding: 10px 18px;
        border-radius: 10px;
        border: none;
        transition: 0.3s;
    }

    .btn-custom:hover {
        background: #0047b3;
        color: #fff;
    }

    .btn-edit {
        background: #28a745;
        color: #fff;
        padding: 6px 12px;
        border-radius: 8px;
        border: none;
    }

    .btn-delete {
        background: #e63946;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        border: none;
    }

    /* TABLE */
    .table-card {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    table th {
        background: #eef3ff;
        color: #2c3e50;
    }
</style>

<div class="workout-wrapper">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


    <div class="card-box mb-4">
        <h3 class="section-title">➕ Add New Workout</h3>

        <form action="{{ route('admin.workouts.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Workout Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label>Duration (min)</label>
                    <input type="number" name="duration" class="form-control">
                </div>

                <div class="col-md-2 mb-3">
                    <label>Calories</label>
                    <input type="number" name="calories" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

            </div>

            <button class="btn-custom">Add Workout</button>
        </form>
    </div>


    <div class="table-card">
        <h3 class="section-title">📋 Workout List</h3>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Sno.</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Duration</th>
                    <th>Calories</th>
                    <th>Description</th>
                    <th width="160">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($workouts as $workout)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $workout->name }}</td>
                    <td>{{ $workout->category }}</td>
                    <td>{{ $workout->duration }} min</td>
                    <td>{{ $workout->calories }}</td>
                    <td>{{ Str::limit($workout->description, 40) }}</td>

                    <td>
                        {{-- EDIT BUTTON --}}
                        <button class="btn-edit" data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $workout->id }}">
                            Edit
                        </button>

                        {{-- DELETE FORM --}}
                        <form action="{{ route('admin.workouts.destroy', $workout->id) }}"
                              method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button class="btn-delete"
                                onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
<!-- EDIT MODAL -->
<div class="modal fade" id="editModal{{ $workout->id }}">
  <div class="modal-dialog">
    <div class="modal-content">
        <form action="{{ route('admin.workouts.update', $workout->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title">Edit Workout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label>Name</label>
                <input type="text" name="name" value="{{ $workout->name }}" class="form-control">

                <label>Category</label>
                <input type="text" name="category" value="{{ $workout->category }}" class="form-control">

                <label>Description</label>
                <textarea name="description" class="form-control">{{ $workout->description }}</textarea>

                <label>Duration</label>
                <input type="number" name="duration" value="{{ $workout->duration }}" class="form-control">

                <label>Calories</label>
                <input type="number" name="calories" value="{{ $workout->calories }}" class="form-control">
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Update</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
  </div>
</div>

                @endforeach
            </tbody>
        </table>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $workouts->links() }}
        </div>

    </div>

</div>

@endsection
