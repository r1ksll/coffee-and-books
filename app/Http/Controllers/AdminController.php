<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use App\Models\Product;
use App\Models\Event;
use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    
    public function index()
    {
        $stats = [
            'orders_count' => Order::count(),
            'products_count' => Product::count(),
            'users_count' => User::count(),
            'reviews_pending' => Review::where('is_approved', false)->count(),
            'events_count' => Event::count(),
            'revenue' => Order::where('status', 'completed')->sum('total_amount'),
        ];
        
        $latestOrders = Order::with('user')->latest()->take(5)->get();
        $latestReviews = Review::with('user')->where('is_approved', false)->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'latestOrders', 'latestReviews'));
    }
    
   
    public function products()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.products', compact('products'));
    }
    
    public function productCreate()
    {
        $categories = Category::all();
        return view('admin.product-form', compact('categories'));
    }
    
    public function productStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string',
            'is_new' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'stock' => 'nullable|integer'
        ]);
        
        Product::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $request->image,
            'is_new' => $request->has('is_new') ? 1 : 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'stock' => $request->stock ?? 0,
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Товар добавлен');
    }
    
    public function productEdit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product-form', compact('product', 'categories'));
    }
    
    public function productUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug,' . $id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string',
            'is_new' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'stock' => 'nullable|integer'
        ]);
        
        $product->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $request->image,
            'is_new' => $request->has('is_new') ? 1 : 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'stock' => $request->stock ?? 0,
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Товар обновлен');
    }
    
    public function productDelete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('admin.products')->with('success', 'Товар удален');
    }
    
    
    public function orders()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.orders', compact('orders'));
    }
    
    public function orderShow($id)
    {
        $order = Order::with('user', 'items.product')->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }
    
    public function orderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        
        return back()->with('success', 'Статус заказа обновлен');
    }
    
    public function orderNotify($id)
    {
        $order = Order::findOrFail($id);
        
        return back()->with('success', 'Уведомление отправлено клиенту');
    }
    
    
    public function events()
    {
        $events = Event::orderBy('date', 'desc')->paginate(15);
        return view('admin.events', compact('events'));
    }
    
    public function eventCreate()
    {
        return view('admin.event-form');
    }
    
    public function eventStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:events',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'nullable|string',
            'image' => 'nullable|string',
            'max_visitors' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);
        
        Event::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'description' => $request->description,
            'date' => $request->date,
            'time' => $request->time,
            'location' => $request->location,
            'image' => $request->image,
            'max_visitors' => $request->max_visitors ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);
        
        return redirect()->route('admin.events')->with('success', 'Мероприятие добавлено');
    }
    
    public function eventEdit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.event-form', compact('event'));
    }
    
    public function eventUpdate(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:events,slug,' . $id,
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'nullable|string',
            'image' => 'nullable|string',
            'max_visitors' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);
        
        $event->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'description' => $request->description,
            'date' => $request->date,
            'time' => $request->time,
            'location' => $request->location,
            'image' => $request->image,
            'max_visitors' => $request->max_visitors ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);
        
        return redirect()->route('admin.events')->with('success', 'Мероприятие обновлено');
    }
    
    public function eventDelete($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        
        return redirect()->route('admin.events')->with('success', 'Мероприятие удалено');
    }
    
   
    public function reviews()
    {
        $reviews = Review::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.reviews', compact('reviews'));
    }
    
    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->is_approved = true;
        $review->save();
        
        return back()->with('success', 'Отзыв одобрен');
    }
    
    public function deleteReview($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        
        return back()->with('success', 'Отзыв удален');
    }
    
   
    public function settings()
    {
        $settings = [];
        $settingsList = Setting::all();
        foreach ($settingsList as $setting) {
            $settings[$setting->key_name] = $setting->value;
        }
        
        return view('admin.settings', compact('settings'));
    }
    
    public function settingsUpdate(Request $request)
    {
        $keys = ['phone', 'email', 'address', 'work_hours'];
        
        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key_name' => $key],
                ['value' => $request->input($key)]
            );
        }
        
        return back()->with('success', 'Настройки сохранены');
    }
    
   
    public function statistics()
    {
        $salesByMonth = Order::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('SUM(total_amount) as total'),
            DB::raw('COUNT(*) as count')
        )->where('status', 'completed')->groupBy('month')->orderBy('month', 'desc')->get();
        
        $popularProducts = OrderItem::select(
            'product_id',
            DB::raw('SUM(quantity) as total_sold')
        )->with('product')->groupBy('product_id')->orderBy('total_sold', 'desc')->limit(5)->get();
        
        $userActivity = User::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count')
        )->groupBy('month')->orderBy('month', 'desc')->get();
        
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        
        $ordersByStatus = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();
        
        return view('admin.statistics', compact(
            'salesByMonth', 'popularProducts', 'userActivity', 
            'totalUsers', 'totalOrders', 'totalRevenue', 'ordersByStatus'
        ));
    }
}