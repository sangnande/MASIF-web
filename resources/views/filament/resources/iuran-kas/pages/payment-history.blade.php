<div class="space-y-4">
    @if ($pembayarans->isEmpty())
        <div class="rounded-lg border border-gray-200 p-4 text-center dark:border-gray-700">
            <p class="text-sm text-gray-500">
                Belum ada riwayat pembayaran untuk tagihan ini.
            </p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b dark:border-gray-700">
                        <th class="px-3 py-3 text-left">Tanggal</th>
                        <th class="px-3 py-3 text-left">Jumlah</th>
                        <th class="px-3 py-3 text-left">Metode</th>
                        <th class="px-3 py-3 text-left">ID Transaksi</th>
                        <th class="px-3 py-3 text-left">Status Transaksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pembayarans as $pembayaran)
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-3 py-3">
                                {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-3 py-3 font-medium">
                                Rp {{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-3 py-3">
                                {{ ucfirst($pembayaran->metode_pembayaran ?? '-') }}
                            </td>

                            <td class="px-3 py-3">
                                {{ $pembayaran->transaksi_keuangan_id ?? '-' }}
                            </td>

                            <td class="px-3 py-3">
                                {{ $pembayaran->transaksiKeuangan?->status ?? 'Tidak tersedia' }}
                            </td>
                        </tr>

                        @if ($pembayaran->keterangan)
                            <tr class="border-b dark:border-gray-700">
                                <td colspan="5" class="px-3 py-2 text-gray-500">
                                    Keterangan: {{ $pembayaran->keterangan }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>