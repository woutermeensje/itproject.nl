<x-layouts.app :title="'Pagina niet gevonden - '.config('site.name')" :noindex="true">
    <section class="section">
        <div class="container">
            <h1 class="page-title">Deze pagina bestaat niet (meer)</h1>
            <p class="empty blok content-blok">Bekijk <a href="{{ site_url('diensten') }}">alle diensten</a>, <a href="{{ site_url('project-bespreken') }}">bespreek je project</a> of ga naar de <a href="{{ site_url() }}">homepage</a>.</p>
        </div>
    </section>
</x-layouts.app>
