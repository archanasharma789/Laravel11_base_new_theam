<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddPolicyTerms;
use App\Http\Requests\UpdatePolicyTerms;
use App\Models\PolicyTerms;
use Illuminate\Http\Request;

class PolicyTermsController extends Controller
{
    /**
     *  view all policy & terms list
     *
     * @param  get data from policy & terms list
     * @return
     */
    public function viewPolicy()
    {
        $data = PolicyTerms::paginate();
        $policy = PolicyTerms::where('type', PolicyTerms::TYPE_POLICY)->first();
        $terms = PolicyTerms::where('type', PolicyTerms::TYPE_TERMS)->first();
        $prohibited = PolicyTerms::where('type', PolicyTerms::TYPE_ABOUT_US)->first();
        return view('admin.policy.create', compact('data', 'policy', 'terms', 'prohibited'));
    }
    /**
     *  add policy & terms & Contact
     *
     * @param  get data form add the policy & terms detail
     * @return
     */
    public function addPolicy(AddPolicyTerms $request)
    {
        $insert = new PolicyTerms;
        $insert->title = $request->title;
        $insert->description = $request->descriptions;
        $insert->type = $request->type;
        $insert->save();
        return response()->json(redirect()->back()->with('success', 'Added Successfully'));
    }
    /**
     *  policy & terms remove
     *
     * @param send id
     * @return  json response success
     */
    public function policyRemove(Request $r)
    {
        $data = PolicyTerms::where('id', $r->id)->delete();
        return response()->json(['success' => true]);
    }
    /**
     *  fetch edit policy & terms data
     *
     * @param send id
     * @return  view with data of the policy & terms list
     */
    public function editPolicy(Request $request)
    {
        $updateData = PolicyTerms::where('id', $request->id)->first();
        return view('admin.policy.includes.update', compact('updateData'))->render();
    }
    /**
     *  Update policy & terms data 
     *
     * @param send id
     * @return  message Update policy & terms data according to policy & terms id
     */
    public function updatePolicyData(UpdatePolicyTerms $request)
    {
        PolicyTerms::where('id', $request->id)->update([
            "title" => $request->title,
            "description" => $request->update_description,
        ]);
        return response()->json(redirect()->back()->with('success', 'Updated successfully'));
    }
    /**
     *  filter data on search
     *
     * @param send searchdata
     * @return  view filter data according to search key
     */
    public function filter(Request $request)
    {
        $search = $request->search;
        $qry = PolicyTerms::select('*');
        if (!empty($search)) {
            $qry->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%");
                $q->orWhere('description', 'like', "%$search%");
            });
        }
        $data = $qry->paginate();
        return view('admin.policy.includes.view', compact('data', 'search'));
    }
    /**
     *  View all policy detail
     *
     * @param  send id
     * @return  data from data to show all detail of the policy
     */
    public function viewDetail($id){
        $data = PolicyTerms::where('id',$id)->first();
        return view('admin.policy.includes.detailview', compact('data'));
    }
}
