@extends('layouts.app')
@section('content')


@if(session('success'))
    <div class="alert alert-success" id="alertMessage">
        {{ session('success') }}
    </div>
@endif


<div class="row g-4">
    <div class="col-md-12">
        <h1 class="fs-3 fw-bold mb-4">All Reports</h1>
        {{-- <pre class="mb-0">{{ var_dump($projects) }}</pre> --}}
    </div>
</div>


<div class="row">



    <div class="col-md-3 h-100">
        <div class="card shadow-sm">
            <div class="card-header">
                <h2 class="fs-6 fw-bold mb-0 py-2">Task Status by Project</h2>
            </div>
            <div class="card-body">
                @if($projects->isEmpty())
                    <p>Tidak ada project.</p>
                @else
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Todo</th>
                                <th>Doing</th>
                                <th>Review</th>
                                <th>Done</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                @php
                                    // Get the summary array: [1 => 3, 2 => 1, 3 => 0, 4 => 2]
                                    $summary = $project->task_status_summary;
                                @endphp
                                <tr>
                                    <td>{{ $project->name }}</td>
                                    <td>{{ $summary[1] }}</td>
                                    <td>{{ $summary[2] }}</td>
                                    <td>{{ $summary[3] }}</td>
                                    <td>{{ $summary[4] }}</td>
                                    <td>{{ array_sum($summary) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>



    <div class="col-md-3 h-100">
        <div class="card shadow-sm">
            <div class="card-header">
                <h2 class="fs-6 fw-bold mb-0 py-2">Task Completion Rate</h2>
            </div>
            <div class="card-body">
                <span class="fw-bold fs-5">{{ $projectCompletionRate }}%</span>
            </div>
        </div>
    </div>


    <div class="col-md-3 h-100">
        <div class="card shadow-sm">
            <div class="card-header">
                <h2 class="fs-6 fw-bold mb-0 py-2">Task Completion 2025</h2>
            </div>
            <div class="card-body">
                @php
                $monthNames = [ 1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'];
                @endphp
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Task Completed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthNames as $num => $name)
                        <tr>
                            <td>{{ $name }}</td>
                            <td>{{ $taskEachMonth[$num] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="col-md-3 h-100">
        <div class="card shadow-sm">
            <div class="card-header">
                <h2 class="fs-6 fw-bold mb-0 py-2">Projects with Overdue Task</h2>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($projects as $project)
                        @if($project->overdue_task_count != 0) 
                        <li class="list-group-item">
                            {{ $project->name }} 
                            <span class="badge bg-danger">{{ $project->overdue_task_count }} task overdue</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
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