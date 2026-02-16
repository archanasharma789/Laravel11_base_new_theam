<form id="passwordReset" method="POST">
    @csrf
    <input type="hidden" name="id" value={{$value->id}}>
    <div class="form-group row">
        <label for="first_name" class="col-sm-2 col-form-label">Email:</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="email" name="email" placeholder="Enter Your Name" value="{{$value->email}}" readonly>
        </div>
    </div>
    <div class="form-group row">
        <label for="password" class="col-sm-2 col-form-label">New Password:</label>
        <div class="col-sm-10">
            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter password">
            <div class="error" id="error_new_password"></div>
        </div>
    </div>
    <div class="form-group row">
        <label for="password_confirmation" class="col-sm-2 col-form-label">Confirm Password:</label>
        <div class="col-sm-10">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Enter confirm password">
            <div class="error" id="error_password_confirmation"></div>
        </div>
    </div>
    <div class="form-group row">
        <div class="offset-sm-2 col-sm-10">
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>
<script>
$(document).on('submit', '#passwordReset', function(e) {
    e.preventDefault();
    $('#page-loader').show();
    var formData = new FormData(this);
    $.ajax({
        url: '{{ route('reset.password.post') }}',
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
</script>
