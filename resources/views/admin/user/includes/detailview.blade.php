@extends('admin.layout.template')
@section('contents')
  <div id="users_data">
    <div class="card">
      <div class="card-header details-area">
        <h3 class="card-title">Details</h3>
        @include('admin.user.back')
      </div>
      <div class="card-body">
        <div class="form-group labbel-text">
            <label for="first_name" class=" col-form-label"><b>Name:</b></label>
              <p >{{ $data->name }}</p>
        </div>
        <div class="form-group labbel-text">
          <label for="Email" class=" col-form-label"><b>Email:</b></label>
            <p>{{ $data->email }}</p>  
        </div>
             <div class="form-group labbel-text">
          <label for="phone" class=" col-form-label"><b>Phone:</b></label>
            <p>{{ $data->phone }}</p>  
        </div>
        </div>
      
        </div>
      </div>
    </div>
  </div>
@endsection
