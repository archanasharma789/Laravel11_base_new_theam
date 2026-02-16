<?php

namespace App\Http\Controllers\admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Traits\ImageUpload;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserRegisterController extends Controller{
    use ImageUpload;
    /**
     *  view all user list
     *
     * @param  get data from user list
     * @return
     */
    public function viewUser(){
        $data = User::where('status','!=',User::STATUS_DELETE)->orderBy('id','DESC')->paginate();
        return view('admin.user.create', compact('data'));
    }
    /**
     *  add user
     *
     * @param  get data form add the user detail
     * @return
     */
    public function addUser(UserRegisterRequest $request){
        $insert = new User;
        $insert->name = $request->first_name .' '. $request->last_name;
        $insert->first_name = $request->first_name;
        $insert->last_name = $request->last_name;
        $insert->email = $request->email;
        $insert->phone = $request->phone;
        $insert->password = Hash::make($request->password);
        $insert->save();
        $insert->assignRole(User::ROLE_USER);
        return response()->json(redirect()->back()->with('success', 'Add successfully'));

    }
    /**
     *  Enable disable user
     *
     * @param change status of the user active and inactive
     * @return
     */
    public function toggleUserStatus(Request $r){
        $getUserStatus = User::find($r->id);
        $status = ($getUserStatus->status == User::STATUS_ACTIVE) ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
        $data = User::where('id', $r->id)->update(['status' => $status]);
        return response()->json($data);
    }
    /**
     *  View all user detail
     *
     * @param  send id
     * @return  data from data to show all detail of the user
     */
    public function viewDetail($id){
        $data = User::where('id',$id)->first();
        return view('admin.user.includes.detailview', compact('data'));
    }
    /**
     *  fetch edit user data
     *
     * @param send id
     * @return  view with data of the user list
     */
    public function editUser(Request $request){
        $updateData = User::where('id', $request->id)->first();
        return view('admin.user.includes.update', compact('updateData'))->render();
    }
    /**
     *  Update user data 
     *
     * @param send id
     * @return  message Update user data according to user id
     */
    public function updateUserData(UpdateUserRequest $request){
        User::where('id', $request->id)->update([
            "name" => $request->first_name .' '. $request->last_name,
            "first_name" => $request->first_name,
            "last_name" => $request->last_name,
            "email" => $request->email,
            "phone" => $request->phone,
        ]);
        return response()->json(redirect()->back()->with('success', 'Updated successfully'));
    }
    /**
     *  filter data on search
     *
     * @param send searchdata
     * @return  view filter data according to search key
     */
    public function filter(Request $request){
        $search = $request->search;
        $qry = User::select('*');
        if (!empty($search)) {
            $qry->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
                $q->orWhere('email', 'like', "%$search%");
                $q->orWhere('phone', 'like', "%$search%");
            });
        }
        $data = $qry->where('status', '!=', User::STATUS_DELETE)->orderBy('id', 'DESC')->paginate();
        return view('admin.user.includes.view', compact('data', 'search'));
    }
    /**
     *  Update user status and add timestamp data according to user id
     *
     * @param send id
     * @return  json response
     */
    public function userRemove(Request $r){
        User::where('id', $r->id)->update([
            'status' => User::STATUS_DELETE,
            'deleted_at' => date('Y-m-d H:i:s')
        ]);
        return response()->json(redirect()->back()->with('success', 'Remove successfully'));

    }
    public function submitForgetPasswordForm(Request $request)
      {
          $request->validate([
              'email' => 'required|email|exists:users',
          ]);
          $user = DB::table('password_reset')->where(['email'=> $request->email])->first();
          if(!empty($user)){
            DB::table('password_reset')->where(['email'=> $request->email])->delete();
          }
          $token = Str::random(64);
          DB::table('password_reset')->insert([
              'email' => $request->email, 
              'token' => $token, 
              'created_at' => Carbon::now()
            ]);
            try {
                $admin = User::where('role_id', User::ROLE_ADMIN)->first();
                Mail::send('mail.forgetPassword', ['token' => $token,'email' => $request->email], function($message) use($admin){
                    $message->to($admin->email);
                    $message->subject('Reset Password');
                });
            } catch (\Throwable $e) {
                Log::alert($e->getMessage());
            }
          return back()->with('success', 'We have e-mailed your password reset link!');
      }
      public function showResetPasswordForm($token,$email) { 
        return view('admin.user.includes.forgetPasswordLink', ['token' => $token,'email' => $email]);
     }
     public function submitResetPasswordForm(Request $request){
          $request->validate([
              'new_password' => 'required|min:6|',
              'password_confirmation' => 'required|required_with:new_password|same:new_password'
          ]);
          $user = User::where('email', $request->email)->update(['password' => Hash::make($request->new_password)]);
          return response()->json(redirect()->back()->with('success', 'Password change Successfully'));
        }
}
