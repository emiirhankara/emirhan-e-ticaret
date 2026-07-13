<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    
    public function index()
    {
        $campaignProducts = Product::where('is_campaign', true)
            ->with('ratings')
            ->orderBy('created_at', 'desc')
            ->get();

        $dbCategories = \App\Models\Category::whereNull('parent_id')->pluck('slug')->toArray();
        $categories = !empty($dbCategories) ? $dbCategories : ['teknoloji', 'giyim', 'aksesuar'];
        $categoryLeaders = collect();

        foreach ($categories as $cat) {
            $leader = Product::where('category', $cat)
                ->withAvg('ratings', 'stars')
                ->withCount('ratings')
                ->orderByDesc('ratings_avg_stars')
                ->orderByDesc('ratings_count')
                ->first();
            
            if ($leader) {
                $categoryLeaders->put($cat, $leader);
            }
        }

        return view('welcome', compact('campaignProducts', 'categoryLeaders'));
    }

    public function products(Request $request)
    {
        $query = Product::with('ratings');
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('subcategory')) {
            $query->where('subcategory', $request->subcategory);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('subcategory', 'like', "%{$search}%");
            });
        }
        
        $products = $query->orderBy('created_at', 'desc')->get();
        return view('products', compact('products'));
    }

    public function showProduct($id)
    {
        $product = Product::with('ratings')->findOrFail($id);

        return view('product', compact('product'));
    }

    public function rateProduct(Request $request, $id)
    {
        $request->validate([
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $product = Product::findOrFail($id);

        Rating::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ],
            [
                'stars' => $request->stars,
            ]
        );

        $product->refresh();
        $avgRating = $product->average_rating;
        $totalRatings = $product->ratings()->count();

        return response()->json([
            'success' => true,
            'message' => 'Değerlendirmeniz başarıyla kaydedildi.',
            'average_rating' => $avgRating,
            'total_ratings' => $totalRatings,
        ]);
    }

    
    public function heartbeat(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $user->homepage_last_seen_at = now();
            $user->save();
            return response()->json(['status' => 'online', 'user' => $user->name]);
        }
        return response()->json(['status' => 'unauthenticated'], 401);
    }

   
    public function offline(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $user->homepage_last_seen_at = null;
            $user->save();
            return response()->json(['status' => 'offline']);
        }
        return response()->json(['status' => 'unauthenticated'], 401);
    }
}
