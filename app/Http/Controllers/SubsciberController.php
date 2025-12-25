<?php

namespace App\Http\Controllers;

use App\Models\Subsciber;
use Illuminate\Http\Request;

class SubsciberController extends Controller
{
    public function store(request $request){
        $data=$request->validate([
            'email'=> 'required|email|unique:subscibers,email'
        ]);
        Subsciber::create($data);
        return back()->with('status','Suscribed Successfully');
    }
}
