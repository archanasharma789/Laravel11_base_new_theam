@extends('admin.layout.template')
@section('contents')
    <div id="users_data">
        <div class="card">
            <div class="card-header details-area">
                <h3 class="card-title">Details</h3>
                @include('admin.policy.back')
            </div>
            <div class="card-body">
                <div class="form-group labbel-text">
                    <label for="title" class=" col-form-label"><b>Title:</b></label>
                    <p>{{ $data->title }}</p>
                </div>
                <div class="form-group labbel-text">
                    <label for="description" class=" col-form-label"><b>Description:</b></label>
                    <p>{!! $data->description !!}</p>
                </div>
                <div class="form-group labbel-text">
                    <label for="type" class=" col-form-label"><b>Type:</b></label>
                    <p>
                        @if ($data->type == 1)
                            Privacy Policy
                        @elseif($data->type == 2)
                            Terms & Conditions
                        @elseif($data->type == 3)
                            About Us
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
