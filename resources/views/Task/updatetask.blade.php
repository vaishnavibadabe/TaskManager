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
                <h3 class="fw-semibold text-dark">Update Task Details</h3>
                <p class="text-muted mb-2">Monitor the current status and track the progress of every task efficiently</p>
                <hr class="mx-auto" style="width: 50px; border: 2px solid #002147d4;">
            </div>

            <form id="update-task-form" action="{{ route('task.update', $task->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <!-- === Left Side: Task Details === -->
                    <div class="col-md-8">
                        <div class="border rounded p-4 bg-white shadow-sm">

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Title<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $task->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Description<span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description" rows="3" required>{{ old('description', $task->description) }}</textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Start Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="starttime" value="{{ old('starttime', $task->starttime) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">End Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="endtime" value="{{ old('endtime', $task->endtime) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Deadline<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="deadline" value="{{ old('deadline', $task->deadline) }}" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Assignee<span class="text-danger">*</span></label>
                                    <select class="form-control" name="assign_to" required>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}" {{ $task->assign_to == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Category<span class="text-danger">*</span></label>
                                    <select class="form-control" name="category" required>
                                        <option value="">-- Select Category --</option>
                                        <option value="development" {{ old('category', $task->category) == 'development' ? 'selected' : '' }}>Development</option>
                                        <option value="design" {{ old('category', $task->category) == 'design' ? 'selected' : '' }}>Design</option>
                                        <option value="testing" {{ old('category', $task->category) == 'testing' ? 'selected' : '' }}>Testing</option>
                                        <option value="documentation" {{ old('category', $task->category) == 'documentation' ? 'selected' : '' }}>Documentation</option>
                                        <option value="research" {{ old('category', $task->category) == 'research' ? 'selected' : '' }}>Research</option>
                                        <option value="deployment" {{ old('category', $task->category) == 'deployment' ? 'selected' : '' }}>Deployment</option>
                                        <option value="bug_fixing" {{ old('category', $task->category) == 'bug_fixing' ? 'selected' : '' }}>Bug Fixing</option>
                                        <option value="review" {{ old('category', $task->category) == 'review' ? 'selected' : '' }}>Review</option>
                                        <option value="client_communication" {{ old('category', $task->category) == 'client_communication' ? 'selected' : '' }}>Client Communication</option>
                                        <option value="team_meeting" {{ old('category', $task->category) == 'team_meeting' ? 'selected' : '' }}>Team Meeting</option>
                                        <option value="training" {{ old('category', $task->category) == 'training' ? 'selected' : '' }}>Training</option>
                                        <option value="support" {{ old('category', $task->category) == 'support' ? 'selected' : '' }}>Support</option>
                                        <option value="planning" {{ old('category', $task->category) == 'planning' ? 'selected' : '' }}>Planning</option>
                                        <option value="admin_work" {{ old('category', $task->category) == 'admin_work' ? 'selected' : '' }}>Admin Work</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Recurring<span class="text-danger">*</span></label>
                                    <select class="form-control" name="recurring_task" required>
                                        <option value="no" {{ old('recurring_task', $task->recurring_task) == 'no' ? 'selected' : '' }}>No</option>
                                        <option value="daily" {{ old('recurring_task', $task->recurring_task) == 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly" {{ old('recurring_task', $task->recurring_task) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ old('recurring_task', $task->recurring_task) == 'monthly' ? 'selected' : '' }}>Monthly</option>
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
                                        <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-dark">Status<span class="text-danger">*</span></label>
                                    <select class="form-control" name="status" required>
                                        <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="inprogress" {{ old('status', $task->status) == 'inprogress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="upcoming" {{ old('status', $task->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                        <option value="overdue" {{ old('status', $task->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                         <option value="onhold" {{ old('status', $task->status) == 'onhold' ? 'selected' : '' }}>Onhold</option>
                                        <option value="cancelled" {{ old('status', $task->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- === Right Side: Subtasks === -->
                    <div class="col-md-4">
                        <div class="border rounded p-4 bg-white shadow-sm h-100">
                            <h5 class="fw-bold mb-4 text-dark">Subtasks</h5>
                            <div id="notes-section" class="d-flex flex-column gap-3">

                            @php
                                $subtaskTitles = [];
                                foreach ($task->subTasks as $subTask) {
                                    $subtaskTitles = array_merge($subtaskTitles, explode(',', $subTask->title));
                                }
                            @endphp
                           @if (count($subtaskTitles))
                            @foreach ($subtaskTitles as $index => $titlePart)
                                <div class="input-group note-item mb-2">
                                    <input type="text" class="form-control" name="subtask[]" value="{{ trim($titlePart) }}" placeholder="Subtask...">

                                    @if ($index === 0)
                                        <button type="button" class="btn btn-warning ms-2 add-note-btn">+</button>
                                    @else
                                        <button type="button" class="btn btn-danger ms-2 remove-note-btn">−</button>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div class="input-group note-item mb-2">
                                <input type="text" class="form-control" name="subtask[]" placeholder="Add a subtask...">
                                <button type="button" class="btn btn-success ms-2 add-note-btn">+</button>
                            </div>
                        @endif
                        </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn text-white px-4 py-2 fw-bold create-btn">
                        Update Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('add-note-btn')) {
            const notesSection = document.getElementById('notes-section');

            const noteItem = document.createElement('div');
            noteItem.classList.add('input-group', 'note-item', 'mb-2');
            noteItem.innerHTML = `
                <input type="text" class="form-control" name="subtask[]" placeholder="Add a subtask">
                <button type="button" class="btn btn-danger ms-2 remove-note-btn">-</button>
            `;

            notesSection.appendChild(noteItem);
        }

        if (e.target && e.target.classList.contains('remove-note-btn')) {
            e.target.closest('.note-item').remove();
        }
    });
</script>

@endsection
