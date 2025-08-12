@extends('layouts.app')

@section('content')
    
    <div class="container mt-4">
        <h3 class="d-flex align-items-center text-danger">
            <img src="{{ asset('images/developers.png') }}" alt="User Icon" width="40" height="40" class="me-2">
            Teams Overview
        </h3>
        <p class="text-muted mb-2">🔍Get insights into the status and progress of all teams</p>
        {{-- <div class="filters-bar border border-info p-3 rounded"> --}}
            {{-- <div class="d-flex justify-content-between align-items-center">
                <p class="fw-semibold text-muted mb-2">
                  📌Use the filters to find teams easily
                </p>
                <i class="fa-solid fa-rotate reset-icon" id="resetFilters" title="Reset Filters"></i>
            </div> --}}
            {{-- <form method="" action="#" class="row g-3" id="Teamfilter-form">
            <div class="col-md-3">
                <small><label for="team" class="form-label text-muted">Team Name</label></small>
                <input type="text" name="team" id="team" class="form-control" placeholder="" value="{{ request('name') }}">
            </div>
            <div class="col-md-3">
                <small><label for="username" class="form-label text-muted">Status</label></small>
                <input type="text" name="status" id="status" class="form-control" placeholder="" value="{{ request('status') }}">
            </div>
            </form> --}}
    {{-- </div> --}}
    </div>

    <div class="container mt-5">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="d-flex justify-content-end mb-2">
            <a href="{{ route('addteam') }}">
                <button class="btn  create-btn">
                    <i class="fas fa-plus"></i> Create New Team
                </button>
            </a>
        </div>
        
        <table class="table table-bordered" id="teams-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Team Name</th>
                    <th>Description</th>
                    <th>Members</th>
                    <th>Lead</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
           
        </table>
    </div>
{{-- View Teams Model --}}
<div class="modal fade" id="viewTeamModal" tabindex="-1" aria-labelledby="teamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teamModalLabel">Teams Details</h5>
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
