<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(StoreCommentRequest $request)
    {
        $data = $request->validated();


        Contact::create($data);
        return back()->with('status-message', 'Your message sent Successfully');
    }
}
