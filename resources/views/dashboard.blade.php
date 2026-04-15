<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">
            {{ __('Painel') }}
        </h2>
        
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white/90 shadow-sm">
                <div class="p-6 text-slate-900">
                    {{ __("Você entrou com sucesso!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
