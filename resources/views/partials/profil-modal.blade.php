<div x-data="{
        open: @js($errors->hasBag('profil')),
        preview: @js(auth()->user()->foto_url),
        hapus: false,
        pilih(e) {
            const f = e.target.files[0];
            if (f) { this.preview = URL.createObjectURL(f); this.hapus = false; }
        },
        hapusFoto() { this.preview = null; this.hapus = true; this.$refs.file.value = ''; }
     }"
     @buka-profil.window="open = true"
     @keydown.escape.window="open = false"
     x-show="open" x-cloak
     class="fixed inset-0 z-50 grid place-items-center p-4">

    {{-- Latar --}}
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="open = false"
         x-show="open" x-transition.opacity></div>

    {{-- Kotak modal --}}
    <div class="relative w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl"
         x-show="open" x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="translate-y-4 scale-95 opacity-0"
         x-transition:enter-end="translate-y-0 scale-100 opacity-100">

        <div class="px-6 pb-5 pt-6 text-white" style="background:linear-gradient(135deg,#F7B267,#E8833A)">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-extrabold">Edit Profil</h2>
                    <p class="text-sm text-white/85">Perbarui nama, email, dan foto profilmu</p>
                </div>
                <button type="button" @click="open = false"
                        class="grid h-8 w-8 place-items-center rounded-lg bg-white/20 hover:bg-white/30">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="space-y-5 p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="hapus_foto" :value="hapus ? 1 : 0">

            {{-- Foto --}}
            <div class="flex items-center gap-4">
                <div class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-2xl bg-gradient-to-br from-[#FFC98B] to-[#E8833A] text-2xl font-extrabold text-white ring-4 ring-orange-100">
                    <template x-if="preview"><img :src="preview" alt="" class="h-full w-full object-cover"></template>
                    <template x-if="!preview"><span>{{ auth()->user()->inisial }}</span></template>
                </div>
                <div class="space-y-2">
                    <div class="flex flex-wrap gap-2">
                        <label class="cursor-pointer rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-bold text-brand-dark hover:bg-orange-100">
                            <i class="bi bi-camera"></i> Pilih foto
                            <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" class="hidden" x-ref="file" @change="pilih($event)">
                        </label>
                        <button type="button" x-show="preview" @click="hapusFoto()"
                                class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-100">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                    <p class="text-xs text-gray-400">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    @error('foto', 'profil') <p class="text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Nama --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold">Nama lengkap</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/20">
                @error('name', 'profil') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="mb-1.5 block text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/20">
                @error('email', 'profil') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" @click="open = false"
                        class="rounded-xl bg-gray-100 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200">Batal</button>
                <button type="submit"
                        class="rounded-xl px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-300/50 transition hover:-translate-y-0.5"
                        style="background:linear-gradient(135deg,#F2A65A,#E8833A)">
                    <i class="bi bi-check2-circle"></i> Simpan perubahan
                </button>
            </div>
        </form>
    </div>
</div>