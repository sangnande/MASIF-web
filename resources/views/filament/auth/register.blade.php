<x-filament-panels::page.simple
    :heading="$this->getHeading()"
    :subheading="$this->getSubheading()"
    class="masif-register-page"
>
    {{ $this->content }}

    <div class="masif-register-footer">
        <span>Sudah punya akun?</span>
        <a href="{{ filament()->getLoginUrl() }}">Masuk</a>
    </div>
</x-filament-panels::page.simple>
