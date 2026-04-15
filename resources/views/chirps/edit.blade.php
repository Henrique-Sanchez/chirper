<x-app-layout>
    <div class="mx-auto max-w-3xl p-4 sm:p-6 lg:p-8">
        <form method="POST" action="{{ route('chirps.update', $chirp) }}">
            @csrf
            @method('patch')
            
            <textarea
                name="message"
                class="block w-full rounded-2xl border-slate-300 bg-white/90 shadow-sm focus:border-indigo-400 focus:ring-indigo-200"
            >{{ old('message', $chirp->message) }}</textarea>
            
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
            
            <div class="mt-4 space-x-2">
                <x-primary-button>{{ __('Salvar') }}</x-primary-button>
                <a href="{{ route('chirps.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>
</x-app-layout>