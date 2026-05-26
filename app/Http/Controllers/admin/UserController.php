<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAccountRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_user=User::latest()->paginate(5);

        return view('admin.user.index',compact('all_user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserAccountRequest $request)
    {

        $validate=$request->validated();

        User::create($validate);

        return response()->json([
            'status'=>true
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user=User::findOrFail($id);
        
        return view('admin.user.update',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, string $id)
    {
        $user=User::findOrFail($id);

        $validate=$request->validated();

        if($request->password)
        {
            $validate['password'] = Hash::make($request->password);
        }
        else
        {
            unset($validate['password']);
        }

        $user->update($validate);

        return response()->json([
            "status"=>true
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function Delete(Request $request)
    {
        User::whereIn('id',$request->id)->delete();

        return response()->json([
        "status"=>true
        ],200);
    }

    public function Search(Request $request)
    {
        $all_user=User::where('name','LIKE',$request->val.'%')->latest()->paginate(5);

        return response()->json($all_user);
    }
}
