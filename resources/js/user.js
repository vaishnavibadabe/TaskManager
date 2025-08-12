// Ensure CSRF token is set globally for all AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// View user details
$(document).on('click', '.viewUser', function (e) {
    e.preventDefault();
    let userId = $(this).data('id');
    $('#viewUserModal').modal('show');

    $.ajax({
        url: `/user/${userId}`,
        type: 'GET',
        success: function (response) {

            $('#viewUserModal .modal-body').html(`
            <div class="--container py-2">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="/storage/uploads/employees/${response.photo}" 
                                alt="${response.name}" 
                                class="rounded-circle shadow" 
                                style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #fff;">
                            <h4 class="mt-3 fw-bold" style="color:#002147">${response.name}</h4>
                            <div class="text-muted">${response.role?.name ?? '-'}</div>
                        </div>

                        <hr class="my-4">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Email</label>
                                <div>${response.email}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Phone</label>
                                <div>${response.phone_number}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Designation</label>
                                <div>${response.designation?.name ?? '-'}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Department</label>
                                <div>${response.department?.name ?? '-'}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Position</label>
                                <div>${response.position?.name ?? '-'}</div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Status</label>
                                <div>
                                    <span class="badge ${response.status === 'active' ? 'bg-success' : 'bg-secondary'}">
                                        ${response.status}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-semibold">Joining Date</label>
                                <div>${response.joining_date}</div>
                            </div>

                            <div class="col-md-12">
                                <label class="text-muted fw-semibold">Address</label>
                                <div>${response.address}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `);


        },
        error: function () {
            Swal.fire('Error', "Error fetching user details.", 'error');
        }
    });
});

// Open update password modal
$(document).on('click', '.updatepassword', function (e) {
    e.preventDefault();
    let userId = $(this).data('id');
    $('#updatePasswordForm').attr('data-id', userId);
    $('#updatePassModal').modal('show');
});

// Update password
$(document).on('submit', '#updatePasswordForm', function (e) {
    e.preventDefault();

    let userId = $(this).attr('data-id');
    let password = $('#newPassword').val();
    let confirmPassword = $('#confirmPassword').val();

    if (password.length < 8) {
        Swal.fire('Error!', 'Password must be at least 8 characters long', 'error');
        return;
    }
    if (password !== confirmPassword) {
        Swal.fire('Error!', 'Passwords do not match!', 'error');
        return;
    }

    $.ajax({
        url: `/user/updatepass/${userId}`,
        type: 'POST',
        data: { password, confirmPassword },
        success: function () {
            Swal.fire('Success!', 'Password updated successfully.', 'success');
            $('#users-table').DataTable().ajax.reload();
            $('#updatePassModal').modal('hide');
            $('#updatePasswordForm')[0].reset();
        },
        error: function (xhr) {
            Swal.fire('Error!', xhr.responseJSON?.message || 'An error occurred.', 'error');
        }
    });
});

// Initialize users DataTable
$('#users-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: { url: '/user' },
    columns: [
        { data: 'id', name: 'id' },
        { data: 'name', name: 'name' },
        { data: 'role', name: 'role' },
        { data: 'email', name: 'email' },
        { data: 'designation', name: 'designation' },
        { data: 'department', name: 'department' },
        { data: 'photo', name: 'photo', orderable: false, searchable: false },
        {
            data: 'status',
            name: 'status',
            render: function (data) {
                let status = data.trim().toLowerCase();
                let icon = '';
                let badgeClass = '';

                if (status === 'active') {
                    icon = '<i class="fa-solid fa-circle-check me-1" style="font-size:0.8rem"></i>';
                    badgeClass = 'bg-success text-white';
                } else {
                    icon = '<i class="fa-solid fa-circle-xmark me-1"></i>';
                    badgeClass = 'bg-secondary text-white';
                }

                return `<span class="d-inline-flex align-items-center gap-1 badge px-3 rounded-pill ${badgeClass}" style=font-size: 0.8rem;">
                            ${icon}${data}
                        </span>`;
            }
        },
        { data: 'action', name: 'action', orderable: false, searchable: false }
    ]
});

// Delete user
$(document).on('click', '.deleteuser', function (e) {
    e.preventDefault();
    let userId = $(this).data('id');

    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#002147d4",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/user/deleteuser/${userId}`,
                type: 'DELETE',
                success: function () {
                    Swal.fire('Deleted!', 'User has been deleted.', 'success');
                    $('#users-table').DataTable().ajax.reload();
                },
                error: function (xhr) {
                    Swal.fire('Error!', xhr.responseJSON?.message || 'An error occurred.', 'error');
                }
            });
        } else {
            Swal.fire('Cancelled', 'The user is safe.', 'info');
        }
    });
});

// Filter users
$("#Userfilter-form input").on("keyup", function () {
    let rowCount = 0;
    let name = $("#name").val().toLowerCase();
    let designation = $("#designation").val().toLowerCase();
    let department = $("#department").val().toLowerCase();
    let status = $("#status").val().toLowerCase();

    $("#users-table tbody tr").each(function () {
        let row = $(this);
        let nameMatch = row.find("td:eq(1)").text().toLowerCase().includes(name);
        let designationMatch = row.find("td:eq(3)").text().toLowerCase().includes(designation);
        let departmentMatch = row.find("td:eq(4)").text().toLowerCase().includes(department);
        let statusMatch = row.find("td:eq(6)").text().toLowerCase().includes(status);

        if (nameMatch && designationMatch && departmentMatch && statusMatch) {
            row.show();
            rowCount++;
        } else {
            row.hide();
        }
    });

    $("#no-records").toggle(rowCount === 0);
});

// Reset filters
$("#resetFilters").click(function () {
    $("#Userfilter-form input").val("");
    $("#users-table tbody tr").show();
    $("#no-records").hide();

});
