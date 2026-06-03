<!-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Log in | {{ config('app.name', 'Laravel') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cyan-50 font-sans text-slate-950 antialiased">
        <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <section class="grid w-full max-w-5xl overflow-hidden rounded-lg border border-cyan-100 bg-white shadow-xl shadow-cyan-950/10 lg:grid-cols-[1fr_440px]">
                <div class="hidden bg-cyan-900 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between">
                    <a href="{{ url('/') }}" class="inline-flex w-fit items-center gap-3 rounded-md text-base font-semibold outline-none transition-colors duration-200 hover:text-cyan-100 focus-visible:ring-2 focus-visible:ring-cyan-200 focus-visible:ring-offset-2 focus-visible:ring-offset-cyan-900">
                        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-cyan-400 text-cyan-950">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                <path d="M5 5.75A2.75 2.75 0 0 1 7.75 3H19v14.25H7.75A2.75 2.75 0 0 0 5 20V5.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M5 20.25A2.75 2.75 0 0 1 7.75 17.5H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M9 7.5h6M9 11h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span>{{ config('app.name', 'Dict Laravel') }}</span>
                    </a>

                    <div class="max-w-md">
                        <p class="text-sm font-medium uppercase tracking-wide text-cyan-200">Dictionary workspace</p>
                        <h1 class="mt-4 text-4xl font-semibold leading-tight">Continue your word learning session.</h1>
                        <p class="mt-5 text-base leading-7 text-cyan-50/85">
                            Sign in to manage vocabulary, review saved terms, and keep your learning history in one place.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-3 text-sm text-cyan-50/85">
                        <div class="rounded-md border border-white/15 bg-white/10 p-4">
                            <p class="text-2xl font-semibold text-white">24</p>
                            <p class="mt-1">saved words</p>
                        </div>
                        <div class="rounded-md border border-white/15 bg-white/10 p-4">
                            <p class="text-2xl font-semibold text-white">8</p>
                            <p class="mt-1">lists</p>
                        </div>
                        <div class="rounded-md border border-white/15 bg-white/10 p-4">
                            <p class="text-2xl font-semibold text-white">5m</p>
                            <p class="mt-1">daily review</p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-8 sm:px-10 sm:py-12">
                    <div class="mb-8 flex items-center justify-between gap-4 lg:hidden">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 rounded-md font-semibold text-cyan-950 outline-none transition-colors duration-200 hover:text-cyan-700 focus-visible:ring-2 focus-visible:ring-cyan-600 focus-visible:ring-offset-2">
                            <span class="flex h-10 w-10 items-center justify-center rounded-md bg-cyan-100 text-cyan-900">
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 5.75A2.75 2.75 0 0 1 7.75 3H19v14.25H7.75A2.75 2.75 0 0 0 5 20V5.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M5 20.25A2.75 2.75 0 0 1 7.75 17.5H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M9 7.5h6M9 11h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span>{{ config('app.name', 'Dict Laravel') }}</span>
                        </a>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-cyan-700">Welcome back</p>
                        <h2 class="mt-2 text-3xl font-semibold text-slate-950">Log in to your account</h2>
                        <p class="mt-3 text-base leading-7 text-slate-600">
                            Use your email and password to access your dashboard.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="mt-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-6 text-emerald-800" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-800">Email address</label>
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                        <path d="M4.75 6.75h14.5v10.5H4.75V6.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="m5.25 7.25 6.75 5 6.75-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    class="block min-h-11 w-full rounded-md border border-slate-300 bg-white py-2.5 pl-11 pr-3 text-base text-slate-950 outline-none transition-colors duration-200 placeholder:text-slate-400 focus:border-cyan-600 focus:ring-2 focus:ring-cyan-600/20"
                                    placeholder="you@example.com"
                                >
                            </div>
                            @error('email')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <label for="password" class="block text-sm font-medium text-slate-800">Password</label>
                                <a href="#" class="rounded-sm text-sm font-medium text-cyan-700 outline-none transition-colors duration-200 hover:text-cyan-900 focus-visible:ring-2 focus-visible:ring-cyan-600 focus-visible:ring-offset-2">
                                    Forgot password?
                                </a>
                            </div>
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                        <path d="M7.75 10.75V8.5a4.25 4.25 0 0 1 8.5 0v2.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <path d="M5.75 10.75h12.5v9H5.75v-9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="M12 14.25v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    class="block min-h-11 w-full rounded-md border border-slate-300 bg-white py-2.5 pl-11 pr-3 text-base text-slate-950 outline-none transition-colors duration-200 placeholder:text-slate-400 focus:border-cyan-600 focus:ring-2 focus:ring-cyan-600/20"
                                    placeholder="Enter your password"
                                >
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="remember" class="flex min-h-11 cursor-pointer items-center gap-3 rounded-md text-sm text-slate-700">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-slate-300 text-cyan-700 focus:ring-2 focus:ring-cyan-600/30"
                            >
                            <span>Remember me on this device</span>
                        </label>

                        <button
                            type="submit"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-emerald-600 px-5 py-3 text-base font-semibold text-white outline-none transition-colors duration-200 hover:bg-emerald-700 focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2 active:bg-emerald-800"
                        >
                            <span>Log in</span>
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h13M13 6.75 18.25 12 13 17.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </form>

                    <p class="mt-8 text-center text-sm text-slate-600">
                        No account yet?
                        <a href="{{ route('register') }}" class="rounded-sm font-semibold text-cyan-700 outline-none transition-colors duration-200 hover:text-cyan-900 focus-visible:ring-2 focus-visible:ring-cyan-600 focus-visible:ring-offset-2">
                            Create one
                        </a>
                    </p>
                </div>
            </section>
        </main>
    </body>
</html> -->
