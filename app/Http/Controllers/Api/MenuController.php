<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Http\Resources\MenuResource;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->integer('per_page', 5);

        $menus = Menu::with('category')
            ->latest()
            ->paginate($perPage);

        return MenuResource::collection($menus);
    }

    public function store(StoreMenuRequest $request): JsonResponse
    {
        $menu = Menu::create($request->validated());
        $menu->load('category');

        return (new MenuResource($menu))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Menu $menu): MenuResource
    {
        $menu->load('category');

        return new MenuResource($menu);
    }

    public function update(UpdateMenuRequest $request, Menu $menu): MenuResource
    {
        $menu->update($request->validated());
        $menu->load('category');

        return new MenuResource($menu);
    }

    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus.',
        ], 200);
    }
}
