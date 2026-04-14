@php($initialVariants = old('variants', $variantsPayload ?? []))

@csrf

<div class="space-y-6" x-data="productForm(@js($initialVariants))">
    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="category_id" class="text-sm font-semibold text-slate-900">Kategori</label>
                    <select id="category_id" name="category_id" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption->id }}" @selected((string) old('category_id', $product->category_id) === (string) $categoryOption->id)>{{ $categoryOption->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="text-sm font-semibold text-slate-900">Urutan tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @error('sort_order') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="name" class="text-sm font-semibold text-slate-900">Nama produk</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="text-sm font-semibold text-slate-900">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="opsional, otomatis jika kosong">
                @error('slug') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="text-sm font-semibold text-slate-900">Deskripsi</label>
                <textarea id="description" name="description" rows="5" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Deskripsi singkat produk">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Varian produk</h2>
                        <p class="mt-1 text-sm text-slate-500">Setiap produk harus punya minimal satu varian aktif.</p>
                    </div>

                    <button type="button" @click="addVariant()" class="inline-flex items-center rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:text-slate-900">
                        Tambah Varian
                    </button>
                </div>

                @error('variants') <p class="mt-3 text-sm text-rose-600">{{ $message }}</p> @enderror

                <div class="mt-4 space-y-4">
                    <template x-for="(variant, index) in variants" :key="variant.uid">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50/80 p-4">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900" x-text="`Varian #${index + 1}`"></p>
                                    <p class="mt-1 text-xs text-slate-500">Ukuran, kemasan, atau satuan jual.</p>
                                </div>

                                <button type="button" @click="removeVariant(index)" class="text-sm font-semibold text-rose-600 hover:text-rose-700" x-show="variants.length > 1">Hapus</button>
                            </div>

                            <input type="hidden" :name="`variants[${index}][id]`" :value="variant.id">
                            <input type="hidden" :name="`variants[${index}][is_default]`" :value="defaultIndex === index ? 1 : 0">
                            <input type="hidden" :name="`variants[${index}][is_in_stock]`" :value="variant.is_in_stock ? 1 : 0">
                            <input type="hidden" :name="`variants[${index}][is_active]`" :value="variant.is_active ? 1 : 0">

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-slate-800">Label varian</label>
                                    <input type="text" x-model="variant.variant_label" :name="`variants[${index}][variant_label]`" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Contoh: 1 kg atau 500 gr">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-800">SKU</label>
                                    <input type="text" x-model="variant.sku" :name="`variants[${index}][sku]`" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-800">Barcode</label>
                                    <input type="text" x-model="variant.barcode" :name="`variants[${index}][barcode]`" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-800">Urutan varian</label>
                                    <input type="number" min="0" x-model="variant.sort_order" :name="`variants[${index}][sort_order]`" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-800">Harga</label>
                                    <input type="number" min="0" x-model="variant.price_amount" :name="`variants[${index}][price_amount]`" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-800">Harga coret</label>
                                    <input type="number" min="0" x-model="variant.compare_at_amount" :name="`variants[${index}][compare_at_amount]`" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                </div>
                            </div>

                            <div class="mt-4 grid gap-3 md:grid-cols-3">
                                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700">
                                    <input type="radio" name="default_variant_picker" :value="index" x-model="defaultIndex" class="border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    Varian default
                                </label>
                                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700">
                                    <input type="checkbox" x-model="variant.is_in_stock" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    Stok tersedia
                                </label>
                                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700">
                                    <input type="checkbox" x-model="variant.is_active" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    Varian aktif
                                </label>
                            </div>

                            <div class="mt-3 space-y-1 text-sm text-rose-600">
                                @error('variants.*.variant_label') <p>{{ $message }}</p> @enderror
                                @error('variants.*.sku') <p>{{ $message }}</p> @enderror
                                @error('variants.*.barcode') <p>{{ $message }}</p> @enderror
                                @error('variants.*.price_amount') <p>{{ $message }}</p> @enderror
                                @error('variants.*.compare_at_amount') <p>{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <label for="image" class="text-sm font-semibold text-slate-900">Gambar produk</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-2 block w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm text-slate-600">
                @error('image') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

                @if ($product->image_path)
                    <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-slate-50">
                        <img src="/{{ $product->image_path }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    </div>

                    <label class="mt-3 flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" @checked(old('remove_image'))>
                        Hapus gambar lama saat simpan
                    </label>
                @endif
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" @checked(old('is_active', $product->is_active))>
                Produk aktif
            </label>

            <div class="flex gap-3">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                    Batal
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function productForm(initialVariants) {
            const variants = (initialVariants.length ? initialVariants : [{}]).map((variant, index) => ({
                uid: variant.id ?? `new-${index}-${Date.now()}`,
                id: variant.id ?? '',
                variant_label: variant.variant_label ?? '',
                sku: variant.sku ?? '',
                barcode: variant.barcode ?? '',
                price_amount: variant.price_amount ?? '',
                compare_at_amount: variant.compare_at_amount ?? '',
                is_default: Boolean(Number(variant.is_default ?? 0)) || Boolean(variant.is_default),
                is_in_stock: Boolean(Number(variant.is_in_stock ?? 0)) || variant.is_in_stock === true || variant.is_in_stock === '1',
                is_active: Boolean(Number(variant.is_active ?? 0)) || variant.is_active === true || variant.is_active === '1',
                sort_order: variant.sort_order ?? index,
            }));

            let defaultIndex = variants.findIndex((variant) => variant.is_default);

            if (defaultIndex < 0) {
                defaultIndex = 0;
            }

            return {
                variants,
                defaultIndex,
                addVariant() {
                    this.variants.push({
                        uid: `new-${this.variants.length}-${Date.now()}`,
                        id: '',
                        variant_label: '',
                        sku: '',
                        barcode: '',
                        price_amount: '',
                        compare_at_amount: '',
                        is_default: false,
                        is_in_stock: true,
                        is_active: true,
                        sort_order: this.variants.length,
                    });
                },
                removeVariant(index) {
                    if (this.variants.length === 1) {
                        return;
                    }

                    this.variants.splice(index, 1);

                    if (this.defaultIndex === index) {
                        this.defaultIndex = 0;
                    } else if (this.defaultIndex > index) {
                        this.defaultIndex -= 1;
                    }
                },
            };
        }
    </script>
@endpush
