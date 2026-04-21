@extends('founder.layouts.app')

@section('title', 'Create New Project')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Create New Project</h6>
        </div>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('founder.project.store') }}">
            @csrf 
            <div class="form-group">
                <label for="title">Project Title</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="e.g Kasir Digital">
            </div>

            <div class="form-group">
                <label for="description">Project Description</label>
                <textarea class="form-control" id="description" name="description" placeholder="Brief description of the project" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select class="form-control" name="manager_id" required>
                    <option value="" disabled selected class="text-gray-400">Pilih Manager</option>
                    @foreach ($managers as $manager)
                        <option value="{{ $manager->id }}">{{ $manager->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Add Project</button>
        </form>
    </div>
</div>
@endsection
