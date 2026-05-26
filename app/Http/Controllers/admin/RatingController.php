<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index()
    {
        $rating=Rating::with('product')->latest()->paginate(5);

        return view('admin.rating.index',compact('rating'));
    }

    public function ApproveRating(Request $request)
    {
        $rating=Rating::findOrFail($request->id);

        if($request->type == 'approve')
        {
            $rating->update([
                "status"=> 1
            ]);

            return response()->json([
                "status"=>"approve",
            ],201);
        }
        else
        {
            $rating->update([
                "status"=> 0
            ]);

            return response()->json([
                "status"=>"Not Approve"
            ]);
        }
    }

    public function Search(Request $request)
    {
        $rating=Rating::with('product')->where('name','LIKE',$request->val.'%')->paginate(5);

        return response()->json($rating);
        
    }
}
