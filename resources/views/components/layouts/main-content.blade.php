<x-layouts.app.sidebar :title="$title ?? null">
    <div class="text-sm text-gray-700 p-3 border-b border-gray-200">
       <span> Projeto alterado por Ana nascimento </span>
    </div>
    <flux:main>
        @include('partials.main-content-headings')
        @include('partials.main-content-alerts')
        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>