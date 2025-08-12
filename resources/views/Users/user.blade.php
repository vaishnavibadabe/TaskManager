@extends('layouts.app')

@section('content')
<div class="container">
    
    <!-- Page Title and Subtitle -->
    <h3 class="d-flex align-items-center titletab">
        <img src="{{ asset('images/teamwork.png') }}" alt="User Icon" width="40" height="40" class="me-2">
        Users Overview
    </h3>
    <p class="text-dark mb-2">🔍 Get insights into the user details and filter based on criteria</p>

    <!-- User Filter Form -->
    <div class="filters-bar border border-info p-3 rounded">
            <div class="d-flex justify-content-between align-items-center">
                <p class="fw-semibold text-dark mb-2">
                  📌Use the filters to find users easily
                </p>
                <i class="fa-solid fa-rotate reset-icon" id="resetFilters" title="Reset Filters"></i>
            </div>
            <form method="" action="#" class="row g-3" id="Userfilter-form">
            <div class="col-md-3">
                <small><label for="username" class="form-label text-dark">User Name</label></small>
                <input type="text" name="name" id="name" class="form-control" placeholder="" value="{{ request('name') }}">
            </div>

            <div class="col-md-3">
                <small><label for="username" class="form-label text-dark">Designation</label></small>
                <input type="text" name="designation" id="designation" class="form-control" placeholder="" value="{{ request('designation') }}">
            </div>

            <div class="col-md-3">
                <small><label for="username" class="form-label text-dark">Department</label></small>
                <input type="text" name="department" id="department" class="form-control" placeholder="" value="{{ request('department') }}">
            </div>

            <div class="col-md-3">
                <small><label for="username" class="form-label text-dark">Status</label></small>
                <input type="text" name="status" id="status" class="form-control" placeholder="" value="{{ request('status') }}">
            </div>
        </form>
    </div>
</div>

<!-- User Table Section -->
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Create New User Button -->
    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('adduser') }}" class="btn create-btn">
            <i class="fas fa-plus"></i> Create New Employee
        </a>
    </div>

    <!-- Users Table -->
    <table class="table table-bordered" id="users-table">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Designation</th>
                <th>Department</th>
                <th>Photo</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <p id="no-records" class="text-center text-danger fw-bold" style="display: none;">No records found</p>
    </table>
</div>

<!-- View User Modal -->
<div class="modal fade modal-lg" id="viewUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-4">
                    <p>Loading...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Password Modal -->
<div class="modal fade" id="updatePassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title">Change Your Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body with Password Form -->
            <div class="modal-body">
                <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-4">
                    <form id="updatePasswordForm" method="POST" action="#" data-id="">
                        <small class="form-text text-danger mb-3">*Must be at least 8 characters long.</small>

                        <!-- New Password Field -->
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="newPassword" required>
                        </div>

                        <!-- Confirm New Password Field -->
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                            <small id="passwordMatchMessage" class="form-text"></small>
                        </div>

                        <!-- Submit Button -->
                        <div class="modal-footer">
                            <button type="submit" class="btn text-light create-btn" >Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
