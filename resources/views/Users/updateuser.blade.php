@extends('layouts.app')

@section('content')
<div class="--container py-2">
    <div class="mb-3">
        <a class="fw-bold" onclick="history.back()" style="cursor: pointer; color:#002147d4">
            &laquo; Back
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="fw-semibold text-dark">Update User Details</h3>
                <p class="text-muted mb-2">Modify the details and click Update to save changes</p>
                <hr class="mx-auto" style="width: 50px; border: 2px solid #002147d4;">
            </div>

            <form id="update-employee-form" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role">
                            <option value=""></option>
                            @foreach($role as $val)
                                <option value="{{ $val->id }}" {{ $user->role_id == $val->id ? 'selected' : '' }}>{{ $val->name }}</option>
                            @endforeach
                        </select>
                        @error('role') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="phone_number" value="{{ $user->phone_number }}">
                        @error('phone_number') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Designation <span class="text-danger">*</span></label>
                        <select class="form-select" name="designation">
                            <option value=""></option>
                            @foreach($designation as $val)
                                <option value="{{ $val->id }}" {{ $user->designation_id == $val->id ? 'selected' : '' }}>{{ $val->name }}</option>
                            @endforeach
                        </select>
                        @error('designation') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                        <select class="form-select" name="department">
                            <option value=""></option>
                            @foreach($department as $dep)
                                <option value="{{ $dep->id }}" {{ $user->department_id == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                            @endforeach
                        </select>
                        @error('department') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                        <select class="form-select" name="position">
                            <option value=""></option>
                            @foreach($position as $val)
                                <option value="{{ $val->id }}" {{ $user->position_id == $val->id ? 'selected' : '' }}>{{ $val->name }}</option>
                            @endforeach
                        </select>
                        @error('position') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" name="status">
                            <option value="">Select</option>
                            @foreach(['active', 'inactive', 'on_leave', 'suspended', 'pending', 'terminated', 'probation'] as $status)
                                <option value="{{ $status }}" {{ $user->status === $status ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Joining Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="joining_date" value="{{ $user->joining_date }}">
                        @error('joining_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" class="form-control" id="employee-photo" name="photo" accept="image/*">
                          {{-- <input type="file" class="form-control border-secondary me-3" id="employee-photo" name="photo" accept="image/*" style="max-width: 250px;"> --}}
                            <!-- Preview Image -->
                            @if($user->photo)
                            <small class="d-block mt-1">Current:<img src="{{ asset('storage/uploads/employees/' . $user->photo) }}" alt="User Photo" class="img-thumbnail rounded-circle" width="60" /></small>
                            @endif
                        
                        @error('photo') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="address" rows="3">{{ $user->address }}</textarea>
                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="text-center">
                    <button type="submit" class="btn px-5 py-2 fw-semibold shadow-sm create-btn" id="update-employee-btn">
                        Update Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
