<form id="addBanner" method="post" autocomplete="off">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" id="title">
            <div class="error" id="error_title"></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image" id ="image">
            <div class="error" id="error_image"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Descriptions</label>
            <textarea class="form-control" name="descriptions" id ="descriptions" ></textarea>
            <div class="error" id="error_descriptions"></div>
        </div>
        
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
