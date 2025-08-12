@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold text-primary mb-4">Configure Masters</h3>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mb-4" id="masterTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="department-tab" data-bs-toggle="tab" data-bs-target="#department" type="button" role="tab">Department</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="position-tab" data-bs-toggle="tab" data-bs-target="#position" type="button" role="tab">Position</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="designation-tab" data-bs-toggle="tab" data-bs-target="#designation" type="button" role="tab">Designation</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="role-tab" data-bs-toggle="tab" data-bs-target="#role" type="button" role="tab">Role</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">Status</button>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content" id="masterTabsContent">
        {{-- Department Tab --}}
        <div class="tab-pane fade show active" id="department" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Add / Update Department</h5>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Department Name</label>
                                    <input type="text" class="form-control" placeholder="Enter department name">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Department List</h5>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between">HR <span>Edit</span></li>
                                <li class="list-group-item d-flex justify-content-between">Development <span>Edit</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Position Tab --}}
        <div class="tab-pane fade" id="position" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Add / Update Position</h5>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Position Name</label>
                                    <input type="text" class="form-control" placeholder="Enter position name">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Position List</h5>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between">Team Lead <span>Edit</span></li>
                                <li class="list-group-item d-flex justify-content-between">Intern <span>Edit</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Designation Tab --}}
        <div class="tab-pane fade" id="designation" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Add / Update Designation</h5>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Designation Name</label>
                                    <input type="text" class="form-control" placeholder="Enter designation name">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Designation List</h5>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between">Senior Developer <span>Edit</span></li>
                                <li class="list-group-item d-flex justify-content-between">Junior Developer <span>Edit</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Role Tab --}}
        <div class="tab-pane fade" id="role" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Add / Update Role</h5>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Role Name</label>
                                    <input type="text" class="form-control" placeholder="Enter role name">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Role List</h5>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between">Admin <span>Edit</span></li>
                                <li class="list-group-item d-flex justify-content-between">User <span>Edit</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Tab --}}
        <div class="tab-pane fade" id="status" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Add / Update Status</h5>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <input type="text" class="form-control" placeholder="e.g., Active, Inactive">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>Status List</h5>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between">Active <span>Edit</span></li>
                                <li class="list-group-item d-flex justify-content-between">Inactive <span>Edit</span></li>
                                <li class="list-group-item d-flex justify-content-between">On Leave <span>Edit</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> {{-- End tab content --}}
</div>
@endsection
