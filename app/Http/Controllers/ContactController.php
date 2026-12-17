<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([

            'name'    => ['required', 'max:255'],

            'email'   => ['required', 'email'],

            'message' => ['required', 'min:10'],

        ]);

        return back()->with('status',

            'Thanks '.$data['name']);
    }

}