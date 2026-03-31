<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Cookie;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_logged_in') || request()->hasCookie('aura_admin_session')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(AdminLoginRequest $request)
    {
        $request->ensureIsNotRateLimited();
        $credentials = $request->validated();

        if ($credentials['email'] === 'admin@aura.com' && $credentials['password'] === 'aura2026') {
            RateLimiter::clear($request->throttleKey());
            
            session(['admin_logged_in' => true]);
            
            if ($request->has('remember')) {
                Cookie::queue('aura_admin_session', 'true', 43200); // 30 Days
            }
            
            return redirect()->route('admin.dashboard')->with('success', 'Secure authenticated session established.');
        }

        RateLimiter::hit($request->throttleKey());

        return back()->withErrors(['login_error' => 'System rejected: Unauthorized credentials.']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        Cookie::queue(Cookie::forget('aura_admin_session'));
        return redirect()->route('admin.login')->with('info', 'Secure connection terminated.');
    }

    public function index()
    {
        $orders = Order::latest()->get();
        $stats = [
            'total_revenue' => Order::sum('total_price'),
            'orders_count' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('orders', 'stats'));
    }

    public function categories(Request $request)
    {
        $query = Category::withCount('products')->latest();
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $categories = $query->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(StoreCategoryRequest $request)
    {
        $request->validated();
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);
        return back()->with('success', 'Collection created successfully');
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(StoreCategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validated();
        
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Collection updated successfully');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->count() > 0) {
            return back()->withErrors(['archive_error' => 'Cannot archive: This collection contains active products.']);
        }

        $category->delete();
        return back()->with('success', 'Collection archived successfully.');
    }

    public function orders(Request $request)
    {
        $query = Order::latest();
        if ($request->has('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%');
        }
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        $orders = $query->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::findOrFail($id);
        // Assuming Order has JSON products or relation.
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated correctly.');
    }

    public function products(Request $request)
    {
        $query = Product::with('category')->latest();
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(StoreProductRequest $request)
    {
        $request->validated();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image' => $imageName ?? null,
            'rating' => $request->get('rating', 5.00),
            'stock' => $request->get('stock', 10),
            'is_featured' => $request->has('is_featured'),
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.products')->with('success', 'Product created successfully.');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(StoreProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validated();

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'rating' => $request->get('rating', $product->rating),
            'stock' => $request->get('stock', $product->stock),
            'is_featured' => $request->has('is_featured'),
            'slug' => Str::slug($request->name)
        ];

        if ($request->hasFile('image')) {
            // Unlink old image logic if needed
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return back()->with('success', 'Product permanently deleted.');
    }
}