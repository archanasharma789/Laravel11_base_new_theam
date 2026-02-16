<form id="addPolicyTerms" method="post" autocomplete="off">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" id="title">
            <div class="error" id="error_title"></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Type</label>
            <select name="type" id="type" class="form-control">
                <option value="">--- Select Type ---</option>
                @if(empty($policy))
                    <option value="1">Privacy Policy</option>
                @endif
                @if(empty($terms))
                    <option value="2">Terms & Conditions</option>
                @endif
                @if(empty($prohibited))
                    <option value="3">About Us</option>
                @endif
            </select>
            <div class="error" id="error_type"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Descriptions</label>
            <textarea class="form-control" name="descriptions" id ="description" ></textarea>
            <div class="error" id="error_descriptions"></div>
        </div>
        
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
