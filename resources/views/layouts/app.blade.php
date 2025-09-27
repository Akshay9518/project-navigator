<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Project Navigator' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="hidden md:block w-64 bg-white border-r">
            <div class="p-4 font-semibold text-xl">Dashboard</div>
            <nav class="px-2 space-y-1">
                <a href="{{ route('navigator.index') }}"
                    class="block rounded px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('navigator.*') ? 'bg-gray-100 font-medium' : '' }}">
                    🧭 Project Navigator
                </a>
                <a href="{{ route('profile.edit') }}" class="block rounded px-3 py-2 hover:bg-gray-100">Profile</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">@csrf
                    <button class="w-full text-left rounded px-3 py-2 hover:bg-gray-100">Logout</button>
                </form>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1">
            <header class="bg-white border-b">
                <div class="mx-auto max-w-7xl px-4 py-4 flex items-center justify-between">
                    <div class="text-lg font-semibold">{{ $header ?? 'Project Navigator' }}</div>
                    <div class="md:hidden">
                        <a href="{{ route('navigator.index') }}"
                            class="inline-flex items-center rounded-md border px-3 py-2 text-sm">🧭</a>
                    </div>
                </div>
            </header>

            <div class="mx-auto max-w-7xl p-4">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Success Toast --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 2500)" x-show="show" x-transition
            class="fixed bottom-6 right-6 bg-emerald-600 text-white px-4 py-3 rounded-lg shadow-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Error Toast --}}
    @if ($errors->any())
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show" x-transition
            class="fixed bottom-6 right-6 bg-red-600 text-white px-4 py-3 rounded-lg shadow-lg">
            ❌ Please fix the highlighted fields.
        </div>
    @endif
</body>

</html>
