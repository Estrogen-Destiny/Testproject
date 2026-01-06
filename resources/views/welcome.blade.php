<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uptime Monitor Pro | Dark Mode</title>
    <meta http-equiv="refresh" content="300">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0b1120] text-slate-100 antialiased">

    <div class="max-w-5xl mx-auto py-12 px-6">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-2 h-2 bg-blue-500 rounded-full shadow-[0_0_8px_rgba(59,130,246,0.6)]"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-400">Systeem Status</span>
                </div>
                <h1 class="text-4xl font-black tracking-tight text-white">Uptime<span class="text-blue-500">Monitor.</span></h1>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('recheckAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="group bg-slate-800 border border-slate-700 hover:border-blue-500 text-slate-300 hover:text-white px-5 py-2.5 rounded-xl shadow-lg flex items-center gap-2 transition-all active:scale-95">
                        <i class="fa-solid fa-arrows-rotate group-hover:rotate-180 transition-transform duration-500"></i>
                        <span class="font-semibold text-sm">Forceer Refresh</span>
                    </button>
                </form>
            </div>
        </div>

        @if(session('status'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-2xl mb-8 flex items-center gap-3 animate-pulse">
                <i class="fa-solid fa-circle-check"></i>
                <span class="text-sm font-medium">{{ session('status') }}</span>
            </div>
        @endif

        <div class="bg-slate-900/50 p-8 rounded-[2rem] shadow-2xl border border-slate-800 mb-12 backdrop-blur-sm">
            <h2 class="text-base font-bold text-white mb-6 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-blue-500"></i> Nieuwe Site Toevoegen
            </h2>
            <form action="{{ route('store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                @csrf
                <div class="md:col-span-4">
                    <input type="text" name="name" placeholder="Naam (bijv. Dashboard)" class="w-full bg-slate-800 border border-slate-700 rounded-2xl p-4 text-white focus:ring-4 focus:ring-blue-900/30 focus:border-blue-500 outline-none transition-all placeholder:text-slate-500" required>
                </div>
                <div class="md:col-span-6">
                    <input type="url" name="url" placeholder="https://jouw-link.nl" class="w-full bg-slate-800 border border-slate-700 rounded-2xl p-4 text-white focus:ring-4 focus:ring-blue-900/30 focus:border-blue-500 outline-none transition-all placeholder:text-slate-500" required>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full h-full bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-2xl shadow-lg shadow-blue-900/20 transition-all active:scale-95 flex items-center justify-center">
                        Toevoegen
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($sites as $site)
                <div class="bg-slate-900/40 p-6 rounded-[1.5rem] shadow-xl border border-slate-800 hover:border-blue-500/50 transition-all flex flex-col justify-between group relative overflow-hidden backdrop-blur-sm">

                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <div class="w-12 h-12 rounded-2xl {{ $site->is_online ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400' }} flex items-center justify-center text-xl font-bold border border-current/20">
                                    <i class="fa-solid {{ $site->is_online ? 'fa-server' : 'fa-triangle-exclamation' }}"></i>
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-[#0b1120] {{ $site->is_online ? 'bg-emerald-500 shadow-[0_0_8px_#10b981]' : 'bg-rose-500 shadow-[0_0_8px_#f43f5e]' }}"></div>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-lg leading-tight">{{ $site->name }}</h3>
                                <p class="text-sm text-slate-500 truncate max-w-[180px]">{{ str_replace(['https://', 'http://'], '', $site->url) }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col items-end">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $site->is_online ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }} border border-current/10">
                                {{ $site->is_online ? 'Online' : 'Offline' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-800 relative z-10">
                        <div class="flex gap-4">
                             <div class="text-left">
                                <p class="text-[10px] uppercase font-bold text-slate-500 leading-none mb-1">Laatste Check</p>
                                <p class="text-xs font-semibold text-slate-300">{{ $site->last_checked_at ? $site->last_checked_at->diffForHumans() : 'Nooit' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ $site->url }}" target="_blank" class="p-2 text-slate-500 hover:text-blue-400 transition-colors">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                            <form action="{{ route('destroy', $site->id) }}" method="POST" onsubmit="return confirm('Verwijderen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-700 hover:text-rose-500 transition-colors">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-blue-500/5 rounded-full opacity-50 group-hover:bg-blue-500/10 transition-colors"></div>
                </div>
            @empty
                <div class="col-span-full text-center py-24 bg-slate-900/20 rounded-[2rem] border-2 border-dashed border-slate-800">
                    <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-slate-600">
                        <i class="fa-solid fa-globe text-2xl"></i>
                    </div>
                    <h3 class="text-slate-400 font-medium text-lg text-center">Nog geen monitors actief</h3>
                </div>
            @endforelse
        </div>

        <footer class="mt-20 text-center">
            <p class="text-slate-600 text-[10px] font-bold uppercase tracking-[0.3em]">Status: Live | Auto-refresh actief</p>
        </footer>
    </div>

</body>
</html>
