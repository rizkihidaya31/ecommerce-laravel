<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\User; use App\Models\History;
class UserController extends Controller
{
   public function index() { $products = Product::all();
return view('pages.user.index', compact('products')); }


public function detail($id) { $product = Product::findOrFail($id);
return view('pages.user.detail', compact('product')); }

public function purchase($productId, $userId) { 
    $product = Product::findOrFail($productId);
    $user = User::findOrFail($userId);
if ($user->point >= $product->price) { 
    $totalPoints = $user->point - $product->price;
$user->update([ 'point' => $totalPoints, ]);
History::create([ 
    'user_id' => $userId, 
    'product_id' => $productId, 
    'total_harga' => $product->price,]);
Alert::success('Berhasil!', 'Produk berhasil dibeli dengan harga ' . $product->price); return redirect()->back(); 
} else { Alert::error('Gagal!', 'Point anda tidak cukup!'); return redirect()->back(); 
}
}

public function history($id) {
     $data = History::with('product') ->where('user_id', $id) ->get();
return view('pages.user.history', compact('data')); }

public function detail_history($id) { 
    $data = History::with(['product'])->findOrFail($id);
return view('pages.user.history-detail', compact('data')); }
}