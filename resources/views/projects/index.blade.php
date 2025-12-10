@extends('layouts.app')
@section('content')


@if(session('success'))
    <div class="alert alert-success" id="alertMessage">
        {{ session('success') }}
    </div>
@endif


<div class="row g-4">
    <div class="col-md-12">
        <h1 class="fs-3 fw-bold mb-4">All Projects</h1>
    </div>
    <div class="col-md-9">
        <div class="d-block mb-4">
            @if($projects->isEmpty())
                <div class="alert alert-info">
                    Belum ada Project ditemukan. Silakan tambahkan Project baru.
                </div>
            @else
                <div class="row">
                    @foreach($projects as $project)
                    <div class="col-md-12 mb-3">
                        <div class="card bg-light shadow-sm">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center h-100">
                                            <div class="d-block">
                                                <div class="mb-2 text-muted">
                                                    @switch($project->status)
                                                        @case(1) <span class="badge bg-secondary pb-1 px-2 me-1 text-uppercase">Planning</span> @break
                                                        @case(2) <span class="badge bg-warning pb-1 px-2 me-1 text-uppercase">On Progress</span> @break
                                                        @case(3) <span class="badge bg-success pb-1 px-2 me-1 text-uppercase">Done</span> @break
                                                    @endswitch
                                                    @if($project->has_overdue_tasks)
                                                    <span class="badge bg-danger pb-2 px-2">
                                                        <small>
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>{{ $project->overdue_task_count }}</strong> Task(s) Overdue!
                                                        </small>
                                                    </span>
                                                @endif
                                                </div>
                                                <h5 class="card-title mb-3">{{ $project->name }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-6 order-2">
                                                <div class="mb-1">
                                                    <em>Start Date</em>: {{ $project->start_date->format('d M Y') }}
                                                </div>
                                                <div class="mb-1">
                                                    <em>End Date</em>: {{ $project->end_date->format('d M Y') }}
                                                </div>
                                            </div>
                                            <div class="col-md-6 order-1">
                                                <div class="mb-1">
                                                    <em>Jumlah Tasks</em>: {{ $counter = $project->getCountTasks(); }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="d-flex justify-content-end align-items-center h-100">
                                            <div class="d-inline-block">
                                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil-fill"></i></a>
                                                <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash-fill"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between gap-2 border-top pt-3">
                                    <div class="d-inline-block">
                                        <button data-bs-toggle="collapse" data-bs-target="#task-collapse-{{ $project->id }}" aria-expanded="false" aria-controls="collapse{{ $project->id }}" class="btn btn-sm btn-primary px-4" type="button">Lihat Tasks</button>
                                    </div>
                                </div>

                                <div class="collapse mt-3 w-100" id="task-collapse-{{ $project->id }}">
                                    @if($project->tasks->isEmpty())
                                        <div class="alert alert-sm alert-info">
                                            Belum ada Task untuk project ini.
                                        </div>
                                    @else
                                        <h5 class="fs-6 fw-bold mb-3 mx-2 mx-md-4">Project Tasks</h5>
                                        <ul class="list-group shadow-sm mx-2 mx-md-4">
                                            @foreach($project->tasks as $task)
                                                <li class="list-group-item">

                                            
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="d-flex align-items-center h-100">
                                                                <div class="d-block">
                                                                    @if($task->is_overdue)
                                                                        <div class="text-danger mb-2">
                                                                            <small>
                                                                            <i class="bi bi-exclamation-triangle-fill"></i> Task ini sudah lewat deadline!
                                                                            </small>
                                                                        </div>
                                                                    @endif
                                                                    <strong class="d-block mb-1">{{ $task->title }}</strong>
                                                                    <p>{{ $task->description }}</p>
                                                                    
                                                                </div> 
                                                            </div>                                          
                                                        </div>
                                                        <div class="col-md-5">
                                                            <div class="d-flex align-items-center h-100">
                                                                <div class="d-block">
                                                                    <div class="my-1">
                                                                        <em>Priority</em>:
                                                                        @switch($task->priority)
                                                                            @case(1) <span class="text-secondary fw-bold">Low</span> @break
                                                                            @case(2) <span class="text-warning fw-bold">Medium</span> @break
                                                                            @case(3) <span class="text-danger fw-bold">High</span> @break
                                                                        @endswitch
                                                                    </div>
                                                                    <div class="mb-1">
                                                                        <em>Status</em>:
                                                                        @switch($task->status)
                                                                            @case(1) <span class="text-primary fw-bold">To Do</span> @break
                                                                            @case(2) <span class="text-warning fw-bold">Doing</span> @break
                                                                            @case(3) <span class="text-secondary fw-bold">Review</span> @break
                                                                            @case(4) <span class="text-success fw-bold">Done</span> @break
                                                                        @endswitch
                                                                    </div>
                                                                    <div class="mb-1">
                                                                        <em>Due Date</em>:
                                                                        <span class="text-muted">{{ $task->deadline->format('d M Y') }}</span>
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <div class="d-flex justify-content-end align-items-center h-100">
                                                                <div class="d-block">
                                                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary">
                                                                        <i class="bi bi-pencil-fill"></i>
                                                                    </a>
                                                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">
                                                                            <i class="bi bi-trash-fill"></i>
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-none">
                                                        <pre class="mb-0">{{ var_dump($task) }}</pre>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

        </div>


    </div>
    <div class="col-md-3">
        <div class="sticky-top z-1">
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h2 class="fs-6 fw-bold mb-0">New Project</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="projectName" class="form-label">Project Name <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" name="name" id="projectName" placeholder="" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="projectStartDate" class="form-label">Start Date <sup class="text-danger">*</sup></label>
                                <input type="date" class="form-control" name="start_date" id="projectStartDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="projectEndDate" class="form-label">End Date <sup class="text-danger">*</sup></label>
                                <input type="date" class="form-control" name="end_date" id="projectEndDate" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="projectStatus" class="form-label">Status <sup class="text-danger">*</sup></label>
                            <select class="form-select" id="projectStatus" name="status" required>
                                <option value="" selected disabled>Select status</option>
                                <option value="1">Planning</option>
                                <option value="2">On Progress</option>
                                <option value="3">Done</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Create Project</button>
                    </form>
                </div><!--end:card-body-->
            </div>
            <div class="card shadow-sm">
                <div class="card-header">
                    <h2 class="fs-6 fw-bold mb-0">New Task</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('tasks.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="taskOwner" class="form-label">Project <sup class="text-danger">*</sup></label>
                            <select name="project_id" id="taskOwner" class="form-select">
                                <option selected disabled>Pilih Project</option>
                                @foreach ($projects->sortBy('name') as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="taskTitle" class="form-label">Task Title <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" name="title" id="taskTitle" placeholder="" required>
                        </div>
                        <div class="mb-3">
                            <label for="taskDesc" class="form-label">Description <sup class="text-danger">*</sup></label>
                            <textarea name="description" id="taskDesc" cols="10" rows="3" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="taskPriority" class="form-label">Priority <sup class="text-danger">*</sup></label>
                            <select class="form-select" id="taskPriority" name="priority" required>
                                <option value="" selected disabled>Pilih priority</option>
                                <option value="1">Low</option>
                                <option value="2">Medium</option>
                                <option value="3">High</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="taskDueDate" class="form-label">Due Date <sup class="text-danger">*</sup></label>
                            <input type="date" class="form-control" name="deadline" id="taskDueDate" required>
                        </div>
                        <div class="mb-3">
                            <label for="taskStatus" class="form-label">Status <sup class="text-danger">*</sup></label>
                            <select class="form-select" id="taskStatus" name="status" required>
                                <option value="" selected disabled>Pilih status</option>
                                <option value="1">Todo</option>
                                <option value="2">Doing</option>
                                <option value="3">Review</option>
                                <option value="4">Done</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Create Task</button>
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


<script>
    setTimeout(() => {
        const alertBox = document.getElementById('alertMessage')
        if (alertBox){
            alertBox.style.display = 'none'
        }
    }, 3000);
</script>


@endsection