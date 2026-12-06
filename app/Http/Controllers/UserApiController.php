<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserApiController extends Controller
{
    public function index()
    {
       
       $response = Http::timeout(10)->get('https://jsonplaceholder.typicode.com/users');

       if ($response->successful()) {
           $users = $response->json();
           return view ('users.index', compact('users'));
       }
       return view('users.index', [
           'users' => [],
           'error' => 'Failed to fetch users from the API.'
       ]);


    }
}
