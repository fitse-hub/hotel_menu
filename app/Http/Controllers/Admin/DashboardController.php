<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Food;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'foods' => Food::count(),
            'avgPrice' => Food::avg('price') ?? 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:admins,username,' . auth('admin')->id(),
        ]);

        $admin = auth('admin')->user();
        $admin->username = $request->username;
        $admin->save();

        return back()->with('profile_success', 'Username updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $admin = auth('admin')->user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Update password
        $admin->password = Hash::make($request->password);
        $admin->save();

        return back()->with('password_success', 'Password updated successfully!');
    }
}
