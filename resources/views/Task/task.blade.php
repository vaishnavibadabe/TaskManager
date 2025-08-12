@extends('layouts.app')

@section('content')
 
<div class="container">
    <h3 class="d-flex align-items-center titletab">
        <img src="{{ asset('images/prioritize.png') }}" alt="User Icon" width="40" height="40" class="me-2">
        Tasks Overview
    </h3>
    <p class="text-muted mb-3">🔍Get insights into the status and progress of all tasks</p>

    <div class="filters-bar border border-info p-3 rounded">
        <div class="d-flex justify-content-between align-items-center">
            <p class="fw-semibold text-muted mb-2">
              📌Use the filters below to narrow down your task search
            </p>
            <i class="fa-solid fa-rotate reset-icon" id="taskresetFilters" title="Reset Filters"></i>
        </div>
        <form method="GET" action="#" class="row g-3 align-items-end" id="taskfilter-form">
            
            <div class="col-md-2">
                <small><label for="employee_name" class="form-label filter-input">Employee</label></small>
                <input type="text" name="employee_name" class="form-control" id="employee_name" name="employee_name" placeholder="Enter name" value="{{ request('employee_name') }}">
            </div>

            <div class="col-md-2">
            <small><label for="priority" class="form-label filter-input">Priority</label></small>
                <select name="priority" id="priority" class="form-select">
                    <option value="">All</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>

            <div class="col-md-2">
            <small><label for="status" class="form-label filter-input" >Status</label></small>
                <select name="status" id="status" class="form-select">
                    <option value="All">All</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>

            <div class="col-md-2">
            <small> <label for="category" class="form-label filter-input">Category</label></small>
                <select name="category" id="category" class="form-select">
                    <option value="">All</option>
                    <option value="development" {{ request('category') == 'development' ? 'selected' : '' }}>Development</option>
                    <option value="design" {{ request('category') == 'design' ? 'selected' : '' }}>Design</option>
                    <option value="testing" {{ request('category') == 'testing' ? 'selected' : '' }}>Testing</option>
                </select>
            </div>

            <div class="col-md-2">
            <small><label for="start_date" class="form-label filter-input">Start Date</label></small>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="col-md-2">
            <small><label for="end_date" class="form-label filter-input">End Date</label></small>
                <input type="date" name="end_date" id="end_date" class="form-control " value="{{ request('end_date') }}">
            </div>

        </form>
    </div>
</div>

    <div class="container">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link  {{ request()->is('task/all') ? 'active' : '' }}" aria-current="page" href="{{ route('task', ['status' => 'all']) }}">All</a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link  {{ request()->is('task/assigned') ? 'active' : '' }}" href="{{ route('task', ['status' => 'assigned']) }}">Assigned</a>
            </li> --}}
            <li class="nav-item">
            <a class="nav-link  {{ request()->is('task/pending') ? 'active' : '' }}" href="{{ route('task', ['status' => 'pending']) }}">Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link  {{ request()->is('task/completed') ? 'active' : '' }}" href="{{ route('task', ['status' => 'completed']) }}">Completed</a>
            </li>
            <li class="nav-item">
                <a class="nav-link  {{ request()->is('task/overdue') ? 'active' : '' }}" href="{{ route('task', ['status' => 'overdue']) }}">Overdue</a>
            </li>
            <li class="nav-item">
                <a class="nav-link  {{ request()->is('task/inprogress') ? 'active' : '' }}" href="{{ route('task', ['status' => 'inprogress']) }}">Inprogress</a>
            </li>
            <div class="ms-auto">
                 {{-- AI Smart Task Creator Icon --}}
                <a href="#" id="openSmartTaskModal" data-bs-toggle="modal" data-bs-target="#smartTaskModal"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Smart Task Creator">
                        <img src="{{ asset('images/ai.png') }}" 
                            class="ai-float ai-pulse" 
                            style="width: 40px; height: 40px; border-radius: 50%; cursor: pointer;" 
                            alt="AI Icon">
                    </a>
                <a href="{{ route('addtask') }}">
                    <button id="create-task-btn" class="btn  create-btn text-end">
                        <i id="create-task-icon" class="fas fa-plus"></i> Create New Task
                    </button>
                </a>
            </div>  
        </ul>
    
<div class="container">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    
    <table class="table table-bordered" id="tasks-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Description</th>
                <th>Category</th>
                <th>Priority</th>
                <th>DeadLine</th>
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

<div class="modal fade" id="viewTaskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalLabel">Task Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          
            <div class="modal-body">
                <p>Loading...</p>
            </div>
            <div class="card ml-5" style="margin-left: 20px;margin-right:20px;">
                <div class="card-body">
                    <form id="updateTaskStatusForm" method="POST" action="{{route('updatestatus')}}" enctype="multipart/form-data">
                        @csrf
                        {{-- @method('PUT') --}}
                        <div class="mb-3">
                            <label for="taskStatus" class="form-label">Update Task Status</label>
                            <select class="form-select" id="taskStatus" name="status">
                                <option value="completed">Completed</option>
                                <option value="inprogress">In Progress</option>
                                <option value="overdue">Overdue</option>
                                <option value="pending">Pending</option>
                                <option value="upcoming">Upcoming</option>
                            </select>
                        </div>
                        <input type="hidden" class="form-control" id="taskids" name="taskids">

                        <div class="mb-3">
                            <label for="taskAttachment" class="form-label">Attach File (Optional)</label>
                            <input type="file" class="form-control" id="taskAttachment" name="attachment">
                        </div>
                    
                    
                        <button type="submit" class="btn text-white fw-bold create-btn">Update Status</button>
                    </form>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

  <!-- Add Note Modal -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNoteLabel">Add/View Notes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Accordion for Previous Notes -->
                <div class="accordion mb-2 max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-4" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                View Your Previous Notes...
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse mb-5" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <ul id="notesList" class="list-group">
                                    <!-- Notes will be inserted here dynamically -->
                                </ul>
                            </div>
                        </div>
                    </div>
                     <!-- New Note Form -->
                <form id="addNoteForm" method="POST" action="{{route('savenote')}}" enctype="application/x-www-form-urlencoded">
                    @csrf
                    <input type="hidden" id="task_id" name="task_id">
                    <div class="mb-3">
                        <label for="note_text mt-2" class="form-label">Your Note:</label>
                        <textarea class="form-control" id="note_text" name="note" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn text-white create-btn">Save Note</button>
                </form>
                </div>

               
            </div>
        </div>
    </div>
</div>

<!-- Add Comment Modal -->
<div class="modal fade" id="addCommentModal" tabindex="-1" aria-labelledby="addCommentModal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add/View Comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-4">                

                    <!-- Scrollable Comment Section -->
                    <div class="comment-container" style="max-height: 400px; overflow-y: auto; padding-right: 10px;" id="CommentList">
                    </div>
                    <div class="mt-4">
                        <form id="addCommentForm" method="POST" action="{{route('savecomment')}}" enctype="application/x-www-form-urlencoded">
                        @csrf
                        <input type="hidden" id="taskid" name="taskid">
                        <textarea class="form-control" rows="3" name="comments" id="comments" placeholder="Write a comment..."></textarea>
                        <button type="submit" class="btn  mt-2 text-white create-btn">Post Comment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 

{{-- Smart Task Creator Modal --}}
<div class="modal fade" id="smartTaskModal" tabindex="-1" aria-labelledby="smartTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-info">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-robot me-2"></i>Smart Task Creator</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>💡 Describe your task in plain language and let AI suggest a task title, description, priority, and deadline.</p>
                <form id="aiTaskForm">
                    <textarea name="task_prompt" class="form-control mb-3" rows="3" placeholder="e.g., 'Prepare project report by next Monday for client review'"></textarea>
                    <button type="submit" class="btn  text-white fw-bold create-btn">
                        <i class="fas fa-magic me-1" ></i> Generate Task
                    </button>
                </form>
                <hr>
                <div id="aiTaskResult" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
@endsection
