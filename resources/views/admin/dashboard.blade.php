@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <div class="text-3xl font-bold text-teal-600">{{ $stats['products'] }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Produk</div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <div class="text-3xl font-bold text-teal-600">{{ $stats['artists'] }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Seniman</div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <div class="text-3xl font-bold text-amber-500">{{ $stats['sold'] }}</div>
        <div class="text-sm text-gray-500 mt-1">Karya Terjual</div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b">
        <h2 class="font-bold">Produk Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Seniman</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($recentProducts as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium">{{ $product->title }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $product->category }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $product->artist->name }}</td>
                        <td class="px-6 py-3">{{ $product->formatted_price }}</td>
                        <td class="px-6 py-3">
                            @if($product->is_sold)
                                <span class="bg-red-50 text-red-600 px-2 py-0.5 rounded text-xs">Terjual</span>
                            @else
                                <span class="bg-green-50 text-green-600 px-2 py-0.5 rounded text-xs">Tersedia</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
