<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uptime Monitor</title>
    <meta http-equiv="refresh" content="300">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-[#0b0f1a] text-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto py-12 px-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
        <div>
            <p class="text-xs uppercase tracking-widest text-purple-400 font-bold mb-1">
                Systeem status
            </p>
            <h1 class="text-4xl font-black">
                Uptime<span class="text-purple-500">Monitor</span>
            </h1>
        </div>

        <form action="{{ route('recheckAll') }}" method="POST">
            @csrf
            <button class="bg-[#161b2a] hover:bg-purple-600 px-5 py-3 rounded-xl font-semibold transition flex items-center gap-2">
                <i class="fa-solid fa-arrows-rotate"></i>
                Forceer refresh
            </button>
        </form>
    </div>

    @if(session('status'))
        <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-5 py-3 rounded-xl text-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-[#161b2a] border border-white/10 rounded-2xl p-8 mb-12">
        <h2 class="font-bold mb-6 flex items-center gap-2">
            <i class="fa-solid fa-plus text-purple-400"></i>
            Nieuwe site
        </h2>

        <form action="{{ route('store') }}" method="POST" class="grid md:grid-cols-12 gap-4">
            @csrf

            <input
                name="name"
                required
                placeholder="Naam"
                class="md:col-span-4 bg-[#0b0f1a] border border-white/10 rounded-xl p-4 outline-none focus:border-purple-500"
            >

            <input
                name="url"
                type="url"
                required
                placeholder="https://example.com"
                class="md:col-span-6 bg-[#0b0f1a] border border-white/10 rounded-xl p-4 outline-none focus:border-purple-500"
            >

            <button class="md:col-span-2 bg-purple-600 hover:bg-purple-700 rounded-xl font-bold transition">
                Toevoegen
            </button>
        </form>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        @forelse($sites as $site)
            <div class="bg-[#161b2a] border border-white/10 rounded-2xl p-6 flex flex-col justify-between">

                <div class="flex justify-between mb-6">
                    <div>
                        <h3 class="font-bold text-lg">{{ $site->name }}</h3>
                        <p class="text-sm text-gray-400 truncate max-w-xs">
                            {{ str_replace(['https://','http://'], '', $site->url) }}
                        </p>
                    </div>

                    <span
                        class="w-20 h-6 flex items-center justify-center rounded-full text-[10px] font-black uppercase tracking-widest
                        {{ $site->is_online ? 'bg-emerald-500 font-bold' : 'bg-rose-500 font-bold' }}">
                        {{ $site->is_online ? 'Online' : 'Offline' }}
                    </span>

                </div>

                <div class="flex justify-between items-center text-sm text-gray-400">
                    <span>
                        Laatste check:
                        <strong class="text-gray-200">
                            {{ $site->last_checked_at ? $site->last_checked_at->diffForHumans() : 'Nooit' }}
                        </strong>
                    </span>

                    <a href="{{ $site->url }}" target="_blank" class="hover:text-purple-400 transition">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

            </div>
        @empty
            <div class="col-span-full text-center py-24 border border-dashed border-white/10 rounded-2xl text-gray-400">
                Nog geen monitors actief
            </div>
        @endforelse
    </div>

    <footer class="mt-20 text-center text-xs text-gray-500 uppercase tracking-widest">
        Auto-refresh elke 5 minuten
    </footer>

</div>
</body>
</html>
<script>
    setInterval(() => {
        fetch("{{ route('recheckAll') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(() => window.location.reload());
    }, 60000);
</script>
