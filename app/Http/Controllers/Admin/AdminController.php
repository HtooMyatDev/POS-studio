<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function adminHome()
    {
        $requests = Order::groupBy('order_code')->where('status', 0)->get();
        $requests = count($requests);

        $totalEarning = PaymentHistory::groupBy('order_code')->sum('total_amt');

        $products = Product::get();

        $users = User::where('role', 'user')->get();
        return view('admin.dashboard', compact('requests', 'totalEarning', 'products', 'users'));
    }

    public function changePasswordPage()
    {
        return view('admin.profile.changePassword');
    }
    public function addAdminPage()
    {
        return view('admin.adminAccount.create');
    }

    public function addAdmin(Request $request)
    {
        $this->checkAdminAccountValidation($request);
        $data = $this->requestAdminAccountData($request);

        User::create($data);
        Alert::success('Create Admin Account', 'New Admin Account Created Successfully!');
        return to_route('adminList');
    }
    public function viewUserList()
    {
        $user = User::select("id", "name", "email", "phone", "address", "provider", "role", 'created_at')
            ->whereIn('role', ['user'])
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['name', 'email', 'phone', 'address', 'provider'], 'like', '%' . request('searchKey') . '%');
            })
            ->paginate(6);
        return view('admin.userAccount.userList', compact('user'));
    }
    public function viewAdminList()
    {
        $admin = User::select("id", "name", "email", "phone", "address", "provider", "role", 'created_at')
            ->whereIn('role', ['superadmin', 'admin'])
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['name', 'email', 'phone', 'address', 'provider'], 'like', '%' . request('searchKey') . '%');
            })
            ->paginate(6);
        return view('admin.adminAccount.adminList', compact('admin'));
    }

    public function delete($id)
    {
        User::where('id', $id)->delete();
        return back();
    }
    private function requestAdminAccountData($request)
    {
        return [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ];
    }

    private function checkAdminAccountValidation($request)
    {
        $request->validate([
            'name' => 'required|min:5|max:30',
            'email' => 'required|unique:users,email',
            'password' => 'required|same:confirmPassword',
        ]);
    }

}
