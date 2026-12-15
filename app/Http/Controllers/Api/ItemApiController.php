<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'app'    => 'Oxy Mission AR',
            'data'   => Item::with('category')->get()
        ]);
    }

    public function show($id)
    {
        $item = Item::with('category')->find($id);
        if (!$item) {
            return response()->json(['status' => false, 'message' => 'Marker tidak ditemukan'], 404);
        }
        return response()->json(['status' => true, 'data' => $item]);
    }
}