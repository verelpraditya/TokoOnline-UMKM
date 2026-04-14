@csrf

<div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
    <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="title" class="text-sm font-semibold text-slate-900">Judul banner</label>
            <input id="title" name="title" type="text" value="{{ old('title', $banner->title) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
            @error('title') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="subtitle" class="text-sm font-semibold text-slate-900">Subjudul</label>
            <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $banner->subtitle) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('subtitle') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="link_type" class="text-sm font-semibold text-slate-900">Tipe link</label>
                <select id="link_type" name="link_type" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach (['none' => 'Tanpa link', 'category' => 'Kategori', 'product' => 'Produk', 'url' => 'URL eksternal'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('link_type', $banner->link_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('link_type') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="link_target" class="text-sm font-semibold text-slate-900">Link target</label>
                <input id="link_target" name="link_target" type="text" value="{{ old('link_target', $banner->link_target) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Slug, ID, atau URL sesuai tipe link">
                @error('link_target') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="starts_at" class="text-sm font-semibold text-slate-900">Mulai tampil</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', optional($banner->starts_at)->format('Y-m-d\TH:i')) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                @error('starts_at') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="ends_at" class="text-sm font-semibold text-slate-900">Selesai tampil</label>
                <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', optional($banner->ends_at)->format('Y-m-d\TH:i')) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                @error('ends_at') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="image" class="text-sm font-semibold text-slate-900">Gambar banner</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-2 block w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm text-slate-600">
            @error('image') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

            @if ($banner->image_path)
                <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50">
                    <img src="/{{ $banner->image_path }}" alt="{{ $banner->title }}" class="h-48 w-full object-cover">
                </div>

                <label class="mt-3 flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" @checked(old('remove_image'))>
                    Hapus gambar lama saat simpan
                </label>
            @endif
        </div>

        <div>
            <label for="sort_order" class="text-sm font-semibold text-slate-900">Urutan tampil</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('sort_order') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" @checked(old('is_active', $banner->is_active))>
            Banner aktif
        </label>

        <div class="flex gap-3">
            <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Simpan Banner
            </button>
            <a href="{{ route('admin.banners.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                Batal
            </a>
        </div>
    </div>
</div>
