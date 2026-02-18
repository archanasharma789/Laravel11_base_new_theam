<table class="table table-hover mb-0">
    <thead class="table-light">
        <tr>
            <th style="width: 10px">#</th>
            <th>Title</th>
            <th>Type</th>
            <th style="width: 120px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $key=>$value)
            <tr>
                <td>{{$data->firstItem() + $key}}</td>
                <td>{{ $value->title }}</td>
                <td>
                 @if($value->type == 1)
                    Privacy Policy
                    @elseif($value->type == 2)
                    Terms & Conditions
                    @elseif($value->type == 3)
                    About Us
                    @endif
                </td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item update" data-id="{{$value->id}}" data-bs-toggle="modal" data-bs-target="#editPolicyModal">
                                    <i class="bi bi-pencil me-2"></i>Edit
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{route('policy.view.detail',$value->id)}}" target="_blank">
                                    <i class="bi bi-eye me-2"></i>View
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger remove" data-id="{{$value->id}}">
                                    <i class="bi bi-trash me-2"></i>Delete
                                </a>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    No data available
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination links --}}
<div class="mt-3 pagnationn">
    {{ $data->links() }}
</div>
