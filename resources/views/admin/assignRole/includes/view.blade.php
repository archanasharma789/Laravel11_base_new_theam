<table class="table table-hover mb-0">
  @if(count($roles)>0)
  <thead class="table-light">
    <tr>
      <th style="width: 10px">#</th>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Action</th>
    </tr>
  </thead>
  @endif
  <tbody>
    @forelse($roles as $key=>$value)
    <tr>
      <td>{{$roles->firstItem() + $key}}</td>
      <td>{{$value->id}}</td>
      <td>{{$value->name}}</td>
      <td>{{$value->email}}</td>
      <td class="bk-ad"><p>{{$value->roles->pluck('name')[0] ?? ""}}</p></td>
      <td>
      <button type="button" data-id="{{$value->id}}" role-id = "{{$value->roles->pluck('id')[0] ?? ""}}" style="cursor:pointer" class="btn btn-outline-success btn-xs" data-bs-toggle="modal" id="updateAssignRole" data-bs-target="#assignRoleUpdateModal">Update</button></td>        </tr>
    @empty
    <tr>
      <td colspan="6" class="text-center">
        <h3> No Role Available </h3>
      </td>
    </tr>
    @endforelse
  </tbody>
</table>
<div class="mt-3">
  {{$roles->links()}}
</div>
