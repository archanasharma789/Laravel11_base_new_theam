@if(session('success'))
<script>
    Swal.fire({
        toast: true,
        position: 'top-end', // right side top
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif
