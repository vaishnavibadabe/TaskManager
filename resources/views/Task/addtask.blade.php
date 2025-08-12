@extends('layouts.app')

@section('content')
<div class="--container">
    <div class="mb-3">
        <a class="fw-bold" onclick="history.back()" style="cursor: pointer;color:#002147d4;text-decoration:none;">
            &laquo; Back
        </a>
    </div>
    <!-- Card Container -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="fw-semibold text-dark">Create New Task</h3>
                <p class="text-muted mb-2">Monitor the current status and track the progress of every task efficiently</p>
                <hr class="mx-auto" style="width: 50px; border: 2px solid #002147d4;">
            </div>
           <form id="create-task-form" action="{{ route('task.save') }}" enctype="multipart/form-data" method="POST">
                @csrf

                <div class="row g-4">

                    <!-- === Task Details Section === -->
                    <div class="col-md-8">
                        <div class="border rounded p-4 shadow-sm bg-white">

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Title<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" required>
                                @error('title')
                                <div class="text-danger fw-bold"><small>{{ $message }}</small></div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Description<span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description" rows="3" required></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Start Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="starttime" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">End Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="endtime" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Deadline<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="deadline" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Assignee<span class="text-danger">*</span></label>
                                    <select class="form-control" name="assign_to" required>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Category<span class="text-danger">*</span></label>
                                    <select name="category" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        <option value="development">Development</option>
                                        <option value="design">Design</option>
                                        <option value="testing">Testing</option>
                                        <option value="documentation">Documentation</option>
                                        <option value="research">Research</option>
                                        <option value="deployment">Deployment</option>
                                        <option value="bug_fixing">Bug Fixing</option>
                                        <option value="review">Review</option>
                                        <option value="client_communication">Client Communication</option>
                                        <option value="team_meeting">Team Meeting</option>
                                        <option value="training">Training</option>
                                        <option value="support">Support</option>
                                        <option value="planning">Planning</option>
                                        <option value="admin_work">Admin Work</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Recurring<span class="text-danger">*</span></label>
                                    <select class="form-control" name="recurring_task" required>
                                        <option value="no">No</option>
                                        <option value="daily">Daily</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Attachments<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="attachement" multiple>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Priority<span class="text-danger">*</span></label>
                                    <select class="form-control" name="priority" required>
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Status<span class="text-danger">*</span></label>
                                    <select class="form-control" name="status" required>
                                        <option value="completed">Completed</option>
                                        <option value="inprogress">In Progress</option>
                                        <option value="overdue">Overdue</option>
                                        <option value="pending">Pending</option>
                                        <option value="upcoming">Upcoming</option>
                                        <option value="onhold">Onhold</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- === Subtask Section === -->
                    <div class="col-md-4">
                        <div class="border rounded p-4 shadow-sm bg-white h-100">
                            <h5 class="fw-bold mb-4" style="color:#002147d4;">Add Subtasks here...</h5>
                            <div id="notes-section" class="d-flex flex-column gap-3">
                                <div class="input-group note-item">
                                    <input type="text" class="form-control" name="subtask[]" placeholder="Add a subtask...">
                                    <button type="button" class="btn btn-warning ms-2" id="add-note-btn">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn text-light px-4 py-2 create-btn">
                        Save Task
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    // document.getElementById('add-note-btn').addEventListener('click', function () {
    //     const notesSection = document.getElementById('notes-section');
    //     const noteItem = document.createElement('div');
    //     noteItem.classList.add('input-group', 'mb-3', 'note-item');
    //     noteItem.innerHTML = `
    //         <input type="text" class="form-control" name="subtask[]" placeholder="Add a subtask" >
    //         <button type="button" class="btn btn-danger remove-note-btn ms-2" style="border-radius: 5px;">-</button>
    //     `;
    //     notesSection.appendChild(noteItem);

    //     noteItem.querySelector('.remove-note-btn').addEventListener('click', function () {
    //         noteItem.remove();
    //     });
    // });
      document.getElementById('add-note-btn').addEventListener('click', function () {
        const notesSection = document.getElementById('notes-section');
        const noteItem = document.createElement('div');
        noteItem.classList.add('input-group', 'note-item');
        noteItem.innerHTML = `
            <input type="text" class="form-control" name="subtask[]" placeholder="Add a subtask">
            <button type="button" class="btn btn-danger remove-note-btn ms-2" style="border-radius: 5px;">-</button>
        `;
        notesSection.appendChild(noteItem);

        noteItem.querySelector('.remove-note-btn').addEventListener('click', function () {
            noteItem.remove();
        });
    });
</script>

@endsection
