<?php

namespace Tests\Unit;

use App\Support\AuditLogPresenter;
use PHPUnit\Framework\TestCase;

class AuditLogPresenterTest extends TestCase
{
    private AuditLogPresenter $presenter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->presenter = new AuditLogPresenter();
    }

    public function test_activity_labels_and_fallback(): void
    {
        $this->assertSame('Membuat Anggaran', $this->presenter->activityLabel('anggaran.created'));
        $this->assertSame('Membatalkan Anggaran', $this->presenter->activityLabel('anggaran.cancelled'));
        $this->assertSame('Membuat Transaksi Keuangan', $this->presenter->activityLabel('transaksi.created'));
        $this->assertSame('Aktivitas Tidak Dikenal', $this->presenter->activityLabel('unknown.action'));
    }

    public function test_snapshot_has_human_labels_rupiah_and_dash(): void
    {
        $formatted = $this->presenter->snapshot([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 125000,
            'keterangan' => null,
        ]);

        $this->assertStringContainsString('Sumber Dana: Dana Kas', $formatted);
        $this->assertStringContainsString('Jumlah Anggaran: Rp 125.000', $formatted);
        $this->assertStringContainsString('Keterangan: -', $formatted);
    }

    public function test_created_before_is_dash_and_context_filters_technical_data(): void
    {
        $this->assertSame(
            '-',
            $this->presenter->snapshot(['jumlah' => 10000], 'anggaran.created', 'before')
        );

        $context = $this->presenter->context([
            'actor_user_id' => 7,
            'entity_type' => 'App\\Models\\Anggaran',
            'entity_id' => 12,
            'alasan_pembatalan' => 'Perubahan rencana',
        ]);

        $this->assertSame('Alasan Pembatalan: Perubahan rencana', $context);
        $this->assertStringNotContainsString('App\\Models', $context);
        $this->assertStringNotContainsString('actor_user_id', $context);
    }

    public function test_database_text_with_html_is_preserved_as_text(): void
    {
        $formatted = $this->presenter->snapshot([
            'keterangan' => '<b>Contoh</b><script>alert(1)</script>',
        ]);

        $this->assertStringContainsString('<b>Contoh</b>', $formatted);
        $this->assertStringContainsString('<script>alert(1)</script>', $formatted);
    }

    public function test_invalid_json_is_safe(): void
    {
        $this->assertSame('-', $this->presenter->snapshot('{invalid'));
        $this->assertSame('-', $this->presenter->context('{invalid'));
    }
}
