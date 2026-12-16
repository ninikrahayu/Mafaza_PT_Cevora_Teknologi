<x-layouts.admin guest title='Masuk Admin'>
    <div class='flex min-h-screen items-center justify-center bg-brand-linen px-4 py-10 sm:px-6'>
        <div class='w-full max-w-md rounded-[2rem] border border-brand-sand bg-brand-cream p-6 shadow-xl shadow-brand-sand/30 sm:p-10'>
            <a href='{{ route('home') }}' class='inline-flex items-baseline gap-2'>
                <span class='font-display text-2xl font-semibold tracking-[0.16em] text-brand-espresso'>MAFAZA</span>
                <span class='text-[8px] uppercase tracking-[0.28em] text-brand-mocha'>CMS</span>
            </a>

            <h1 class='mt-10 font-display text-4xl font-medium leading-none text-brand-espresso'>Masuk</h1>
            <p class='mt-3 text-sm leading-7 text-brand-mocha'>Gunakan akun administrator untuk mengelola katalog.</p>

            @if (session('status'))
                <div class='mt-6 rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3 text-sm text-brand-espresso' role='status'>
                    {{ session('status') }}
                </div>
            @endif

            <form method='POST' action='{{ route('admin.login.store') }}' class='mt-8 space-y-5'>
                @csrf

                <div>
                    <label for='email' class='text-[9px] uppercase tracking-[0.22em] text-brand-espresso'>Email</label>
                    <input id='email' name='email' type='email' value='{{ old('email') }}' required autofocus autocomplete='username'
                        class='mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3.5 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20'>
                    @error('email')
                        <p class='mt-2 text-xs text-red-700'>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for='password' class='text-[9px] uppercase tracking-[0.22em] text-brand-espresso'>Password</label>
                    <input id='password' name='password' type='password' required autocomplete='current-password'
                        class='mt-2 w-full rounded-2xl border border-brand-sand bg-brand-linen px-4 py-3.5 text-sm text-brand-espresso outline-none transition placeholder:text-brand-mocha/50 focus:border-brand-taupe focus:ring-2 focus:ring-brand-rose/20'>
                    @error('password')
                        <p class='mt-2 text-xs text-red-700'>{{ $message }}</p>
                    @enderror
                </div>

                <label class='flex items-center gap-2 text-[10px] text-brand-mocha'>
                    <input type='checkbox' name='remember' value='1' @checked(old('remember')) class='h-4 w-4 rounded border-brand-sand accent-brand-espresso'>
                    Tetap masuk
                </label>

                <button type='submit' class='flex w-full items-center justify-center gap-3 rounded-full bg-brand-espresso px-6 py-4 text-[10px] uppercase tracking-[0.22em] text-brand-cream transition hover:bg-brand-espresso/90'>
                    Masuk
                    <span aria-hidden='true'>&rarr;</span>
                </button>
            </form>

            <a href='{{ route('home') }}' class='mt-8 inline-flex items-center gap-2 text-[9px] uppercase tracking-[0.18em] text-brand-mocha transition hover:text-brand-espresso'>
                <span aria-hidden='true'>&larr;</span>
                Kembali ke toko
            </a>
        </div>
    </div>
</x-layouts.admin>