<form x-data="userForm" id="updateBanner" method="post" autocomplete="off">
    @csrf
        <input type="hidden" name="id" value="{{ $updateData->id }}">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" id="title"  value="{{ $updateData->title }}">
            <div class="error" id="error_update_title"></div>
        </div>
         <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image" id="image"  value="{{ $updateData->image }}">
            <div class="error" id="error_update_image"></div>
             <div class="show-image">
                <img class='cat-images' src="{{ asset('banners/'.$updateData->image) }}" onerror="this.src='../images/dummy.png';" alt="image" title="image">
            </div>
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
