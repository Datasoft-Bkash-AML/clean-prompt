<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'accessories');
        $products = $this->loadProducts($category);
        return view('landing.home', compact('category','products'));
    }

    private function loadProducts($category)
    {
        $file = base_path('data/products.json');
        if (!file_exists($file)) {
            return [];
        }
        $all = json_decode(file_get_contents($file), true);
        return array_values(array_filter($all, function ($p) use ($category) {
            return in_array($category, $p['categories']);
        }));
    }
}
