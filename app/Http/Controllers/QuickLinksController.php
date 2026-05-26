<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Mail\SendMail;
use App\Models\Page;
use Illuminate\Support\Facades\Mail;


class QuickLinksController extends Controller
{
    public function QuickLink($slug)
    {
        $page=Page::where('slug','=',$slug)->where('status','=',1)->firstOrFail();

        return view('ShopPage.quick_link_pages',compact('page'));
    }

    public function SendMessage(SendMessageRequest $request)
    {

        $validate=$request->validated();

        $mailData=[
            "name"=>$validate['name'],
            "email"=>$validate['email'],
            "subject"=>$validate['subject'],
            "message"=>$validate['message']
        ];

        $email="alakhwebdev2025@gmail.com";

        $email=Mail::to($email)->send(new SendMail($mailData));

            return response()->json([
               "status"=>true 
            ]);
    }
}
