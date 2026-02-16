<table class="table table-hover mb-0">
  @if(count($roles)>0)
  <thead class="table-light">
    <tr>
      <th style="width: 10px">#</th>
      <th>Role</th>
      <th>Permission</th>
      <th>Action</th>
    </tr>
  </thead>
  @endif
  <tbody>
    @forelse($roles as $key=>$value)
    <tr>
      <td>{{$key+1}}</td>
      <td>{{$value->name}}</td>
      <td>
      @if(!empty($value->permissions))
            @foreach($value->permissions as $v)
            <span class="badge bg-primary">{{ $v->name }}</span>
            @endforeach
        @endif
      </td>
      <td>
      <button type="button" data-id="{{$value->id}}" style="cursor:pointer" class="btn " data-bs-toggle="modal" id="updatePRole" data-bs-target="#rolePermissionUpdateModal">Update</button></td>        </tr>
    @empty
    <tr>
      <td colspan="5" class="text-center">
        <h3> No Role Available </h3>
      </td>
    </tr>
    @endforelse
  </tbody>
</table>
