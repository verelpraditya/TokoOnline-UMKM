@csrf

<div class="grid gap-6 lg:grid-cols-[1.5fr_0.8fr]">
    <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="name" class="text-sm font-semibold text-slate-900">Nama kategori</label>
            <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
            @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slug" class="text-sm font-semibold text-slate-900">Slug</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="opsional, otomatis jika kosong">
            @error('slug') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="text-sm font-semibold text-slate-900">Deskripsi</label>
            <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Keterangan singkat kategori">{{ old('description', $category->description) }}</textarea>
            @error('description') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="sort_order" class="text-sm font-semibold text-slate-900">Urutan tampil</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('sort_order') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" @checked(old('is_active', $category->is_active))>
            Kategori aktif
        </label>

        <div class="flex gap-3">
            <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Simpan
            </button>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                Batal
            </a>
        </div>
    </div>
</div>
