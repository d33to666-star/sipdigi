<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Pagu</div>
                    <div class="text-2xl font-bold">Rp {{ number_format($pagu->sum(),0,',','.') }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Serapan</div>
                    <div class="text-2xl font-bold">Rp {{ number_format($serapan->sum(),0,',','.') }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">SPPD Aktif</div>
                    <div class="text-2xl font-bold">{{ $dinas->count() }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-2">Serapan per Kegiatan</h3>
                <div class="w-full h-80"> <!-- constrain chart height -->
                    <canvas id="chartSerapan" class="w-full h-full"></canvas>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">Daftar SPPD Aktif</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">No ST</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Pegawai</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Tujuan</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Tgl Pergi</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Status</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($dinas as $s)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ $s->no_st }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ optional($s->pegawai)->nama }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ $s->tempat_tujuan }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ $s->tgl_pergi }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ $s->status }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-700">
                                        <a href="{{ route('sppd.edit', $s->id_sppd) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
                                        <a href="{{ route('sppd.export', $s->id_sppd) }}" class="text-green-600 hover:text-green-900">Export</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = {!! json_encode($labels) !!};
        const pagu = {!! json_encode($pagu) !!};
        const serapan = {!! json_encode($serapan) !!};

        const ctx = document.getElementById('chartSerapan').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Pagu', data: pagu, backgroundColor: 'rgba(54,162,235,0.5)' },
                    { label: 'Serapan', data: serapan, backgroundColor: 'rgba(255,99,132,0.5)' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    </script>
    @endpush
</x-app-layout>
