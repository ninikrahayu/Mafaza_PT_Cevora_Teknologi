<x-layouts.admin guest title="Masuk Admin">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-brand-linen px-4 py-10 sm:px-6">
        <div class="pointer-events-none absolute -left-24 top-10 h-64 w-64 rounded-full bg-brand-rose/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-72 w-72 rounded-full bg-brand-blush blur-3xl"></div>

        <div class="relative grid w-full max-w-4xl overflow-hidden rounded-[2.5rem] border border-brand-sand bg-brand-cream shadow-2xl shadow-brand-sand/60 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="relative hidden min-h-[34rem] overflow-hidden bg-brand-espresso p-10 text-brand-cream lg:flex lg:flex-col lg:justify-between">
                <div class="pointer-events-none absolute -right-20 -top-16 h-56 w-56 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 h-64 w-64 rounded-full bg-brand-rose/20 blur-3xl"></div>

                <a href="{{ route('home') }}" class="relative inline-flex items-baseline gap-2">
                    <span class="font-display text-2xl font-semibold tracking-[0.16em]">MAFAZA</span>
                    <span class="text-[8px] uppercase tracking-[0.28em] text-brand-rose">CMS</span>
                </a>

                <div class="relative">
                    <p class="text-[9px] uppercase tracking-[0.28em] text-brand-rose">Admin Studio</p>
                    <p class="mt-4 max-w-xs font-display text-4xl leading-[0.98]">Kelola koleksi dengan tenang.</p>
                    <p class="mt-5 max-w-xs text-sm leading-7 text-brand-cream/60">Satu ruang untuk produk, varian, banner, dan cerita toko Anda.</p>
                </div>

                <p class="relative text-[9px] uppercase tracking-[0.2em] text-brand-cream/40">Fashion CMS &middot; {{ date('Y') }}</p>
            </div>

            <div class="p-6 sm:p-10 lg:p-12">
                <a href="{{ route('home') }}" class="inline-flex items-baseline gap-2 lg:hidden">
                    <span class="font-display text-2xl font-semibold tracking-[0.16em] text-brand-espresso">MAFAZA</span>
                    <span class="text-[8px] uppercase tracking-[0.28em] text-brand-mocha">CMS</span>
                </a>

                <p class="mt-10 text-[9px] uppercase tracking-[0.28em] text-brand-mocha lg:mt-0">Selamat datang</p>
                <h1 class="mt-3 font-display text-4xl font-medium leading-none text-brand-espresso sm:text-5xl">Masuk ke studio.</h1>
                <p class="mt-4 text-sm leading-7 text-brand-mocha">Gunakan akun administrator untuk melanjutkan pengelolaan katalog.</p>

                <div class="mt-8 space-y-5">
                    <label class="block">
                        <span class="text-[9px] uppercase tracking-[0.22em] text-brand-espresso">Email</span>
                        <input type="email" autocomplete="username" placeholder="admin@mafaza.example" class="mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3.5 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20">
                    </label>

                    <label class="block">
                        <span class="text-[9px] uppercase tracking-[0.22em] text-brand-espresso">Password</span>
                        <input type="password" autocomplete="current-password" placeholder="Masukkan password" class="mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3.5 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20">
                    </label>

                    <div class="flex items-center justify-between gap-4 text-[10px] text-brand-mocha">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="h-4 w-4 rounded border-brand-sand text-brand-espresso accent-brand-espresso">
                            Ingat saya
                        </label>
                        <span class="cursor-not-allowed text-brand-mocha/60">Lupa password?</span>
                    </div>

                    <button type="button" disabled class="flex w-full cursor-not-allowed items-center justify-center gap-3 rounded-full bg-brand-espresso/70 px-6 py-4 text-[10px] uppercase tracking-[0.22em] text-brand-cream">
                        Masuk ke dashboard
                        <span aria-hidden="true">&rarr;</span>
                    </button>

                    <p class="text-center text-[9px] uppercase tracking-[0.16em] text-brand-mocha/60">Autentikasi diaktifkan pada tahap berikutnya</p>
                </div>

                <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-2 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:text-brand-espresso">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke toko
                </a>
            </div>
        </div>
    </div>
</x-layouts.admin>