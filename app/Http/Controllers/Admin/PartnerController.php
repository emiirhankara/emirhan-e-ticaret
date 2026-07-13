<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{

    public function index()
    {
        return redirect()->route('admin.dashboard');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
        ]);

        Partner::create($request->all());

        return redirect()->back()->with('success', 'Başarıyla eklendi!');
    }

  
    public function destroy(Partner $partner)
    {
        $partner->delete();
        return redirect()->back()->with('success', 'Başarıyla silindi!');
    }

    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        $partner->update($request->all());

        return redirect()->back()->with('success', 'Başarıyla güncellendi!');
    }

    public function updateSortOrder(Request $request)
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $id => $order) {
            Partner::where('id', $id)->update(['sort_order' => (int)$order]);
        }
        return redirect()->back()->with('success', 'Sıralama güncellendi!');
    }
}