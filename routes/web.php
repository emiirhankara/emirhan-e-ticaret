<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dene\DeneController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\PartnerController; 
use App\Models\Partner; 
use Illuminate\Http\Request;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/heartbeat', [HomeController::class, 'heartbeat'])->name('heartbeat');
Route::post('/heartbeat/offline', [HomeController::class, 'offline'])->name('heartbeat.offline');

Route::get('/urunler', [HomeController::class, 'products'])->name('products.index');

Route::post('/sepet/ekle', [CartController::class, 'add'])->name('cart.add');
Route::post('/sepet/sil', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/sepet/count', [CartController::class, 'getCount'])->name('cart.count');
Route::post('/sepet/temizle', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/sepet/tamamla', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/sepetim', [CartController::class, 'index'])->name('cart.index');
Route::post('/sepet/konum/kaydet', [CartController::class, 'saveKonum'])->name('cart.konum.save')->middleware('auth');
Route::get('/urunler/{id}', [HomeController::class, 'showProduct'])->name('products.show');
Route::get('/siparisler', [CartController::class, 'myOrders'])->name('orders.index')->middleware('auth');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::post('/forgot-password/send-code', [AuthController::class, 'sendResetCode'])->name('password.send-code');
    Route::post('/forgot-password/verify-code', [AuthController::class, 'verifyResetCode'])->name('password.verify-code');
    Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('password.update-password');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


Route::get('/hakkimizda', function (Request $request) {
    $ekip = Partner::where('type', 'ekip')->get();
    $ekosistem = Partner::where('type', 'ekosistem')->get();
    $partnerCategories = \App\Models\Category::where('type', 'partners')->whereNull('parent_id')->with('children')->get();
    $partners = Partner::where('type','ekosistem')->orderBy('sort_order')->get();
    $aboutMembers = \App\Models\AboutMember::orderBy('level')->orderBy('sort_order')->get();

    $selectedCategory = null;
    $selectedSubcategory = null;
    $selectedPages = collect();

    if ($request->filled('subcategory')) {
        $selectedSubcategory = \App\Models\Category::where('type', 'about')->where('slug', $request->query('subcategory'))->first();
        if ($selectedSubcategory) {
            $selectedPages = $selectedSubcategory->pages()->orderBy('created_at')->get();
        }
    } elseif ($request->filled('category')) {
        $selectedCategory = \App\Models\Category::where('type', 'about')->where('slug', $request->query('category'))->first();
        if ($selectedCategory) {
            $selectedPages = $selectedCategory->pages()->orderBy('created_at')->get();
        }
    }

    return view('hakkimizda', compact('ekip', 'ekosistem', 'partnerCategories', 'partners', 'aboutMembers', 'selectedCategory', 'selectedSubcategory', 'selectedPages'));
})->name('about');

Route::get('/iletisim', [DeneController::class, 'iletfonksiyon'])->name('contact.index');
Route::post('/iletisim', [DeneController::class, 'storeMessage'])->name('contact.store');

Route::get('/basvuru', [DeneController::class, 'showApplicationForm'])->name('application.show');
Route::post('/basvuru/gonder', [DeneController::class, 'submitApplication'])->name('application.submit');

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'tr'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');


Route::post('/urunler/{id}/rate', [HomeController::class, 'rateProduct'])->name('products.rate')->middleware('auth');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users-status', [AdminController::class, 'usersStatus'])->name('admin.users-status');
    
    
    Route::post('/admin/users/bulk-delete', [AdminController::class, 'bulkDeleteUsers'])->name('admin.users.bulk-delete');
    Route::post('/admin/users/{id}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
  Route::post('/admin/generate-users', [AdminController::class, 'generateRandomUsers'])->name('admin.generate.users');
    
    Route::post('/admin/products/add', [AdminController::class, 'addProduct'])->name('admin.products.add');
    Route::post('/admin/products/{id}/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::post('/admin/products/bulk-delete', [AdminController::class, 'bulkDeleteProducts'])->name('admin.products.bulk-delete');
    Route::post('/admin/demo/seed', [AdminController::class, 'seedDemoProductsAndCategories'])->name('admin.demo.seed');

    Route::post('/admin/messages/{id}/delete', [AdminController::class, 'deleteMessage'])->name('admin.messages.delete');
    Route::post('/admin/messages/{id}/update', [AdminController::class, 'updateMessage'])->name('admin.messages.update');
    Route::post('/admin/messages/bulk-delete', [AdminController::class, 'bulkDeleteMessages'])->name('admin.messages.bulk-delete');
    Route::post('/admin/applications/{id}/delete', [AdminController::class, 'deleteApplication'])->name('admin.applications.delete');
    Route::post('/admin/applications/{id}/update', [AdminController::class, 'updateApplication'])->name('admin.applications.update');
    Route::post('/admin/applications/bulk-delete', [AdminController::class, 'bulkDeleteApplications'])->name('admin.applications.bulk-delete');

  
    Route::get('/admin/partners', [PartnerController::class, 'index'])->name('admin.partners.index');
    Route::post('/admin/partners', [PartnerController::class, 'store'])->name('admin.partners.store');
    Route::delete('/admin/partners/{partner}', [PartnerController::class, 'destroy'])->name('admin.partners.destroy');

    // Kategori yönetimi rotaları
    Route::post('/admin/categories/add', [AdminController::class, 'addCategory'])->name('admin.categories.add');
    Route::post('/admin/categories/{id}/delete', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    Route::post('/admin/categories/{id}/update', [AdminController::class, 'updateCategory'])->name('admin.categories.update');

    // Ayar yönetimi rotaları
    Route::post('/admin/settings/update', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    // Hakkımızda üyeleri rotaları


    // Sayfa yönetimi rotaları
    Route::post('/admin/pages/add', [AdminController::class, 'addPage'])->name('admin.pages.add');
    Route::post('/admin/pages/{id}/delete', [AdminController::class, 'deletePage'])->name('admin.pages.delete');
    Route::post('/admin/pages/{id}/update', [AdminController::class, 'updatePage'])->name('admin.pages.update');

    // Sipariş yönetimi rotaları
    Route::post('/admin/orders/bulk-delete', [AdminController::class, 'bulkDeleteOrders'])->name('admin.orders.bulk-delete');
    Route::post('/admin/orders/{id}/toggle-payment', [AdminController::class, 'togglePaymentStatus'])->name('admin.orders.toggle-payment');
    Route::post('/admin/orders/{id}/update-status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    Route::post('/admin/orders/{id}/delete', [AdminController::class, 'deleteOrder'])->name('admin.orders.delete');

    // Özel ortaklık rotaları
    Route::post('/admin/partners/sort', [PartnerController::class, 'updateSortOrder'])->name('admin.partners.sort');
    Route::post('/admin/partners/{partner}/update', [PartnerController::class, 'update'])->name('admin.partners.update');
});

// Dynamic Custom Pages Route
Route::get('/sayfa/{slug}', function ($slug) {
    $page = \App\Models\Page::where('slug', $slug)->firstOrFail();
    return view('page', compact('page'));
})->name('pages.show');