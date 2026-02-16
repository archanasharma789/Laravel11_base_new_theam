@extends('admin.layout.template')
@section('contents')
    <div id="profileRender">
        <style>
            .profile-pic {
                border-radius: 50%;
                height: 150px;
                width: 150px;
                background-size: cover;
                background-position: center;
                background-blend-mode: multiply;
                vertical-align: middle;
                text-align: center;
                color: transparent;
                transition: all .3s ease;
                text-decoration: none;
                cursor: pointer;
            }

            .profile-pic:hover {
                background-color: rgba(0, 0, 0, .5);
                z-index: 10000;
                color: #fff;
                transition: all .3s ease;
                text-decoration: none;
            }

            .profile-pic span {
                display: inline-block;
                padding-top: 4.5em;
                padding-bottom: 4.5em;
            }

            form input[type="file"] {
                display: none;
                cursor: pointer;
            }
        </style>
        <div id="alert_for_update">
        </div>
        <div class="modal fade" id="changePassword" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="changePasswordForm" method="post" autocomplete="off">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $admin->id }}">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Old Password</label>
                                <input type="password" class="form-control" name="old_password" id="old_password">
                                <div class="error" id="error_old_password"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password" id="new_password">
                                <div class="error" id="error_new_password"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password">
                                <div class="error" id="error_confirm_password"></div>
                            </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <form action="" id="changeProfilePic" class="text-center" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <label for="fileToUpload">
                                        @if (!empty($admin->profile_image))
                                            <div class="profile-pic "
                                                style="background-image: url('{{ asset('/') . ('images/' . ($admin->profile_image ?? 'avtar.jpeg')) }}')">
                                                <span><i class="fas fa-camera"></i>
                                                </span>
                                                <span>Change Image</span>
                                            </div>
                                        @else
                                            <div class="profile-pic "
                                                style="background-image: url('{{ asset('images/avtar.jpeg') }}')">
                                                <span><i class="fas fa-camera"></i>
                                                </span>
                                                <span>Change Image</span>
                                            </div>
                                        @endif
                                    </label>
                                    <input type="file" accept="images/*" name="new_profile_image" id="fileToUpload">
                                </form>
                                <h3 class="profile-username text-center">{{ $admin->name}}</h3>
                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item profilee-area">
                                        <b>Phone:</b> <a class="float-right">{{ $admin->phone }}</a>
                                    </li>
                                    <li class="list-group-item profilee-area">
                                        <b>Email:</b> <a class="float-right">{{ $admin->email }}</a>
                                    </li>
                                </ul>
                                <button type="button" class="btn btn-primary change-password" data-bs-toggle="modal"
                                    data-bs-target="#changePassword">
                                    Change Password
                                </button>
                                <button type="button" class="btn btn-primary update-data" data-bs-toggle="modal" data-bs-target="#updateprofile">
                                    Edit
                                   </button>
                            </div>
                        </div>
                    </div>
               

                        <div class="modal fade" id="updateprofile" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="updateProfile" method="post" autocomplete="off">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $admin->id }}">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" value="{{$admin->name}}">
                                <div class="error" id="error_name"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" id="email" value="{{$admin->email}}">
                                <div class="error" id="error_email"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" id="phone" value="{{$admin->phone}}">
                                <div class="error" id="error_phone"></div>
                            </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn all-btn">Submit</button>
                            <button type="button" class="btn all-btntwo" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        </section>
    </div>
    <script>
     function getFormWithImage(id) {
            let form = document.querySelector(`#${id}`);
            let data = new FormData(form);
            return data;
        }
    $("#fileToUpload").change(function(e) {
        e.preventDefault();
        data = getFormWithImage("changeProfilePic");
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{csrf_token()}}'
            }
        });
        $.ajax({
            type: 'post',
            url: "{{route('users-change-image')}}",
            dataType: "JSON",
            cache: false,
            processData: false,
            contentType: false,
            data: data,
            success: function(data) {
                location.reload();
            },
            error: function(data) {}
        });
    });


 
         $(document).on('submit', '#changePasswordForm', function(e) {
         e.preventDefault();
          $('.error').html('');
         $('#page-loader').show();
         var formData = new FormData(this);
         $.ajax({
             url: "{{ route('users-change-password') }}",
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


        $(document).on('submit', '#updateProfile', function(e) {
            e.preventDefault();
            $('#page-loader').show();
            var formData = new FormData(this);
            $.ajax({
                url: "{{ route('admin.info.update') }}",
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
                    $.each(data.responseJSON.errors, function(id, msg) {
                        $('#error_update_' + id).html(msg);
                    });
                    $('#page-loader').hide();
                }
            });
        });
        $(document).on("click",".change-password",function(){
            $(".error").html("");
            $("#changePasswordForm").trigger("reset");
        });
    </script>
    </div>
@endsection
