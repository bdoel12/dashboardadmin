<aside class="w-64 bg-white border-r border-slate-200 flex flex-col transition-all duration-300 z-20 shrink-0">
            <div class="h-16 flex items-center px-6 border-b border-slate-100">
                <div class="flex items-center gap-3 text-koperasi-600">
                    <i class="fa-solid fa-leaf text-2xl"></i>
                    <span class="text-xl font-bold tracking-wide">Kopita</span>
                </div>
            </div>
            
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <a href="<?= BASEURL; ?>/home" class="flex items-center gap-3 px-3 py-2.5 bg-koperasi-50 text-koperasi-600 rounded-lg font-medium transition-colors">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i> Dashboard
                </a>
                <a href="<?= BASEURL; ?>/barang" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 hover:bg-slate-50 hover:text-koperasi-600 rounded-lg font-medium transition-colors">
                    <i class="fa-solid fa-box w-5 text-center"></i> Data Barang
                </a>
                </nav>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <header class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-6 z-10 sticky top-0">
                <div class="flex items-center bg-slate-100 rounded-full px-4 py-2 w-64 md:w-96 border border-transparent focus-within:border-koperasi-300 focus-within:bg-white transition-all">
                    <i class="fa-solid fa-search text-slate-400"></i>
                    <input type="text" placeholder="Cari data..." class="bg-transparent border-none outline-none ml-3 w-full text-sm placeholder-slate-400">
                </div>
                <div class="flex items-center gap-5">
                    <div class="flex items-center gap-3 cursor-pointer group">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=14b8a6&color=fff" class="w-9 h-9 rounded-full">
                        <div class="hidden md:block">
                            <p class="text-sm font-semibold text-slate-700">Administrator</p>
                        </div>
                    </div>
                </div>
            </header>
            
            <div class="flex-1 overflow-y-auto p-6 space-y-6">