<x-layouts.admin title='Pengaturan Toko'>
    <div class='space-y-6'>
        <div>
            <p class='text-[9px] uppercase tracking-[0.26em] text-brand-mocha'>Toko</p>
            <h2 class='mt-1 font-display text-3xl text-brand-espresso sm:text-4xl'>Pengaturan toko</h2>
            <p class='mt-2 text-sm text-brand-mocha'>Kosongkan kolom yang belum tersedia.</p>
        </div>

        @if (session('status'))
            <x-admin.alert>{{ session('status') }}</x-admin.alert>
        @endif

        @if ($errors->any())
            <x-admin.alert variant='error'>Periksa kembali isian formulir.</x-admin.alert>
        @endif

        @php
            $inputClass = 'mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20';
            $labelClass = 'text-[9px] uppercase tracking-[0.22em] text-brand-espresso';
            $errorClass = 'mt-2 text-xs text-red-700';
        @endphp

        <form method='POST' action='{{ route('admin.settings.update') }}' class='space-y-6'>
            @csrf
            @method('PUT')

            <div class='grid gap-6 xl:grid-cols-2'>
                <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                    <h3 class='font-display text-2xl text-brand-espresso'>Identitas toko</h3>

                    <div>
                        <label for='store_name' class='{{ $labelClass }}'>Nama toko</label>
                        <input id='store_name' name='store_name' type='text' value='{{ old('store_name', $store?->store_name) }}' required maxlength='150'
                            class='{{ $inputClass }}'>
                        @error('store_name')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for='store_description' class='{{ $labelClass }}'>Deskripsi toko</label>
                        <textarea id='store_description' name='store_description' rows='5' maxlength='2000'
                            class='{{ $inputClass }}'>{{ old('store_description', $store?->store_description) }}</textarea>
                        @error('store_description')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                    <h3 class='font-display text-2xl text-brand-espresso'>Kontak</h3>

                    <div>
                        <label for='whatsapp_number' class='{{ $labelClass }}'>Nomor WhatsApp</label>
                        <input id='whatsapp_number' name='whatsapp_number' type='text' value='{{ old('whatsapp_number', $store?->whatsapp_number) }}' maxlength='30'
                            class='{{ $inputClass }}'>
                        @error('whatsapp_number')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class='grid gap-5 sm:grid-cols-2'>
                        <div>
                            <label for='email' class='{{ $labelClass }}'>Email</label>
                            <input id='email' name='email' type='email' value='{{ old('email', $store?->email) }}' maxlength='150'
                                class='{{ $inputClass }}'>
                            @error('email')
                                <p class='{{ $errorClass }}'>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for='phone' class='{{ $labelClass }}'>Telepon</label>
                            <input id='phone' name='phone' type='text' value='{{ old('phone', $store?->phone) }}' maxlength='30'
                                class='{{ $inputClass }}'>
                            @error('phone')
                                <p class='{{ $errorClass }}'>{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for='address' class='{{ $labelClass }}'>Alamat</label>
                        <textarea id='address' name='address' rows='3' maxlength='500'
                            class='{{ $inputClass }}'>{{ old('address', $store?->address) }}</textarea>
                        @error('address')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <section class='space-y-5 rounded-[2rem] border border-brand-sand bg-brand-cream p-5 sm:p-6'>
                <h3 class='font-display text-2xl text-brand-espresso'>Media sosial</h3>

                <div class='grid gap-5 sm:grid-cols-3'>
                    <div>
                        <label for='instagram' class='{{ $labelClass }}'>Instagram</label>
                        <input id='instagram' name='instagram' type='text' value='{{ old('instagram', $store?->instagram) }}' maxlength='150'
                            class='{{ $inputClass }}'>
                        @error('instagram')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for='facebook' class='{{ $labelClass }}'>Facebook</label>
                        <input id='facebook' name='facebook' type='text' value='{{ old('facebook', $store?->facebook) }}' maxlength='150'
                            class='{{ $inputClass }}'>
                        @error('facebook')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for='tiktok' class='{{ $labelClass }}'>TikTok</label>
                        <input id='tiktok' name='tiktok' type='text' value='{{ old('tiktok', $store?->tiktok) }}' maxlength='150'
                            class='{{ $inputClass }}'>
                        @error('tiktok')
                            <p class='{{ $errorClass }}'>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class='flex flex-wrap items-center gap-3'>
                <button type='submit' class='inline-flex items-center gap-3 rounded-full bg-brand-espresso px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-cream transition hover:bg-brand-espresso/90'>
                    Simpan pengaturan
                    <span aria-hidden='true'>&rarr;</span>
                </button>

                <a href='{{ route('admin.dashboard') }}' class='rounded-full border border-brand-sand px-6 py-3.5 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:border-brand-taupe hover:text-brand-espresso'>
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-layouts.admin>