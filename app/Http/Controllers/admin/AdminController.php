<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
class AdminController extends Controller{
    use ImageUpload;
    /**
     * Admin Login.
     *
     * @param  $r request contains data to login data
     * @return Login user
     */
    public function login(Request $request){
        if($request->isMethod('post')) {
            $request->validate([
                "email" => "required|email",
                "password" => "required",
            ]);
            $credentials = $request->only('email', 'password');
            $remember = $request->remember;
            $check = User::where('email', $request->email)->first();
            if($check) {
                if (Auth::attempt($credentials, $remember)) {
                    Auth::logoutOtherDevices($request->password);
                    return redirect()->route('dashboard');
                }else{
                    return back()->withSuccess("Incorrect email/password.");
                }
            }else {
                return back()->withSuccess('Sorry! You have entered invalid credentials');
            }
        }else{
            return view('admin.login');
        }
    }
    /**
     * Admin Logout.
     *
     * @param  $r request contains data to logout
     * @return Logout user
     */
    public function Logout(){
        $role = Auth::user()->role_id;
        Auth::logout();
            return redirect('/')->with('success', 'Logged out successfully.');
    }
    /**
     * Admin home dashboard.
     *
     * @param  $r request contains show user data
     * @return Logout user
     */
    public function dashboard(){
        $users = User::where('status','!=',User::STATUS_DELETE)->count();
        return view('admin.home', compact('users'));
    }
    public function adminProfile()
    {
        $admin = User::where('id', Auth::user()->id)->first();
        return view('admin.profile', compact('admin'));
    }
    /**
     * Change Password.
     *
     * @param  $r request contains data to change Password 
     * @return response success or fail
     */
    //
    public function changePassword(Request $request){
        $thisUser = User::whereId(Auth::user()->id);
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:4|max:20|different:password',
            'confirm_password' => 'required|required_with:new_password|same:new_password|max:20'
        ]);
        if (Hash::check($request->old_password, $thisUser->first()->password)) {
            $password = Hash::make($request->new_password);
            $thisUser->update(['password' => $password]);
            return response()->json(redirect()->back()->with('success', 'Password updated successfully.'));
        } else {
            return response()->json(redirect()->back()->with(['errors' => 'Password did not matched.']));
        }
    }
    /**
     * Change Profile Image.
     *
     * @param  $r request contains data to change profile 
     * @return response success or fail
     */
    //
    public function changeProfileImage(Request $request){
        if ($request->hasFile('new_profile_image')) {
            $image_name = $this->UploadImage($request->file('new_profile_image'), 'images');
            $thisUser = Auth::user()->id;
            $isUpdated = User::whereId($thisUser)->update(['profile_image' => $image_name]);
            if ($isUpdated) {
                return response()->json(redirect()->back()->with('success', 'Profile image updated successfully.'));
            } else {
                return response()->json(redirect()->back()->with('fail', 'Something went wrong.'));
            }
        }    
    }
    /**
     * update admin details.
     *
     * @param  $r request contains data to change admin data 
     * @return response success message
     */
    //
    public function updateInfo(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:5|max:15',
        ]);
        User::where('id', $request->user_id)->update([
            "name" => $request->name,
            "email" => $request->email,
            "phone" => $request->phone,
        ]);
        return response()->json(redirect()->back()->with('success', 'Admin detail updated successfully.'));
    }

    public function exportLargeExcel()
    {
        $batchSize = 5000;
        $totalProducts = DB::table('products')->where('is_active', 1)->count();
        $batches = ceil($totalProducts / $batchSize);
        $filePaths = [];
        
        $folderPath = storage_path('app/exports');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }
    
        for ($i = 0; $i < $batches; $i++) {
            $offset = $i * $batchSize;
            $fileName = "products_" . ($offset + 1) . "_to_" . ($offset + $batchSize) . ".xlsx";
            $filePath = "{$folderPath}/{$fileName}";
    
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            $headers = [ 
                'Name', 'Tags', 'Code', 'Type', 'Barcode Symbology', 'Brand ID', 'Category ID',
            'Unit ID', 'Purchase Unit ID', 'Sale Unit ID', 'Cost', 'Price', 'Wholesale Price',
            'Quantity', 'Alert Quantity', 'Daily Sale Objective', 'Promotion', 'Promotion Price',
            'Starting Date', 'Last Date', 'Tax ID', 'Tax Method', 'Image', 'File', 'Is Embeded',
            'Is Variant', 'Is Batch', 'Is DiffPrice', 'Is IMEI', 'Featured', 'Is Online',
            'In Stock', 'Track Inventory', 'Product List', 'Variant List', 'Quantity List',
            'Price List', 'Product Details', 'Short Description', 'Specification', 'Meta Title',
            'Meta Description', 'Related Products', 'Variant Option', 'Variant Value', 'Is Active',
            'Created At', 'Updated At', 'SPH', 'CYL', 'Addition', 'Farbe', 'Achse', 'Colors',
            'EAN', 'Glass Height', 'Glass Width', 'Frame Width', 'Bridge Width', 'Warehouse ID',
            'namede', 'namees', 'namefr', 'nameit', 'nametr', 'product_detailsde', 'product_detailses',
            'product_detailsfr', 'product_detailsit', 'product_detailstr'
        ]; // All column names
            $sheet->fromArray($headers, null, 'A1');
    
            $rowIndex = 2;
            DB::table('products')
                ->leftJoin('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
                ->select([
                    'products.name', 'products.tags', 'products.code', 'products.type', 'products.barcode_symbology',
                    'products.brand_id', 'products.category_id', 'products.unit_id', 'products.purchase_unit_id',
                    'products.sale_unit_id', 'products.cost', 'products.price', 'products.wholesale_price',
                    'products.qty', 'products.alert_quantity', 'products.daily_sale_objective', 'products.promotion',
                    'products.promotion_price', 'products.starting_date', 'products.last_date', 'products.tax_id',
                    'products.tax_method', 'products.image', 'products.file', 'products.is_embeded', 'products.is_variant',
                    'products.is_batch', 'products.is_diffPrice', 'products.is_imei', 'products.featured', 'products.is_online',
                    'products.in_stock', 'products.track_inventory', 'products.product_list', 'products.variant_list',
                    'products.qty_list', 'products.price_list', 'products.product_details', 'products.short_description',
                    'products.specification', 'products.meta_title', 'products.meta_description', 'products.related_products',
                    'products.variant_option', 'products.variant_value', 'products.is_active', 'products.created_at',
                    'products.updated_at', 'products.sph', 'products.cyl', 'products.addition', 'products.farbe',
                    'products.achse', 'products.colors', 'products.EAN', 'products.glass_height', 'products.glass_width',
                    'products.frame_width', 'products.bridge_width', 'product_warehouse.warehouse_id', // Fixed warehouse ID
                    'products.namede', 'products.namees', 'products.namefr', 'products.nameit', 'products.nametr',
                    'products.product_detailsde', 'products.product_detailses', 'products.product_detailsfr',
                    'products.product_detailsit', 'products.product_detailstr'
                ]) // Add all required columns
                ->where('products.is_active', 1)
                ->orderBy('products.id')
                ->chunk($batchSize, function ($products) use ($sheet, &$rowIndex) {
                    $data = [];
                    foreach ($products as $product) {
                        $data[] = array_values((array)$product);
                    }
                    $sheet->fromArray($data, null, "A{$rowIndex}");
                    $rowIndex += count($data);
                });
    
            $writer = new Xlsx($spreadsheet);
            $writer->save($filePath);
            $filePaths[] = $filePath;
    
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        }
    
        return response()->json([
            'message' => 'Files exported successfully!',
            'files' => $filePaths,
        ]);
    }
    

    
}
