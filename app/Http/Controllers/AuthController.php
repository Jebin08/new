<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // ── Show Login Page ────────────────────────────────────────────────────
    public function showLogin(Request $request)
    {
        // Already logged in → go to dashboard
        if ($request->session()->get('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    // ── Handle Login (AJAX) ────────────────────────────────────────────────
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email is required.',
            'email.email'       => 'Enter a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            $request->session()->regenerate();
            $request->session()->put('admin_logged_in', true);
            $request->session()->put('admin_name', $admin->name);

            return response()->json([
                'status'   => 'success',
                'message'  => 'Login successful!',
                'redirect' => route('admin.dashboard'),
            ]);
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'Invalid email or password.',
        ]);
    }

    // ── Logout (AJAX) ──────────────────────────────────────────────────────
    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget(['admin_logged_in', 'admin_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'status'   => 'success',
            'message'  => 'Logged out successfully.',
            'redirect' => route('login'),
        ]);
    }
}
