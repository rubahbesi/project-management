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
                        <h2 class="fs-6 mb-0">Edit Task: <b>{{ $task->title }}</b> from Project: <b>{{ $task->project->name }}</b></h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="taskOwner" class="form-label">Project <sup class="text-danger">*</sup></label>
                            <select name="project_id" id="taskOwner" class="form-select">
                                <option disabled>Pilih Project</option>
                                @foreach ($projects->sortBy('name') as $project)
                                    <option value="{{ old('project_id', $project->id) }}" {{ old('project_id', $task->project_id == $project->id ? 'selected' : '') }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="taskTitle" class="form-label">Task Title <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" name="title" id="taskTitle" placeholder="" value="{{ old('title', $task->title) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="taskDesc" class="form-label">Description <sup class="text-danger">*</sup></label>
                            <textarea name="description" id="taskDesc" cols="10" rows="3" class="form-control">{{ old('description', $task->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="taskPriority" class="form-label">Priority <sup class="text-danger">*</sup></label>
                            <select class="form-select" id="taskPriority" name="priority" required>
                                <option value="" disabled>Pilih priority</option>
                                <option value="1" {{ old('priority', $task->priority) == 1 ? 'selected' : '' }}>Low</option>
                                <option value="2" {{ old('priority', $task->priority) == 2 ? 'selected' : '' }}>Medium</option>
                                <option value="3" {{ old('priority', $task->priority) == 3 ? 'selected' : '' }}>High</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="taskDueDate" class="form-label">Due Date <sup class="text-danger">*</sup></label>
                            <input type="date" class="form-control" name="deadline" id="taskDueDate" value="{{ old('deadline', $task->deadline->format('Y-m-d')) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="taskStatus" class="form-label">Status <sup class="text-danger">*</sup></label>
                            <select class="form-select" id="taskStatus" name="status" required>
                                <option value="" disabled>Pilih status</option>
                                <option value="1" {{ old('status', $task->status) == 1 ? 'selected' : '' }}>Todo</option>
                                <option value="2" {{ old('status', $task->status) == 2 ? 'selected' : '' }}>Doing</option>
                                <option value="3" {{ old('status', $task->status) == 3 ? 'selected' : '' }}>Review</option>
                                <option value="4" {{ old('status', $task->status) == 4 ? 'selected' : '' }}>Done</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary  w-100">Save Task</button>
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