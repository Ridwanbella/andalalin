<?php

namespace App\Http\Controllers;

use App\Models\KategoriBangkitan;
use Illuminate\Http\JsonResponse;

class KategoriBangkitanController extends Controller
{
    public function children(int $parentId): JsonResponse
    {
        $children = KategoriBangkitan::where('parent_id', $parentId)
            ->orderBy('sort_order')
            ->get(['id', 'nama', 'level', 'keterangan']);

        return response()->json($children);
    }

    public function roots(): JsonResponse
    {
        $roots = KategoriBangkitan::whereNull('parent_id')
            ->orderBy('sort_order')
            ->get(['id', 'nama', 'level', 'keterangan']);

        return response()->json($roots);
    }
}
