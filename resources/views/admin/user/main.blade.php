 <div class="d-flex justify-content-between align-items-center mb-4 mb-lg-5 mb-xl-6">
     <div>
         <h1 class="h3 mb-0">User List</h1>
     </div>
     <div class="d-flex gap-2">
         {{-- <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
             <i class="bi bi-upload me-2"></i>Import Users
         </button>
         <button type="button" class="btn btn-outline-secondary" @click="exportUsers()">
             <i class="bi bi-download me-2"></i>Export
         </button> --}}
         <button type="button" class="btn btn-primary addBtn" data-bs-toggle="modal" data-bs-target="#createUserModal">
             <i class="bi bi-person-plus me-2"></i>Add User
         </button>
     </div>
 </div>

 <div class="card">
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
                             x-model="searchQuery" style="width: 200px;" autocomplete="off">
                         <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-2 text-muted"></i>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="card-body p-0">
         <div class="table-responsive" id="view">
             @include('admin.user.includes.view')

         </div>
        
     </div>
 </div>


 <!-- User Modal (Add) -->
 <div class="modal fade" id="createUserModal" tabindex="-1">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title">Add New User</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>
             <div class="modal-body">
                 @include('admin.user.addform')
             </div>
         </div>
     </div>
 </div>


 <!-- User Modal (Edit) -->
 <div class="modal fade" id="editUserModal" tabindex="-1">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title">Update</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>
             <div class="modal-body updateUserModel">
             </div>
         </div>
     </div>
 </div>

 <!-- Import Modal -->
 <div class="modal fade" id="importModal" tabindex="-1">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title">Import Users</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>
             <div class="modal-body">
                 <div class="mb-3">
                     <label class="form-label">Upload CSV File</label>
                     <input type="file" class="form-control" accept=".csv">
                     <div class="form-text">Upload a CSV file with columns: name, email, role, status</div>
                 </div>
                 <div class="alert alert-info">
                     <i class="bi bi-info-circle me-2"></i>
                     <strong>CSV Format:</strong> name, email, role, status<br>
                     <small>Example: John Doe, john@example.com, user, active</small>
                 </div>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                 <button type="button" class="btn btn-primary">Import Users</button>
             </div>
         </div>
     </div>
 </div>

 <script>
        $(document).on("click", ".addBtn", function() {
            $(".error").html("");
            $("#createUser").trigger("reset");
        });
     $(document).on('submit', '#createUser', function(e) {
         e.preventDefault();
          $('.error').html('');
         $('#page-loader').show();
         var formData = new FormData(this);
         $.ajax({
             url: "{{ route('user.add') }}",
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
                 console.log(data.responseJSON.errors);
                 $.each(data.responseJSON.errors, function(id, msg) {
                     $('#error_' + id).html(msg);
                 });
                 $('#page-loader').hide();
             }
         });
     });

     function toggleDisableEnable(e) {
         var id = $(e).attr('data-id');
         $('#page-loader').show();
         $.ajaxSetup({
             headers: {
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
             }
         });
         $.ajax({
             url: "{{ route('user.update.status') }}",
             data: {
                 id: id
             },
             type: 'post',
             success: function(data) {
                 location.reload();
                 $('#page-loader').hide();
             },
             error: function(error) {
                 $('#page-loader').hide();
             }
         });
     }

    $(document).on('click', '.remove', function() {
        var id = $(this).attr('data-id');
        Swal.fire({
            title: "Oops....",
            text: "Are you sure you want to delete this user?",
            icon: "warning",
            showCancelButton: true,      
            confirmButtonText: 'OK',     
            cancelButtonText: 'Cancel',  
            reverseButtons: true         
        }).then((result) => {
            if (result.isConfirmed) {   
                $('#page-loader').show();
                $.ajax({
                    url: "{{ route('user.remove') }}",
                    data: { id: id },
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
         var make_url = "{{ route('user.search') }}?page=" + page;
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
     $(document).on('click', '.update', function(event) {
         $('#page-loader').show();
         $.ajaxSetup({
             headers: {
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
             }
         });
         var id = $(this).attr('data-id');
         $.ajax({
             url: "{{ route('edit.user.data') }}",
             type: 'get',
             dataType: "html",
             data: {
                 id: id
             },
             success: function(data) {
                 $('.updateUserModel').html(data);
                 $('#page-loader').hide();

             },
             error: function(error) {
                 console.log(error.responseText);
                 $('#page-loader').hide();
             }
         });
     });

     $(document).on('submit', '#updateUser', function(e) {
         e.preventDefault();
         $('#page-loader').show();
         var formData = new FormData(this);
         $.ajax({
             url: "{{ route('update.user.data') }}",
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
 </script>
