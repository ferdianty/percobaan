<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Artist;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orgId = $user->organization_id;

        if ($user->role === 'super_admin') {
            $stats = [
                'products' => Product::count(),
                'artists'  => Artist::count(),
                'sold'     => Product::where('is_sold', true)->count(),
            ];
            $recentProducts = Product::with('artist.organization')->latest()->take(10)->get();
        } else {
            $stats = [
                'products' => Product::whereHas('artist', fn($q) => $q->where('organization_id', $orgId))->count(),
                'artists'  => Artist::where('organization_id', $orgId)->count(),
                'sold'     => Product::whereHas('artist', fn($q) => $q->where('organization_id', $orgId))->where('is_sold', true)->count(),
            ];
            $recentProducts = Product::with('artist')
                ->whereHas('artist', fn($q) => $q->where('organization_id', $orgId))
                ->latest()->take(10)->get();
        }

        return view('admin.dashboard', compact('stats', 'recentProducts'));
    }
}
