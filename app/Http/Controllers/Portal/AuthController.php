<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\RadiusAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('portal.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $account = RadiusAccount::where(function ($q) use ($request) {
            $q->where('username', $request->username)
              ->orWhere('student_id', $request->username)
              ->orWhere('staff_id', $request->username);
        })->whereIn('account_type', ['student', 'staff'])->first();

        if (!$account || $account->password !== $request->password) {
            return back()->withErrors(['username' => 'Invalid credentials'])->withInput();
        }

        if ($account->status !== 'active') {
            return back()->withErrors(['username' => 'Account is ' . $account->status])->withInput();
        }

        Session::put('portal_auth', $account->id);
        $account->update(['last_login' => now()]);

        return redirect()->intended('/portal/dashboard');
    }

    public function logout()
    {
        Session::forget('portal_auth');
        return redirect('/portal/login');
    }
}
