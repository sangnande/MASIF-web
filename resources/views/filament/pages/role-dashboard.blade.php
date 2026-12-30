<x-filament-panels::page>
    <div class="masif-role-badge-panel">
        <div>
            <p class="masif-role-badge-eyebrow">ROLE AKTIF</p>
            <h2>Role Akun Anda</h2>
            <p>Semua role aktif yang saat ini dimiliki akun ini.</p>
        </div>

        <div class="masif-role-badges">
            @forelse ($roleBadges as $role)
                <span class="masif-role-badge">{{ $role }}</span>
            @empty
                <span class="masif-role-badge masif-role-badge-empty">Tidak ada role aktif</span>
            @endforelse
        </div>
    </div>

    @foreach ($this->getWidgets() as $widget)
        @livewire($widget)
    @endforeach
</x-filament-panels::page>
