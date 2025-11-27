@extends('fitnessProject.layouts.admin.master')

@section('title', 'Progress Logs')

@section('page-title', 'Track Fitness Progress')

@section('content')


<div class="row">
    <!-- LEFT: Add Form -->
    <div class="col-md-5">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Add Progress Log</h4>

            <form action="{{ route('admin.progress.store') }}" method="POST">
                @csrf

                <label>User</label>
                <select name="user_id" class="form-control mb-2" required>
                    <option value="">-- Select User --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>

                <label>Weight (kg)</label>
                <input type="number" name="weight" step="0.1" class="form-control mb-2">

                <label>Calories Intake</label>
                <input type="number" name="calories_intake" class="form-control mb-2">

                <label>Calories Burned</label>
                <input type="number" name="calories_burned" class="form-control mb-2">

                <label>Notes</label>
                <textarea name="notes" class="form-control mb-3"></textarea>

                <button class="btn btn-warning w-100">Save Progress</button>
            </form>
        </div>
    </div>

    <!-- RIGHT: Table -->
    <div class="col-md-7">
        <h4 class="mb-3">All Progress Logs</h4>

        <table class="table table-bordered table-striped bg-white">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Weight</th>
                    <th>Intake</th>
                    <th>Burned</th>
                    <th>Notes</th>
                    <th>Date</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td>{{ $log->user->name }}</td>
                        <td>{{ $log->weight }}</td>
                        <td>{{ $log->calories_intake }}</td>
                        <td>{{ $log->calories_burned }}</td>
                        <td>{{ $log->notes }}</td>
                        <td>{{ $log->created_at->format('d M Y') }}</td>

                        <td>
                            <button class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $log->id }}">
                                Edit
                            </button>

                            <form action="{{ route('admin.progress.destroy', $log->id) }}"
                                  method="POST"
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>

@endsection


@section('modals')
    @foreach ($logs as $log)
        <div class="modal fade" id="editModal{{ $log->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">

                    <form action="{{ route('admin.progress.update', $log->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Edit Progress Log</h5>
                            <button type="button"
                                    class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <label>Weight (kg)</label>
                            <input type="number" step="0.1" name="weight"
                                   value="{{ $log->weight }}" class="form-control">

                            <label class="mt-2">Calories Intake</label>
                            <input type="number" name="calories_intake"
                                   value="{{ $log->calories_intake }}" class="form-control">

                            <label class="mt-2">Calories Burned</label>
                            <input type="number" name="calories_burned"
                                   value="{{ $log->calories_burned }}" class="form-control">

                            <label class="mt-2">Notes</label>
                            <textarea name="notes" class="form-control">{{ $log->notes }}</textarea>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success">Update</button>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
