<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;

class TagApiController extends Controller
{
    public function index(): JsonResponse
    {
        $tags = Tag::orderBy('name')->get(['id', 'name', 'slug']);

        return response()->json(['data' => $tags]);
    }
}
