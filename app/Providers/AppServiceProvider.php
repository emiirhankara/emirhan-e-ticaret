<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        //
    }

   
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $view->with('globalProductCategories', \App\Models\Category::where('type', 'products')->whereNull('parent_id')->with('children')->get());
            $view->with('globalAboutCategories', \App\Models\Category::where('type', 'about')->whereNull('parent_id')->with(['children.pages', 'pages'])->get());
            $view->with('globalPartnerCategories', \App\Models\Category::where('type', 'partners')->whereNull('parent_id')->with('children')->get());
            $view->with('globalAboutPages', \App\Models\Page::whereNull('category_id')->get());
            
            // Ayarları anahtar-değer koleksiyonu halinde hazırla
            $settings = \App\Models\Setting::pluck('value', 'key');
            $view->with('globalSettings', $settings);
        });
    }
}
