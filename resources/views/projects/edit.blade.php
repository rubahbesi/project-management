@extends('layouts.app')
@section('content')


<div class="container">
    <div class="row g-4 min-vh-100">
        <div class="col-md-6 offset-md-3 d-flex justify-content-center align-items-center">
            <div class="d-block mb-4 w-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Cancel</a>
                </div>
                <div class="card shadow-lg mb-3">
                    <div class="card-header py-3 py-md-4">
                        <h2 class="fs-6 mb-0">Edit Project: <b>{{ $project->name }}</b></h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('projects.update', $project) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="projectName" class="form-label">Project Name <sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" name="name" id="projectName" placeholder=""  value="{{ old('name', $project->name) }}" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="projectStartDate" class="form-label">Start Date <sup class="text-danger">*</sup></label>
                                    <input type="date" class="form-control" name="start_date" id="projectStartDate" value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="projectEndDate" class="form-label">End Date <sup class="text-danger">*</sup></label>
                                    <input type="date" class="form-control" name="end_date" id="projectEndDate" value="{{ old('end_date', $project->end_date->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="projectStatus" class="form-label">Status <sup class="text-danger">*</sup></label>
                                <select class="form-select" id="projectStatus" name="status" required>
                                    <option value="" disabled>Select status</option>
                                    <option value="1" {{ old('status', $project->status) == 1 ? 'selected' : '' }}>Planning</option>
                                    <option value="2" {{ old('status', $project->status) == 2 ? 'selected' : '' }}>On Progress</option>
                                    <option value="3" {{ old('status', $project->status) == 3 ? 'selected' : '' }}>Done</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save Project</button>
                        </form>
                        @if ($errors->any())
                        <div class="alert alert-danger my-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><small>{{ $error }}</small></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    </div><!--end:card-body-->
                </div>
            </div>
        </div>
    </div>
</div>



@endsection