<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Coupon;
use Illuminate\Support\Facades\File;
use App\Models\SubCategory;


class AdminController extends Controller
{
    // -----------------------------
    // Admin Login Page
    // -----------------------------
    public function AdminLogin()
    {
        return view('admin.login');
    }

    // -----------------------------
    // Admin Login Submit
    // -----------------------------
    public function LoginSubmit(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login successful');
        }

        return redirect()->route('admin.login')
            ->with('error', 'Invalid credentials');
    }

    // -----------------------------
    // Admin Dashboard
    // -----------------------------
    public function AdminDashboard()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $todaySales = Order::whereDate('created_at', today())->sum('total_amount');
        $pendingOrders = Order::where('order_status','pending')->count();
        $lowStock = Product::where('stock','<',10)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        
        // Monthly sales chart data
        $monthlySales = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
                            ->whereYear('created_at', now()->year)
                            ->groupBy('month')
                            ->pluck('total','month');
        
        // Fill missing months with 0
        for($i = 1; $i <= 12; $i++) {
            if(!isset($monthlySales[$i])) {
                $monthlySales[$i] = 0;
            }
        }
        $monthlySales = $monthlySales->sortKeys();

        // Order status distribution
        $orderStatusData = [
            'pending' => Order::where('order_status', 'pending')->count(),
            'shipped' => Order::where('order_status', 'shipped')->count(),
            'delivered' => Order::where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('order_status', 'cancelled')->count(),
        ];

        // Coupon data
        $coupons = Coupon::latest()->limit(10)->get();

        return view('admin.dashboard', compact(
            'totalUsers','totalProducts','totalOrders',
            'todaySales','pendingOrders','lowStock',
            'recentOrders','monthlySales','orderStatusData','coupons'
        ));
    }

    // -----------------------------
    // Admin Logout
    // -----------------------------
   public function logout()
{
    Auth::guard('admin')->logout();

    return redirect('/')
        ->with('success', 'Logged out successfully');
}

    // -----------------------------
    // Admin Forget Password Page
    // -----------------------------
    public function AdminForgetPassword()
    {
        return view('admin.forgetpassword');
    }

    // -----------------------------
    // Handle Forget Password Submit
    // -----------------------------
    public function AdminForgetPasswordSubmit(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return back()->with('error', 'Email not found');
        }

        $token = Str::random(64);

        $admin->reset_token = $token;
        $admin->reset_token_expire = Carbon::now()->addHour();
        $admin->save();

        $reset_link = url('admin/resetpassword/'.$token);

        // Send email
        Mail::send('admin.emails.reset_password',['resetUrl' => $reset_link],
        function ($message) use ($admin) {
            $message->to($admin->email)->subject('BeautyHub Password Reset');
    }
);


        return back()->with('success', 'Password reset link sent to your email.');
    }

    // -----------------------------
    // Admin Reset Password Page
    // -----------------------------
    public function AdminResetPassword($token)
    {
        $admin = Admin::where('reset_token', $token)
                      ->where('reset_token_expire', '>', Carbon::now())
                      ->first();

        if (!$admin) {
            return redirect()->route('admin.login')
                ->with('error', 'Token expired or invalid');
        }

        return view('admin.resetpassword', compact('token'));
    }

    // -----------------------------
    // Admin Reset Password Submit
    // -----------------------------
    public function AdminResetPasswordSubmit(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed'
        ]);

        $admin = Admin::where('reset_token', $token)
                      ->where('reset_token_expire', '>', Carbon::now())
                      ->first();

        if (!$admin) {
            return redirect()->route('admin.login')
                ->with('error', 'Token expired or invalid');
        }

        $admin->password = Hash::make($request->password);
        $admin->reset_token = null;
        $admin->reset_token_expire = null;
        $admin->save();

        return redirect()->route('admin.login')
            ->with('success', 'Password reset successfully');
    }

    // -----------------------------
    // Optional: Admin Pages (Single Controller)
    // -----------------------------

    public function Products()
    {
        $products = \App\Models\Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function Orders()
    {
        $orders = \App\Models\Order::all();
        return view('admin.orders.index', compact('orders'));
    }

    

    public function Users(Request $request)
    {
    $search = $request->search;

    $users = User::when($search, function($query) use ($search){
        $query->where('name','like',"%$search%")
              ->orWhere('email','like',"%$search%");
    })->latest()->paginate(10);

    return view('admin.users', compact('users'));
    }

    public function BlockUser($id)
    {
    $user = User::findOrFail($id);

    $user->status = $user->status == 1 ? 0 : 1;
    $user->save();

    return back()->with('success','User status updated');
    }

    public function DeleteUser($id)
    {
    User::findOrFail($id)->delete();

    return back()->with('success','User deleted');
    }

    public function UserOrders($id)
    {
    $user = User::findOrFail($id);
    $orders = Order::where('user_id',$id)->latest()->get();

    return view('admin.user_orders', compact('user','orders'));
    }

    public function Categories()
    {
    $categories = Category::latest()->paginate(10);
    return view('admin.categories.index', compact('categories'));
    }

    public function CreateCategory()
{
    $parentCategories = Category::whereNull('parent_id')->get();
    return view('admin.categories.create', compact('parentCategories'));
}



    public function StoreCategory(Request $request)
{
    $request->validate([
        'name' => 'required',
        'image' => 'nullable|image'
    ]);

    $imageName = null;

    if($request->hasFile('image')){
        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/categories'), $imageName);
    }

    Category::create([
    'name' => $request->name,
    'slug' => Str::slug($request->name),
    'image' => $imageName,
    'parent_id' => $request->parent_id
]);


    return redirect()->route('admin.categories')
                     ->with('success','Category Added Successfully');
}


    public function EditCategory($id)
{
    $category = Category::findOrFail($id);
    return view('admin.categories.edit', compact('category'));
}

    public function UpdateCategory(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'image' => 'nullable|image'
    ]);

    $category = Category::findOrFail($id);

    if($request->hasFile('image')){

        // old image delete
        if($category->image && File::exists(public_path('uploads/categories/'.$category->image))){
            File::delete(public_path('uploads/categories/'.$category->image));
        }

        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/categories'), $imageName);

        $category->image = $imageName;
    }

    $category->name = $request->name;
    $category->save();

    return redirect()->route('admin.categories')
                     ->with('success','Category Updated Successfully');
}

    public function DeleteCategory($id)
{
    $category = Category::findOrFail($id);

    if($category->image && File::exists(public_path('uploads/categories/'.$category->image))){
        File::delete(public_path('uploads/categories/'.$category->image));
    }

    $category->delete();

    return redirect()->route('admin.categories')
                     ->with('success','Category Deleted Successfully');
}

public function Brands()
{
    $brands = Brand::latest()->get();
    return view('admin.brands.index', compact('brands'));
}

public function CreateBrand()
{
    return view('admin.brands.create');
}

public function StoreBrand(Request $request)
{
    $request->validate([
        'name' => 'required',
        'image' => 'nullable|image'
    ]);

    $imageName = null;

    if($request->hasFile('image')){
        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/brands'), $imageName);
    }

    Brand::create([
        'name' => $request->name,
        'slug' => Str::slug($request->name),
        'image' => $imageName
    ]);

    return redirect()->route('admin.brands')
                     ->with('success','Brand Added Successfully');
}

public function EditBrand($id)
{
    $brand = Brand::findOrFail($id);
    return view('admin.brands.edit', compact('brand'));
}

public function UpdateBrand(Request $request, $id)
{
    $brand = Brand::findOrFail($id);

    if($request->hasFile('image')){

        if($brand->image && File::exists(public_path('uploads/brands/'.$brand->image))){
            File::delete(public_path('uploads/brands/'.$brand->image));
        }

        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/brands'), $imageName);

        $brand->image = $imageName;
    }

    $brand->name = $request->name;
    $brand->slug = Str::slug($request->name);
    $brand->save();

    return redirect()->route('admin.brands')
                     ->with('success','Brand Updated Successfully');
}

public function DeleteBrand($id)
{
    $brand = Brand::findOrFail($id);

    if($brand->image && File::exists(public_path('uploads/brands/'.$brand->image))){
        File::delete(public_path('uploads/brands/'.$brand->image));
    }

    $brand->delete();

    return redirect()->route('admin.brands')
                     ->with('success','Brand Deleted Successfully');
}

public function SubCategories()
{
    $subcategories = SubCategory::with('category')->latest()->get();
    return view('admin.subcategories.index', compact('subcategories'));
}


}
