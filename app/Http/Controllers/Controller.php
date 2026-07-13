<?php

namespace App\Http\Controllers;

abstract class Controller
{
public function adminIndex()
{
    // Veritabanındaki tüm ürünleri getirerek yönetim ekranında kullanılabilir hale getir
    $products = Product::all(); 
    
    // Toplam ürün sayısını hesaplayarak özet bilgiyi sun
    $totalProducts = $products->count(); 

    // Ürün verilerini yönetim görünümüne aktar
    return view('admin.products', compact('products', 'totalProducts'));
}
}