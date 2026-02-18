<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminLogin;
use App\Models\ContactEnquiry;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{

    // _____________LOGIN_____________ 
    
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request) 
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $adminlogin = AdminLogin::where('username', $request->username)->first();

        if($adminlogin && Hash::check($request->password,$adminlogin->password)) {
            Session::put('loginId', $adminlogin->id);
            return redirect()->route('dashboard');
        }

        return back()->with('error','Invalid username or password');
    }

    // ____________DASHBOARD______________

    public function dashboard()
    {
        if (!Session::has('loginId')) {
            return redirect()->route('login.form');
        }

        $adminlogin = AdminLogin::find(Session::get('loginId'));

        return view('admin.dashboard', compact('adminlogin'));
    }
    

    public function logout()
    {
        Session::forget('loginId');
        return redirect()->route('login.form')->with('success','Logged out successfully.');
    }


    // ____________CONTACT ENQUIRY___________

    public function contactEnquiry()
    {
        $enquiries = ContactEnquiry::all(); 

        return view('admin.contact_enquiries', compact('enquiries'));
    }


}
