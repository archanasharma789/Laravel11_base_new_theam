<form id="createUser" method="post" autocomplete="off">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="first_name" id="first_name">
            <div class="error" id="error_first_name"></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="last_name" id="last_name">
            <div class="error" id="error_last_name"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email">
            <div class="error" id="error_email"></div>
        </div>
        <div class="col-12">
            <label class="form-label">Phone</label>
            <input type="tel" class="form-control" name="phone" id="phone">
            <div class="error" id="error_phone">
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
