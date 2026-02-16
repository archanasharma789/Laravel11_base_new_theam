<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
   /**
     *  view roles list
     *
     * @param send id
     * @return  view with data of the roles list
     */
    public function rolesPermissionView(){
        $roles = Role::with('permissions')->get();
        // dd($roles);
        return view('admin.rolePermission.create',compact('roles'));
    }
     /**
     *  fetch edit permission data
     *
     * @param send id
     * @return  view with data of the permission
     */
    public function rolesPEditView(Request $request){
        $roles = Role::where('id', $request->id)->first();
        $permissions = $roles->permissions->pluck('id')->toArray();
        $allPermissions = Permission::get();
        return view('admin.rolePermission.includes.update', compact('roles','permissions','allPermissions'))->render();
    }
    /**
     *  Update permission data 
     *
     * @param send id
     * @return  message Update permission data according to permission id
     */
    public function rolesPUpdate(Request $request){
        $roles = Role::findOrFail($request->id);
        $permissionIds = array_map('intval', $request->permission);
        DB::table('role_has_permissions')->where('role_id',$request->id)->whereNotIn('permission_id',$permissionIds)->delete();
        $permissions = Permission::whereIn('id', $permissionIds)->get();
        foreach($permissions as $permission){
            if(!$roles->hasPermissionTo($permission)){
                $roles->givePermissionTo($permission);
            }
        }
        return response()->json(redirect()->back()->with('success', 'Role updated successfully'));
    }
    /**
     *  filter data on search
     *
     * @param send searchdata
     * @return  view filter data according to search key
     */
    public function filterRolePermission(Request $request){
        $search = $request->search;
        $qry = Role::with('permissions');
        if (!empty($search)) {
            $qry->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }
        $roles = $qry->get();
        return view('admin.rolePermission.includes.view', compact('roles', 'search'));
    }
  

}
