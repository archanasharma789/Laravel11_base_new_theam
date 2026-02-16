<footer class="admin-footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0 text-muted">© {{date('Y')}} Admin Base</p>
            </div>
        </div>
    </div>
</footer>
<div id="page-loader"></div>
<script>
    $(document).ready(function() {
        $("div.alert").delay(5000).slideUp(300);
    });
    $(document).ready(function() {
      var fullpath = window.location.pathname;
      var filename = fullpath.replace(/^.*[\\\/]/, '');
      var last = "{{url('/')}}/admin/" + filename;
      var currentLink = $('a[href="' + last + '"]');
      currentLink.addClass("active");
    });
    $(document).ready(function() {
        ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => console.error(error));
    });
</script>
