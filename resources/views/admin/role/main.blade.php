<div class="d-flex justify-content-between align-items-center mb-4 mb-lg-5 mb-xl-6">
    <div>
        <h1 class="h3 mb-0">Role List</h1>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#RmyModal" id="addUsers">
            <i class="bi bi-plus-lg me-2"></i>Add Role
        </button>
    </div>
</div>

<div class="card" id="data">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="col-auto">
                <div class="d-flex gap-2">
                    <!-- Search -->
                    <div class="position-relative">
                        <input type="search" id="search" class="form-control form-control-sm" placeholder="Search"
                            style="width: 200px;" autocomplete="off">
                        <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-2 text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" id="view">
            @include('admin.role.includes.view')
        </div>
    </div>
</div>

<div class="modal fade" id="RmyModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Role</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @include('admin.role.addform')
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="roleUpdateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Detail</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body update-role-modal-body">
            </div>
        </div>
    </div>
</div>
<script>
//create roles
$(document).on('submit', '#addRoles', function(e) {
            e.preventDefault();
            $('#page-loader').show();
            var formData = new FormData(this);
            $.ajax({
                url: "{{ route('roles.add') }}",
                type: 'post',
                dataType: "JSON",
                xhr: function() {
                    myXhr = $.ajaxSettings.xhr();
                    return myXhr;
                },
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                success: function(data) {
                    location.reload();
                },
                error: function(data) {
                    $.each(data.responseJSON.errors, function(id, msg) {
                        $('#error_' + id).html(msg);
                    });
                    $('#page-loader').hide();
                }
            });
        });
        //fetch Update user deatil
        $(document).on('click', '#updateRole', function(event) {
            $('#page-loader').show();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var id = $(this).attr('data-id');
            $.ajax({
                url: "{{ route('roles.edit') }}",
                type: 'get',
                dataType: "html",
                data: {
                    id: id
                },
                success: function(data) {
                    $('.update-role-modal-body').html(data);
                    $('#page-loader').hide();

                },
                error: function(error) {
                    console.log(error.responseText);
                    $('#page-loader').hide();
                }
            });
        });
        //Update user deatil
        $(document).on('submit', '#updateRoleData', function(e) {
            e.preventDefault();
            $('#page-loader').show();
            var formData = new FormData(this);
            $.ajax({
                url: "{{ route('roles.update') }}",
                type: 'post',
                dataType: "JSON",
                xhr: function() {
                    myXhr = $.ajaxSettings.xhr();
                    return myXhr;
                },
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                success: function(data) {
                    location.reload();
                    $('#page-loader').hide();
                },
                error: function(data) {
                    console.log(data.responseJSON.errors);
                    $.each(data.responseJSON.errors, function(id, msg) {
                        $('#error_update_' + id).html(msg);
                    });
                    $('#page-loader').hide();
                }
            });
        });
        //Remove Role
   $(document).on('click', '.removeRole', function() {
            var id = $(this).attr('data-id');
            Swal.fire({
                title: "Oops....",
                text: "Are you sure you want to delete role!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'OK',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#page-loader').show();
                    $.ajax({
                        url: "{{ route('role.remove') }}",
                        data: {
                            id: id
                        },
                        success: function(data) {
                            location.reload();
                            $('#page-loader').hide();
                        },
                        error: function(error) {
                            $('#page-loader').hide();
                        }
                    });
                }
            });
        });
    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        var page = $(this).attr('href').split('page=')[1];
        fetch_data(page);
    });

    function fetch_data(page) {
        $('#page-loader').show();
        var search = document.querySelector("#search").value;
        var data = {
            search
        };
        var make_url = "{{route('role.search')}}?page=" + page;
        $.ajax({
            url: make_url,
            data: data,
            success: function(data) {
                $('#view').empty().html(data);
                $('#page-loader').hide();
            },
            error: function(error) {
                $('#page-loader').hide();
            }
        });
    }
    document.querySelector("#search").addEventListener("keyup", (e) => {
        fetch_data(1);
    });
</script>

