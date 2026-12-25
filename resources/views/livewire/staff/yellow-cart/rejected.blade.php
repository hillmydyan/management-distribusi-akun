<div>
    <div class="max-w-[1400px] mx-auto px-6 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                    {{ __('Akun Ditolak (Keranjang Kuning)') }}
                </h1>
                <p class="text-sm text-slate-400 mt-1">Daftar akun dengan kategori Keranjang Kuning Ditolak.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-white/[0.04] hover:bg-white/[0.08] ring-1 ring-white/10 text-slate-300 text-sm font-semibold px-4 py-2 rounded-xl transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="flex justify-between items-center px-5 py-4 border-b border-white/[0.06] bg-white/[0.02]">
                <h3 class="text-white font-semibold text-sm">Akun Ditolak</h3>
                <span class="text-slate-400 text-xs font-medium">Total: {{ count($accounts) }} akun</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TANGGAL DITOLAK</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME / EMAIL</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">DIPROSES OLEH</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">CATATAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $account)
                            @php($proc = $account->yellowCartProcesses->first())
                            <tr wire:key="rejected-{{ $account->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white text-sm font-medium">{{ optional($proc?->processed_at)->format('d M Y H:i') ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white text-sm font-medium">{{ $account->tiktok_username ?? '-' }}</div>
                                    <div class="text-slate-400 text-xs font-mono mt-0.5">{{ $account->google_email }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-rose-400 text-sm font-medium">{{ optional($account->region)->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-300 text-sm">{{ optional($proc?->processor)->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 text-xs max-w-xs">{{ $proc?->notes ?: '-' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center">
                                    <p class="text-slate-500 text-sm font-medium">Belum ada akun dengan kategori Keranjang Kuning Ditolak.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

