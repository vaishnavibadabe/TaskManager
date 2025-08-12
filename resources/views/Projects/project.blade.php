@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="d-flex align-items-center text-danger">
        <img src="{{ asset('images/project-management.png') }}" alt="User Icon" width="40" height="40" class="me-2">
        Projects Overview
    </h3>    <p class="text-muted mb-2">🔍Get insights into the status and progress of all tasks</p>
    <div class="filters-bar border border-info p-3 rounded">
            <div class="d-flex justify-content-between align-items-center">
                <p class="fw-semibold text-muted mb-2">
                  📌Use the filters to find project details easily
                </p>
                <i class="fa-solid fa-rotate reset-icon" id="prjresetFilters" title="Reset Filters"></i>
            </div>
            <form method="" action="#" class="row g-3" id="Projectfilter-form">
            <div class="col-md-2">
                <small><label for="projectname" class="form-label text-muted">Name</label></small>
                <input type="text" name="projectname" id="projectname" class="form-control" placeholder="" value="{{ request('name') }}">
            </div>

            <div class="col-md-2">
                <small><label for="username" class="form-label text-muted">Manager</label></small>
                <input type="text" name="Manager" id="Manager" class="form-control" placeholder="" value="{{ request('designation') }}">
            </div>

            <div class="col-md-2">
                <small><label for="priority" class="form-label filter-input">Priority</label></small>
                    <select name="priority" class="form-select" id="priority">
                        <option value="">All</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
    
                <div class="col-md-2">
                <small><label for="status" class="form-label filter-input" >Status</label></small>
                    <select name="status" class="form-select" id="status">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <small><label for="start_date" class="form-label filter-input">Start Date</label></small>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
        
                    <div class="col-md-2">
                    <small><label for="end_date" class="form-label filter-input">End Date</label></small>
                        <input type="date" name="end_date" class="form-control " value="{{ request('end_date') }}">
                    </div>
        </form>
    </div>
</div>

<div class="container">
    <ul class="nav nav-tabs mb-2">
        <li class="nav-item">
            <a class="nav-link  {{ request()->is('projects') ? 'active' : '' }}" aria-current="page" href="{{ route('project') }}">All</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is('projects/completed') ? 'active' : '' }}"  href="{{ route('project', ['status' => 'completed']) }}">Completed</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is('projects/ongoing') ? 'active' : '' }}" href="{{ route('project', ['status' => 'ongoing']) }}">Ongoing</a>
        </li>
        <li class="nav-item">
          <a class="nav-link  {{ request()->is('projects/pending') ? 'active' : '' }}" href="{{ route('project', ['status' => 'pending']) }}">Pending</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is('projects/on_hold') ? 'active' : '' }}" href="{{ route('project', ['status' => 'on_hold']) }}">On Hold</a>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link  {{ request()->is('project/overdue') ? 'active' : '' }}" href="{{ route('project', ['status' => 'overdue']) }}">Overdue</a>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link  {{ request()->is('projects/upcoming') ? 'active' : '' }}" href="{{ route('task', ['status' => 'upcoming']) }}">Upcoming</a>
        </li>
        <div class="ms-auto">
            <a href="{{route('addprojects')}}">
                <button id="create-task-btn" class="btn  create-btn text-end">
                    <i id="create-task-icon" class="fas fa-plus"></i> Create New Projects
                </button>
            </a>
        </div>  
    </ul>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <table class="table table-bordered" id="project-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Project Manager</th>
                <th>Assigned Team</th>
                <th>Start date</th>
                <th>End date</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
    </table>
    <p id="no-records" class="text-center py-4 text-muted d-none">
        <i class="fas fa-exclamation-circle fs-4 text-danger mb-2 d-block"></i>
        No reports found matching your criteria.
    </p>
</div>

<div class="modal fade" id="viewProjectModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ProjectModalLabel">Project Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          
            <div class="modal-body">
                <p>Loading...</p>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
 
@endsection
