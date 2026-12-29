<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function adminHome()
    {
        $requests = Order::where('status', 0)->distinct('order_code')->count('order_code');

        $totalEarning = PaymentHistory::whereIn(
            'order_code',
            Order::where('status', 1)->select('order_code')
        )->pluck('total_amt')->sum(fn ($value) => (float) $value);

        $productsCount = Product::count();
        $usersCount = User::where('role', 'user')->count();

        $recentOrders = Order::select(
            'orders.order_code',
            'orders.status',
            'orders.created_at',
            'users.name as user_name',
            'payment_histories.total_amt'
        )
            ->leftJoin('users', 'users.id', '=', 'orders.user_id')
            ->leftJoin('payment_histories', 'payment_histories.order_code', '=', 'orders.order_code')
            ->whereIn('orders.id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('orders')
                    ->groupBy('order_code');
            })
            ->orderBy('orders.created_at', 'desc')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::select('products.id', 'products.name', 'products.stock', 'products.price', 'products.photo', 'categories.name as category_name')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.stock', '<=', 3)
            ->orderBy('products.stock', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'requests',
            'totalEarning',
            'productsCount',
            'usersCount',
            'recentOrders',
            'lowStockProducts'
        ));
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
        Alert::success('Admin Account Created', 'New admin account created successfully.');

        return to_route('adminList');
    }

    public function viewUserList()
    {
        $user = User::select('id', 'name', 'email', 'phone', 'address', 'provider', 'role', 'created_at')
            ->where('role', 'user')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['name', 'email', 'phone', 'address', 'provider'], 'like', '%' . request('searchKey') . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.userAccount.userList', compact('user'));
    }

    public function viewAdminList()
    {
        $admin = User::select('id', 'name', 'email', 'phone', 'address', 'provider', 'role', 'created_at')
            ->whereIn('role', ['superadmin', 'admin'])
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['name', 'email', 'phone', 'address', 'provider'], 'like', '%' . request('searchKey') . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.adminAccount.adminList', compact('admin'));
    }

    public function delete($id)
    {
        $target = User::findOrFail($id);

        if ($target->role === 'superadmin' || $target->id === Auth::id()) {
            Alert::error('Action Not Allowed', 'You cannot delete this account.');

            return back();
        }

        $target->delete();
        Alert::success('Account Deleted', 'Account deleted successfully.');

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
            'name' => 'required|string|min:2|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|max:64|same:confirmPassword',
            'confirmPassword' => 'required',
        ]);
    }
}
