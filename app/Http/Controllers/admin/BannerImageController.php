<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use App\Models\BannerImage;
use Illuminate\Http\Request;
use App\Traits\ImageUpload;
use Illuminate\Support\Facades\File;

class BannerImageController extends Controller
{
    use ImageUpload;
    /**
     *  View Banner List
     *
     * @param send id
     * @return  view with data of the banner list
     */
    public function viewBanner(Request $request)
    {
        $data = BannerImage::paginate();
        return view('admin.banner.create', compact('data'));
    }
    /**
     * Add banner data
     *
     * @param send id
     * @return  view with data of the banner data
     */
    public function addBanner(AddBannerRequest $request)
    {
        $insert = new BannerImage;
        $insert->title = $request->title;
        $insert->description = $request->description;
        if ($request->hasFile('image')) {
            $image_name = $this->UploadImage($request->file('image'), 'banners');
        }
        $insert->image = $image_name ?? null;
        $insert->save();
        return response()->json(redirect()->back()->with('success', 'Banner added successfully.'));
    }
    /**
     *  Remove banner data
     *
     * @param send id
     * @return remove with data of the banner list
     */
    public function bannerRemove(Request $r)
    {
        $banner = BannerImage::find($r->id);
        File::delete(public_path('banners/' . $banner->image));
        BannerImage::where('id', $r->id)->delete();
        return response()->json(['success' => true]);
    }

    /**
     *  Fetch banner data
     *
     * @param send id
     * @return  update with data of the banner
     */
    public function bannerView(Request $request)
    {
        $updateData = BannerImage::where('id', $request->id)->first();
        return view('admin.banner.includes.update', compact('updateData'))->render();
    }
    /**
     *  Update banner data 
     *
     * @param send id
     * @return  message Update banner data according to banner id
     */
    public function UpdateBannerData(UpdateBannerRequest $request)
    {
        if ($request->hasFile('image')) {
            $image_name = $this->UploadImage($request->file('image'), 'banners');
        }
        if (!empty($image_name)) {
            File::delete(public_path('banners/' . $request->post_image));
        }
        BannerImage::where('id', $request->id)->update([
            "title" => $request->title,
            "image" => $image_name ?? $request->post_image,
            "description" => $request->description,
        ]);
        return response()->json(redirect()->back()->with('success', 'Banner updated successfully.'));
    }
    /**
     *  filter data on search
     *
     * @param send searchdata
     * @return  view filter data according to search key
     */
    public function bannerFilter(Request $request)
    {
        $search = $request->search;
        $qry = BannerImage::select('*');
        if (!empty($search)) {
            $qry->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%");
            });
        }
        $data = $qry->orderBy('id', 'DESC')->paginate();
        return view('admin.banner.includes.view', compact('data', 'search'));
    }
}
