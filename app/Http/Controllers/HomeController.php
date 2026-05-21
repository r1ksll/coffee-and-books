<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Subscriber;
use App\Models\Event;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Http\Request;
use DB;

class HomeController extends Controller
{
    
    public function index()
    {
        $newProducts = Product::where('is_new', true)->where('is_active', true)->take(6)->get();
        $events = Event::where('is_active', true)->where('date', '>=', now())->orderBy('date', 'asc')->take(3)->get();
        

        $reviews = Review::where('is_approved', true)->with('user')->latest()->take(2)->get();
        
        $phone = Setting::where('key_name', 'phone')->first();
        
        return view('home', compact('newProducts', 'events', 'reviews', 'phone'));
    }

 public function subscribe(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:subscribers,email'
    ]);
    
    Subscriber::create([
        'email' => $request->email
    ]);
    
    return back()->with('subscribe_success', 'Вы успешно подписаны на новости!');
}



   
    public function about_us()
    {
        $settings = DB::table('settings')->pluck('value', 'key_name');
        $team = DB::table('team')->get();
        
        return view('about_us', compact('settings', 'team'));
    }

  
    public function events_page()
    {
        $events = DB::table('events')->orderBy('date', 'asc')->get();
        
        return view('events_page', compact('events'));
    }

    
    public function dashboard()
    {
        $orders = DB::table('orders')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('orders'));
    }

   
    public function menu(Request $request)
    {
        $query = Product::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('is_new') && $request->is_new == 'true') {
            $query->where('is_new', true);
        }

        if ($request->filled('price')) {
            if ($request->price == 'low') {
                $query->orderBy('price', 'asc');
            } elseif ($request->price == 'high') {
                $query->orderBy('price', 'desc');
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(8);
        $categories = Category::all();
        
        return view('menu', compact('products', 'categories'));
    }
    
    
    public function productShow($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        
        return view('product-detail', compact('product'));
    }
    

    public function contacts()
    {
        $phone = Setting::where('key_name', 'phone')->first();
        
        return view('contacts', compact('phone'));
    }

   
public function checkoutPage()
{

    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Необходимо авторизоваться');
    }

    $userId = auth()->id();


    $cartItems = \DB::table('carts')
        ->join('products', 'carts.product_id', '=', 'products.id')
        ->where('carts.user_id', $userId)
        ->select('carts.*', 'products.name', 'products.price', 'products.image')
        ->get();


    if ($cartItems->isEmpty()) {
        return redirect('/menu')->with('error', 'Ваша корзина пуста');
    }

    $totalAmount = 0;
    foreach ($cartItems as $item) {
        $totalAmount += $item->price * $item->quantity;
    }

    $user = auth()->user();

    return view('order', compact('cartItems', 'totalAmount', 'user'));
}


public function storeOrder(\Illuminate\Http\Request $request)
{
    $request->validate([
        'delivery_type' => 'required|in:pickup,delivery',
        'phone' => 'required|string|max:20',
        'address' => 'required_if:delivery_type,delivery|nullable|string',
        'comment' => 'nullable|string',
    ]);

    $userId = auth()->id();

    $cartItems = \DB::table('carts')
        ->join('products', 'carts.product_id', '=', 'products.id')
        ->where('carts.user_id', $userId)
        ->select('carts.*', 'products.price')
        ->get();

    if ($cartItems->isEmpty()) {
        return redirect('/menu');
    }

    $totalAmount = 0;
    foreach ($cartItems as $item) {
        $totalAmount += $item->price * $item->quantity;
    }

    
    $orderNumber = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);

    \DB::beginTransaction();
    try {
        
        $orderId = \DB::table('orders')->insertGetId([
            'user_id' => $userId,
            'order_number' => $orderNumber,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'delivery_type' => $request->delivery_type,
            'address' => $request->delivery_type == 'delivery' ? $request->address : 'Самовывоз (Пушкинская, 202)',
            'phone' => $request->phone,
            'comment' => $request->comment,
            'created_at' => now(),
            'updated_at' => now()
        ]);

       
        foreach ($cartItems as $item) {
            \DB::table('order_items')->insert([
                'order_id' => $orderId,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'created_at' => now()
            ]);
        }

    
        \DB::table('carts')->where('user_id', $userId)->delete();

        \DB::commit();

        
        return redirect('/dashboard')->with('success', "Заказ успешно оформлен! Номер заказа: {$orderNumber}");

    } catch (\Exception $e) {
        \DB::rollback();
        return redirect()->back()->with('error', 'Что-то пошло не так при оформлении заказа.');
    }
}


public function cartPage()
{
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Войдите, чтобы пользоваться корзиной');
    }

    $cartItems = \DB::table('carts')
        ->join('products', 'carts.product_id', '=', 'products.id')
        ->where('carts.user_id', auth()->id())
        ->select('carts.*', 'products.name', 'products.price', 'products.image', 'products.slug')
        ->get();

    $totalAmount = 0;
    foreach ($cartItems as $item) {
        $totalAmount += $item->price * $item->quantity;
    }

    return view('cart', compact('cartItems', 'totalAmount'));
}


public function addToCart(\Illuminate\Http\Request $request)
{
    if (!auth()->check()) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    $userId = auth()->id();
    $productId = $request->product_id;

    
    $exists = \DB::table('carts')
        ->where('user_id', $userId)
        ->where('product_id', $productId)
        ->first();

    if ($exists) {
        
        \DB::table('carts')
            ->where('id', $exists->id)
            ->increment('quantity');
    } else {
       
        \DB::table('carts')->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    
    $totalCount = \DB::table('carts')->where('user_id', $userId)->sum('quantity');

    return response()->json(['success' => true, 'cart_count' => $totalCount]);
}


public function removeFromCart($id)
{
    \DB::table('carts')->where('id', $id)->where('user_id', auth()->id())->delete();
    return redirect()->back()->with('success', 'Товар удален из корзины');
}
    
    
    public function reviewsPage()
    {
        $reviews = Review::where('is_approved', true)
            ->with('user')
            ->latest()
            ->paginate(6);
            
        return view('reviews_page', compact('reviews'));
    }

   
    public function storeReview(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        DB::table('reviews')->insert([
            'user_id' => auth()->id(), 
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => 0, 
        ]);

        return redirect()->back()->with('success', 'Спасибо! Отзыв отправлен на модерацию.');
    }
}