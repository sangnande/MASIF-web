<x-filament-panels::page>
    <div class="masif-attendance-page">
        <div class="masif-attendance-intro">
            <div>
                <p class="masif-attendance-eyebrow">REKAP KEHADIRAN</p>
                <h2>Absensi Saya</h2>
                <p>Riwayat kehadiran dan ketidakhadiran akun ini pada setiap sesi.</p>
            </div>
            <div class="masif-attendance-profile">
                <span>Anggota</span>
                <strong>{{ $anggota?->nama ?? auth()->user()?->name }}</strong>
                <small>{{ $anggota?->nim ?? '-' }}</small>
            </div>
        </div>

        <div class="masif-attendance-summary">
            <div class="masif-attendance-card masif-attendance-card-hadir">
                <span class="masif-attendance-label">Total Hadir</span>
                <strong class="masif-attendance-value">{{ $total_hadir }}</strong>
                <small>Kehadiran tercatat</small>
            </div>
            <div class="masif-attendance-card masif-attendance-card-tidak-hadir">
                <span class="masif-attendance-label">Total Tidak Hadir</span>
                <strong class="masif-attendance-value">{{ $total_tidak_hadir }}</strong>
                <small>Ketiadaan tercatat</small>
            </div>
            <div class="masif-attendance-card masif-attendance-card-sesi">
                <span class="masif-attendance-label">Total Sesi</span>
                <strong class="masif-attendance-value">{{ $total_sesi }}</strong>
                <small>Riwayat absensi</small>
            </div>
        </div>

        <div class="masif-attendance-table-card">
            <div class="masif-attendance-table-header">
                <div>
                    <h3>Riwayat Absensi</h3>
                    <p>Daftar sesi beserta status kehadiran akun ini.</p>
                </div>
                <span class="masif-attendance-count">{{ $total_sesi }} sesi</span>
            </div>

            <div class="masif-attendance-table-wrap">
                <table class="masif-attendance-table">
                    <thead>
                        <tr>
                            <th>Sesi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absensis as $absensi)
                            <tr>
                                <td>
                                    <strong>{{ $absensi->sesi?->nama_sesi ?? '-' }}</strong>
                                </td>
                                <td>{{ $absensi->sesi?->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    @if ($absensi->status_kehadiran === 'hadir')
                                        <span class="masif-attendance-status masif-attendance-status-hadir">Hadir</span>
                                    @else
                                        <span class="masif-attendance-status masif-attendance-status-tidak-hadir">Tidak Hadir</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="masif-attendance-empty">
                                    Belum ada rekap absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
