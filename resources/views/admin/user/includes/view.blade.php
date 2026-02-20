<table class="table table-hover mb-0">
    <thead class="table-light">
        <tr>
            <th style="width: 10px">#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Status</th>
            <th style="width: 120px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $key=>$value)
            <tr>
                <td>{{$data->firstItem() + $key}}</td>
                <td>
                    
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="fw-medium">{{ $value->name }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $value->email }}</td>
                <td>{{ $value->phone }}</td>
                <td>
                    <span class="badge bg-primary">{{$value->getRoleNames()->first()}}</span>
                </td>
                <td>
                   @if($value->status==1)
            <button data-id="{{$value->id}}" class="disable_enable btn btn-success btn-xs btnn" onclick="toggleDisableEnable(this)">Active</button>
            @else
            <button data-id="{{$value->id}}" class="disable_enable btn btn-danger btn-xs btnn2" onclick="toggleDisableEnable(this)">Inactive</button>
            @endif
                </td>
                <td class="position-relative">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item update" data-id="{{$value->id}}" data-bs-toggle="modal" data-bs-target="#editUserModal">
                                    <i class="bi bi-pencil me-2"></i>Edit
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{route('user.view.detail',$value->id)}}" target="_blank">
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
