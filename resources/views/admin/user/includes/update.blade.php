<form x-data="userForm" id="updateUser" method="post" autocomplete="off">
    @csrf
        <input type="hidden" name="id" value="{{ $updateData->id }}">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="first_name" id="first_name"  value="{{ $updateData->first_name }}">
            <div class="error" id="error_update_first_name"></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="last_name" id="last_name"  value="{{ $updateData->last_name }}">
            <div class="error" id="error_update_last_name"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email"  value="{{ $updateData->email }}">
            <div class="error" id="error_update_email"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" name="phone" id="phone"  value="{{ $updateData->phone }}">
            <div class="error" id="error_update_phone">
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
