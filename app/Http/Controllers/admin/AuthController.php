<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login_view(Request $request){
        if($request->method()=="POST"){

            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);
     
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                
                if (Auth::user()->role == 'admin') {
                    return redirect('admin/dashboard');
                } elseif (Auth::user()->role == 'vendor') {
                    return redirect('vendor/dashboard');
                }
                
                return redirect('/');
            }

            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
     
          

        }else{
            return view('admin/login_view');
        }
       
    }


    public function logout(Request $request)
    {
        Auth::logout();
     
        $request->session()->invalidate();
     
        $request->session()->regenerateToken();
     
        return redirect('login');
    }

    public function register(Request $request)
    {
        if ($request->method() == "POST") {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'business_name' => 'required|string|max:255',
                'business_category_id' => 'required|exists:business_categories,id',
                'location_id' => 'required|exists:locations,id',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
            ]);

            // 1. Create User
            $user = \App\Models\User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'role' => 'vendor',
                'phone' => $request->phone,
            ]);

            // 2. Create Business Listing
            \App\Models\BusinessListing::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name,
                'slug' => \Illuminate\Support\Str::slug($request->business_name) . '-' . time(),
                'business_category_id' => $request->business_category_id,
                'location_id' => $request->location_id,
                'owner_name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => 'pending', // Needs admin approval
            ]);

            Auth::login($user);

            return redirect('vendor/dashboard')->with('success', 'Account created! Your listing is pending approval.');
        }

        return view('admin/register_view');
    }

    public function profile(){
        $user = Auth::user();
    }

}
