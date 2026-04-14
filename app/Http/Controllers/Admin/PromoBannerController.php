<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromoBannerRequest;
use App\Models\PromoBanner;
use App\Services\ProductImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromoBannerController extends Controller
{
    public function __construct(private readonly ProductImageService $imageService)
    {
    }

    public function index(): View
    {
        return view('admin.banners.index', [
            'banners' => PromoBanner::query()->with('creator')->orderBy('sort_order')->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.create', [
            'banner' => new PromoBanner([
                'link_type' => 'none',
                'sort_order' => 0,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(PromoBannerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        PromoBanner::query()->create([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'image_path' => $this->imageService->store($request->file('image'), 'banners'),
            'link_type' => $data['link_type'],
            'link_target' => $data['link_target'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? false,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'created_by_user_id' => $request->user()?->id,
        ]);

        return redirect()->route('admin.banners.index')->with('status', 'Banner berhasil dibuat.');
    }

    public function edit(PromoBanner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(PromoBannerRequest $request, PromoBanner $banner): RedirectResponse
    {
        $data = $request->validated();

        $attributes = [
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'link_type' => $data['link_type'],
            'link_target' => $data['link_target'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? false,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
        ];

        if ($request->boolean('remove_image')) {
            $this->imageService->delete($banner->image_path);
            $attributes['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->imageService->delete($banner->image_path);
            $attributes['image_path'] = $this->imageService->store($request->file('image'), 'banners');
        }

        $banner->update($attributes);

        return redirect()->route('admin.banners.index')->with('status', 'Banner berhasil diperbarui.');
    }
}
