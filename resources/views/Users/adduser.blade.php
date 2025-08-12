@extends('layouts.app')

@section('content')
<div class="--container py-2">
    <div class="mb-3">
        <a class="fw-bold"  onclick="history.back()" style="cursor: pointer;color:#002147d4">
            &laquo; Back
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="fw-semibold text-dark">Add User Details</h3>
                <p class="text-muted mb-2">Fill in the user details below to add a new employee</p>
                <hr class="mx-auto" style="width: 50px; border: 2px solid #002147d4;">
            </div>

            <form id="create-employee-form" action="{{ route('user.save') }}" enctype="multipart/form-data" method="POST">
                @csrf
                  
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                         <select class="form-select" name="role">
                            <option value=""></option>
                            @foreach($role as $val)
                            <option value="{{$val->slug}}">{{$val->name}}</option>
                            @endforeach
                        </select>
                        @error('designation') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="Employee Name">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="Email Address">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                  
                </div>

                <div class="row g-3 mb-3">
                      <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="phone_number" placeholder="Mobile No.">
                        @error('phone_number') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Designation <span class="text-danger">*</span></label>
                         <select class="form-select" name="designation">
                            <option value=""></option>
                            @foreach($designation as $val)
                            <option value="{{$val->id}}">{{$val->name}}</option>
                            @endforeach
                        </select>
                        @error('designation') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>

                       <select class="form-select" name="department">
                        <option value=""></option>
                        @foreach($department as $dep)
                        <option value="{{$dep->id}}">{{$dep->name}}</option>
                        @endforeach
                    </select>

                        @error('department') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                        <select class="form-select" name="position">
                            <option value=""></option>
                            @foreach($position as $val)
                            <option value="{{$val->id}}">{{$val->name}}</option>
                            @endforeach
                        </select>
                        @error('position') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" name="status">
                            <option value="">Select</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on_leave">On Leave</option>
                            <option value="suspended">Suspended</option>
                            <option value="pending">Pending Approval</option>
                            <option value="terminated">Terminated</option>
                            <option value="probation">Probation</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                       <div class="col-md-4">
                        <label class="form-label fw-semibold">Joining Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="joining_date">
                        @error('joining_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                   
                 
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="photo" accept="image/*">
                        @error('photo') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

               
                <div class="mb-4">
                    <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="address" rows="3" placeholder="Enter address..."></textarea>
                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="text-center">
                    <button type="submit" class="btn px-5 py-2 fw-semibold shadow-sm create-btn" id="save-employee-btn">
                        Save Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
