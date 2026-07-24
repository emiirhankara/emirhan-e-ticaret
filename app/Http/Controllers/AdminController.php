<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Message;
use App\Models\JobApplication;
use App\Models\Rating;
use App\Models\Partner;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function generateRandomUsers()
{
    for ($i = 0; $i < 20; $i++) {
        User::create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password123'), // Sabit bir şifre
            'role' => 'user', // Rastgele kullanıcılar admin olmasın
        ]);
    }

    return back()->with('success', '20 adet rastgele kullanıcı başarıyla eklendi!');
}
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        $products = Product::orderBy('created_at', 'desc')->get();
        $messages = Message::orderBy('created_at', 'desc')->get();
        $ratings = Rating::with(['user', 'product'])->orderBy('created_at', 'desc')->get();
        $partners = Partner::orderBy('created_at', 'desc')->get(); 
        $featuredProducts = Product::withAvg('ratings', 'stars')
            ->withCount('ratings')
            ->orderByDesc('ratings_avg_stars')
            ->orderByDesc('ratings_count')
            ->take(6)
            ->get();
        
        $categories = Category::with(['children.pages', 'pages'])->orderBy('created_at', 'desc')->get();
        $orders = \App\Models\Order::with(['user', 'items'])->orderBy('created_at', 'desc')->get();
        $applications = JobApplication::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('users', 'products', 'messages', 'ratings', 'partners', 'categories', 'orders', 'applications', 'featuredProducts'));
    }

    
    public function usersStatus()
    {
        $users = User::orderBy('created_at', 'desc')->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at->format('d.m.Y H:i'),
                'is_on_homepage' => $user->is_on_homepage,
            ];
        });

        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Update user details (Name, Email, Role).
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'role' => ['required', 'string', 'in:admin,user'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'Kullanıcı başarıyla güncellendi.');
    }



    public function seedDemoProductsAndCategories()
    {
        Product::query()->delete();
        Category::where('type', 'products')->delete();

        $demoStructure = [
            'Teknoloji' => [
                'Telefon' => [
                    ['name' => 'Aurora Phone X', 'price' => 28999, 'description' => 'Yüksek performanslı premium telefon.', 'width' => 7, 'height' => 15],
                    ['name' => 'Nova Lite 5G', 'price' => 18999, 'description' => 'Hafif ve güçlü 5G deneyimi.', 'width' => 7, 'height' => 15],
                ],
                'Laptop' => [
                    ['name' => 'Velora Pro 14', 'price' => 34999, 'description' => 'İş ve üretkenlik için tasarlandı.', 'width' => 32, 'height' => 21],
                    ['name' => 'Lumen Book 15', 'price' => 26999, 'description' => 'Şık tasarım ve güçlü performans.', 'width' => 35, 'height' => 22],
                ],
                'Akıllı Saat' => [
                    ['name' => 'Pulse Smart Watch', 'price' => 7999, 'description' => 'Fitness ve akıllı yaşam desteği.', 'width' => 4, 'height' => 4],
                    ['name' => 'Orbit Time X', 'price' => 9499, 'description' => 'Günlük kullanım ve spor için ideal.', 'width' => 4, 'height' => 4],
                ],
            ],
            'Ev' => [
                'Mutfak' => [
                    ['name' => 'Maison Cook Set', 'price' => 6499, 'description' => 'Modern mutfak seti.', 'width' => 30, 'height' => 40],
                    ['name' => 'Glow Espresso Maker', 'price' => 7999, 'description' => 'Şık espresso makinesi.', 'width' => 18, 'height' => 28],
                ],
                'Aydınlatma' => [
                    ['name' => 'Luna Lamp', 'price' => 5499, 'description' => 'Yumuşak ve estetik aydınlatma.', 'width' => 20, 'height' => 20],
                    ['name' => 'Halo Ceiling Light', 'price' => 8999, 'description' => 'Minimal aydınlatma çözümü.', 'width' => 25, 'height' => 25],
                ],
                'Dekor' => [
                    ['name' => 'Stone Decor Vase', 'price' => 3999, 'description' => 'Zengin dokulu dekor vazo.', 'width' => 15, 'height' => 35],
                    ['name' => 'Prism Wall Art', 'price' => 6299, 'description' => 'Sanatsal duvar dekorasyonu.', 'width' => 40, 'height' => 60],
                ],
            ],
            'Moda' => [
                'Erkek' => [
                    ['name' => 'Apex Coat', 'price' => 12999, 'description' => 'Şık günlük erkek kabanı.', 'width' => 60, 'height' => 90],
                    ['name' => 'Metro Shirt', 'price' => 4999, 'description' => 'Premium pamuklu erkek gömleği.', 'width' => 45, 'height' => 70],
                ],
                'Kadın' => [
                    ['name' => 'Velvet Dress', 'price' => 15499, 'description' => 'Akşamüstü şıklığı.', 'width' => 45, 'height' => 70],
                    ['name' => 'Sculpt Bag', 'price' => 8999, 'description' => 'Modern günlük çanta.', 'width' => 30, 'height' => 40],
                ],
                'Aksesuar' => [
                    ['name' => 'Orbit Watch', 'price' => 7499, 'description' => 'Minimal akıllı saat.', 'width' => 4, 'height' => 4],
                    ['name' => 'Lace Scarf', 'price' => 3499, 'description' => 'İpek dokulu şal.', 'width' => 60, 'height' => 60],
                ],
            ],
            'Spor' => [
                'Fitness' => [
                    ['name' => 'Flex Band Kit', 'price' => 2999, 'description' => 'Evde antrenman seti.', 'width' => 20, 'height' => 20],
                    ['name' => 'Pulse Yoga Mat', 'price' => 2599, 'description' => 'Non-slip yoga mat.', 'width' => 180, 'height' => 60],
                ],
                'Outdoor' => [
                    ['name' => 'Summit Backpack', 'price' => 5999, 'description' => 'Outdoor seyahat sırt çantası.', 'width' => 35, 'height' => 55],
                    ['name' => 'Trail Bottle', 'price' => 1999, 'description' => 'Yolculuk için dayanıklı şişe.', 'width' => 8, 'height' => 25],
                ],
                'Yürüyüş' => [
                    ['name' => 'Glide Runner', 'price' => 8499, 'description' => 'Konforlu koşu ayakkabısı.', 'width' => 28, 'height' => 10],
                    ['name' => 'Summit Socks', 'price' => 1499, 'description' => 'Yüksek performanslı çorap seti.', 'width' => 20, 'height' => 8],
                    
                ],
                'camping' =>[
                    ['name' => 'araç çadır seti', 'price'=> 20000, 'description' => 'kamp için ideal her araca uygun çadır seti','width' => 20, 'height' => 15],
                    ['name' => 'kamp sandalyesi', 'price'=> 50000, 'description' => 'katlanabilir kamp sandalyesi','width' => 20, 'height' => 10],

                           ]    
        ]
        ];

        foreach ($demoStructure as $parentName => $subcategories) {
            $parent = Category::create([
                'name' => $parentName,
                'type' => 'products',
            ]);

            foreach ($subcategories as $subcategoryName => $products) {
                $child = Category::create([
                    'name' => $subcategoryName,
                    'parent_id' => $parent->id,
                    'type' => 'products',
                ]);

                foreach ($products as $productData) {
                    Product::create([
                        'name' => $productData['name'],
                        'description' => $productData['description'],
                        'width' => $productData['width'] ?? null,
                        'height' => $productData['height'] ?? null,
                        'price' => $productData['price'],
                        'category' => $parentName,
                        'subcategory' => $subcategoryName,
                        'is_campaign' => true,
                        'discount_rate' => 15,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Demo ürünler ve alt kategoriler başarıyla yüklendi.');
    }

    /**
     * Add a new product with image, category, and campaign settings.
     */
    public function addProduct(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'width' => ['nullable', 'integer', 'min:1'],
            'height' => ['nullable', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:255'],
            'subcategory' => ['nullable', 'string', 'max:255'],
            'is_campaign' => ['nullable'],
            'discount_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Store directly in public/uploads/products
            $destinationPath = public_path('uploads/products');
            
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            
            $image->move($destinationPath, $filename);
            $imagePath = 'uploads/products/' . $filename;
        }

        $isCampaign = $request->has('is_campaign');
        $discountRate = $isCampaign ? intval($request->discount_rate) : 0;

        $features = $request->input('features', []);
        $customKeys = $request->input('features_custom_keys', []);
        $customValues = $request->input('features_custom_values', []);
        
        if (is_array($customKeys)) {
            foreach ($customKeys as $index => $key) {
                if (!empty($key) && isset($customValues[$index]) && !empty($customValues[$index])) {
                    $features[$key] = $customValues[$index];
                }
            }
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'width' => $request->width,
            'height' => $request->height,
            'price' => $request->price,
            'image_path' => $imagePath,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'is_campaign' => $isCampaign,
            'discount_rate' => $discountRate,
            'features' => empty($features) ? null : $features,
        ]);

        return redirect()->back()->with('success', 'Ürün başarıyla eklendi.');
    }

    /**
     * Delete a product and its physical image file.
     */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image_path) {
            $fullPath = public_path($product->image_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $product->delete();

        return redirect()->back()->with('success', 'Ürün başarıyla silindi.');
    }

    /**
     * Delete a contact form message.
     */
    public function deleteMessage($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->back()->with('success', 'Mesaj başarıyla silindi.');
    }

    /**
     * Update a contact form message.
     */
    public function updateMessage(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $message = Message::findOrFail($id);
        $message->update([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Mesaj başarıyla güncellendi.');
    }

    /**
     * Delete a job application.
     */
    public function deleteApplication($id)
    {
        $application = JobApplication::findOrFail($id);
        if ($application->cv_path && File::exists(public_path($application->cv_path))) {
            File::delete(public_path($application->cv_path));
        }
        $application->delete();

        return redirect()->back()->with('success', 'İş başvurusu başarıyla silindi.');
    }

    /**
     * Update a job application.
     */
    public function updateApplication(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'message' => ['nullable', 'string'],
        ]);

        $application = JobApplication::findOrFail($id);
        $application->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'İş başvurusu başarıyla güncellendi.');
    }

    /**
     * Add a category/subcategory.
     */
    public function addCategory(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'type' => ['required', 'string', 'in:products,about,partners'],
        ]);

        // If parent_id provided, ensure parent's type matches
        if ($request->parent_id) {
            $parent = \App\Models\Category::find($request->parent_id);
            if ($parent && $parent->type !== $request->type) {
                return redirect()->back()->with('error', 'Üst kategori türü ile seçilen tür eşleşmiyor.');
            }
        }

        \App\Models\Category::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id ?: null,
            'type' => $request->type,
        ]);

        return redirect()->back()->with('success', 'Kategori başarıyla eklendi.');
    }

    /**
     * Delete a category.
     */
    public function deleteCategory($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategori başarıyla silindi.');
    }

    /**
     * Update a category.
     */
    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'parent_id'    => ['nullable', 'exists:categories,id'],
            'type'         => ['required', 'string', 'in:products,about,partners'],
            'page_content' => ['nullable', 'string'],
            'page_id'      => ['nullable', 'exists:pages,id'],
        ]);

        $category = \App\Models\Category::findOrFail($id);

        // Prevent setting parent to itself
        if ($request->parent_id && (int)$request->parent_id === (int)$id) {
            return redirect()->back()->with('error', 'Bir kategori kendi üst kategorisi olamaz.');
        }

        // If parent_id provided, ensure its type matches
        if ($request->parent_id) {
            $parent = \App\Models\Category::find($request->parent_id);
            if ($parent && $parent->type !== $request->type) {
                return redirect()->back()->with('error', 'Üst kategori türü ile seçilen tür eşleşmiyor.');
            }
        }

        $category->update([
            'name'      => $request->name,
            'parent_id' => $request->parent_id ?: null,
            'type'      => $request->type,
        ]);

        // Eğer about kategorisi ise ve page_content gönderildiyse bağlı sayfayı güncelle
        if ($request->type === 'about' && $request->filled('page_content')) {
            if ($request->filled('page_id')) {
                $page = \App\Models\Page::find($request->page_id);
                if ($page) {
                    $page->update(['content' => $request->page_content]);
                }
            } else {
                // Bu kategoriye bağlı ilk sayfayı güncelle
                $page = \App\Models\Page::where('category_id', $id)->first();
                if ($page) {
                    $page->update(['content' => $request->page_content]);
                }
            }
        }

        return redirect()->back()->with('success', 'Kategori başarıyla güncellendi.');
    }

    /**
     * Toggle payment status of an order.
     */
    public function togglePaymentStatus($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->payment_status = $order->payment_status === 'paid' ? 'unpaid' : 'paid';
        $order->save();

        return redirect()->back()->with('success', 'Ödeme durumu başarıyla güncellendi.');
    }

    /**
     * Delete an order.
     */
    public function deleteOrder($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->delete();

        return redirect()->back()->with('success', 'Sipariş başarıyla silindi.');
    }

    /**
     * Delete a user.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Kendi hesabınızı silemezsiniz.');
        }
        $user->delete();
        return redirect()->back()->with('success', 'Kullanıcı başarıyla silindi.');
    }

    /**
     * Bulk delete users.
     */
    public function bulkDeleteUsers(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            // Do not allow deleting self
            $ids = array_filter($ids, fn($id) => (int)$id !== (int)Auth::id());
            User::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Seçilen kullanıcılar başarıyla silindi.');
        }
        return redirect()->back()->with('error', 'Lütfen silmek için kullanıcı seçin.');
    }

    /**
     * Bulk delete orders.
     */
    public function bulkDeleteOrders(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            \App\Models\Order::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Seçilen siparişler başarıyla silindi.');
        }
        return redirect()->back()->with('error', 'Lütfen silmek için sipariş seçin.');
    }

    /**
     * Bulk delete products.
     */
    public function bulkDeleteProducts(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            $products = Product::whereIn('id', $ids)->get();
            foreach ($products as $product) {
                if ($product->image_path) {
                    $fullPath = public_path($product->image_path);
                    if (File::exists($fullPath)) {
                        File::delete($fullPath);
                    }
                }
            }
            Product::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Seçilen ürünler başarıyla silindi.');
        }
        return redirect()->back()->with('error', 'Lütfen silmek için ürün seçin.');
    }

    /**
     * Bulk delete messages.
     */
    public function bulkDeleteMessages(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Message::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Seçilen mesajlar başarıyla silindi.');
        }
        return redirect()->back()->with('error', 'Lütfen silmek için mesaj seçin.');
    }

    /**
     * Bulk delete job applications.
     */
    public function bulkDeleteApplications(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            $applications = JobApplication::whereIn('id', $ids)->get();
            foreach ($applications as $application) {
                if ($application->cv_path && File::exists(public_path($application->cv_path))) {
                    File::delete(public_path($application->cv_path));
                }
            }
            JobApplication::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Seçilen başvurular başarıyla silindi.');
        }
        return redirect()->back()->with('error', 'Lütfen silmek için başvuru seçin.');
    }

    /**
     * Update settings.
     */
    public function updateSettings(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }
        return redirect()->back()->with('success', 'İletişim ayarları başarıyla güncellendi.');
    }

    /**
     * Add a custom page.
     */
    public function addPage(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        \App\Models\Page::create([
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title) . '-' . rand(100, 999),
            'content' => $request->content,
            'category_id' => $request->category_id ?: null,
        ]);

        return redirect()->back()->with('success', 'Sayfa başarıyla eklendi.');
    }

    /**
     * Delete a custom page.
     */
    public function deletePage($id)
    {
        $page = \App\Models\Page::findOrFail($id);
        $page->delete();
        return redirect()->back()->with('success', 'Sayfa başarıyla silindi.');
    }

    /**
     * Update an existing custom page.
     */
    public function updatePage(Request $request, $id)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $page = \App\Models\Page::findOrFail($id);

        $page->update([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id ?: null,
        ]);

        return redirect()->back()->with('success', 'Sayfa başarıyla güncellendi.');
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->update(['status' => $request->input('status')]);
        return redirect()->back()->with('success', 'Sipariş durumu güncellendi.');
    }
}