<form x-data="userForm" id="updatePolicy" method="post" autocomplete="off">
    @csrf
        <input type="hidden" name="id" value="{{ $updateData->id }}">
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" id="title"  value="{{ $updateData->title }}">
            <div class="error" id="error_update_title"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Descriptions</label>
                <textarea class="form-control" name="update_description" id="update_description">{{$updateData->description}}</textarea>            
                <div class="error" id="error_update_update_description"></div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
<!-- ckeditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js"></script>
<script>
 $(document).ready(function() {
        ClassicEditor
        .create(document.querySelector('#update_description'))
        .catch(error => console.error(error));
    });
    </script>