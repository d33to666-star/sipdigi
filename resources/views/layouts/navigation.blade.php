<aside class="fixed left-6 top-6 bottom-6 w-64 bg-gradient-to-b from-blue-900 to-blue-700 flex flex-col shadow-2xl rounded-2xl overflow-hidden z-40">
    <div class="flex items-center justify-center h-20 border-b border-blue-800">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <x-application-logo class="h-10 w-10" />
            <span class="text-white text-xl font-bold tracking-wide">SIPDigi</span>
        </a>
    </div>
    <ul class="space-y-2">
            <li>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/></svg>
                    Dashboard
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('pegawai.index')" :active="request()->routeIs('pegawai.*')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pegawai
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('sppd.create')" :active="request()->routeIs('sppd.create')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2"/><path d="M9 11h6M12 8v6"/></svg>
                    Pengajuan Baru
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('sppd.index')" :active="request()->routeIs('sppd.index')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    Monitoring
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('sppd.kendali')" :active="request()->routeIs('sppd.kendali')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                    Buku Kendali
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('ereport.index')" :active="request()->routeIs('ereport.*')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 2v4M16 2v4M2 10h20"/></svg>
                    Laporan
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('pengaturan.index')" :active="request()->routeIs('pengaturan.*')" class="flex items-center px-6 py-3 rounded-lg transition-all duration-200 text-white hover:bg-blue-800 focus:bg-blue-800">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    Pengaturan
                </x-nav-link>
            </li>
        </ul>
</aside>
