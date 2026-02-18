<table class="table table-hover mb-0">
  @if(count($permission)>0)
  <thead class="table-light">
    <tr>
      <th style="width: 10px">#</th>
      <th>Permission</th>
      <th>Action</th>
    </tr>
  </thead>
  @endif
  <tbody>
    @forelse($permission as $key=>$value)
    <tr>
      <td>{{$permission->firstItem() + $key}}</td>
      <td>{{$value->name}}</td>
      <td>
        <button data-id="{{$value->id}}" type="button" style="cursor:pointer" class="btn  " data-bs-toggle="modal" id="updateRole" data-bs-target="#myModal1">Update</button>
        <button data-id="{{$value->id}}" class="btn btn-danger btnn2 removePermission">Remove</button>
      </td>
    </tr>
    @empty
      <tr>
            <td colspan="4" class="text-center text-muted py-4">
        <h3> No permission Available </h3>
      </td>
    </tr>
    @endforelse
  </tbody>
</table>
<div class="mt-3">
  {{$permission->links()}}
</div>
