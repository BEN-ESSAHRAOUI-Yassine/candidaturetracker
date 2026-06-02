<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="font-mono font-bold text-lg text-text-primary">Mes entretiens</h2>
                <span class="font-mono text-[10px] text-text-dim bg-dark-elevated px-2 py-0.5 rounded border border-dark-border">{{ $entretiens->count() }} entretien(s)</span>
            </div>
        </div>
    </x-slot>

    <div class="flex flex-col lg:flex-row gap-6">
        <div class="lg:w-64 shrink-0">
            <div class="glass rounded-2xl p-5 lg:sticky lg:top-24">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-mono text-xs text-text-muted uppercase tracking-widest">Filtres</h3>
                    @if (request()->has('type') || request()->has('resultat'))
                        <a href="{{ route('entretiens.index') }}" class="font-mono text-[10px] text-neon-orange hover:text-neon-orange/80 transition">Réinitialiser</a>
                    @endif
                </div>
                <form method="GET" action="{{ route('entretiens.index') }}" class="space-y-4">
                    <div>
                        <x-input-label for="type" value="Type" />
                        <select name="type" id="type" class="mt-1.5 block w-full border-dark-border bg-dark-surface text-text-primary focus:border-neon-cyan/50 focus:ring-neon-cyan/30 rounded-lg shadow-sm font-mono text-sm">
                            <option value="">Tous</option>
                            <option value="telephone" {{ request('type') == 'telephone' ? 'selected' : '' }}>Téléphone</option>
                            <option value="technique" {{ request('type') == 'technique' ? 'selected' : '' }}>Technique</option>
                            <option value="rh" {{ request('type') == 'rh' ? 'selected' : '' }}>RH</option>
                            <option value="final" {{ request('type') == 'final' ? 'selected' : '' }}>Final</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="resultat" value="Résultat" />
                        <select name="resultat" id="resultat" class="mt-1.5 block w-full border-dark-border bg-dark-surface text-text-primary focus:border-neon-cyan/50 focus:ring-neon-cyan/30 rounded-lg shadow-sm font-mono text-sm">
                            <option value="">Tous</option>
                            <option value="pending" {{ request('resultat') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="positive" {{ request('resultat') == 'positive' ? 'selected' : '' }}>Positif</option>
                            <option value="negative" {{ request('resultat') == 'negative' ? 'selected' : '' }}>Négatif</option>
                        </select>
                    </div>
                    <x-primary-button class="w-full justify-center">
                        <svg class="w-3.5 h-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filtrer
                    </x-primary-button>
                </form>
            </div>
        </div>

        <div class="flex-1 min-w-0 space-y-3">
            @forelse ($entretiens as $entretien)
                @php
                    $resultatColor = match($entretien->resultat) {
                        'pending' => 'text-yellow-400 border-yellow-400/30',
                        'positive' => 'text-neon-green border-neon-green/30',
                        'negative' => 'text-red-400 border-red-400/30',
                    };
                @endphp
                <div class="glass rounded-2xl border-l-2 border-l-neon-cyan/50 p-5 glass-hover animate-fade-up group"
                     style="animation-delay: {{ $loop->index * 0.04 }}s">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <svg class="w-4 h-4 text-neon-cyan shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <h3 class="font-mono text-base font-semibold text-text-primary group-hover:text-neon-cyan transition-colors">
                                    {{ $entretien->type_label }}
                                </h3>
                                <span class="font-mono text-[10px] text-text-dim bg-dark-elevated px-2 py-0.5 rounded">
                                    #{{ $entretien->id }}
                                </span>
                            </div>
                            <p class="font-mono text-sm text-text-muted mt-1">
                                {{ \Carbon\Carbon::parse($entretien->date_entretien)->format('d/m/Y H:i') }}
                            </p>
                            <p class="font-mono text-xs text-text-dim mt-0.5">
                                {{ $entretien->candidature->entreprise }} — {{ $entretien->candidature->poste }}
                            </p>
                            @if ($entretien->notes_preparation)
                                <p class="font-mono text-[11px] text-text-dim mt-2 line-clamp-2">{{ $entretien->notes_preparation }}</p>
                            @endif
                            <div class="flex items-center gap-2 mt-2">
                                <span class="inline-flex items-center gap-1 font-mono text-[10px] {{ $resultatColor }} border px-1.5 py-0.5 rounded">
                                    {{ $entretien->resultat_label }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <a href="{{ route('candidatures.show', $entretien->candidature) }}"
                               class="inline-flex items-center px-3 py-2 bg-neon-cyan/10 border border-neon-cyan/30 rounded-lg text-xs font-mono text-neon-cyan hover:bg-neon-cyan/20 transition">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Voir
                            </a>
                            @can('update', $entretien)
                                <a href="{{ route('entretiens.edit', $entretien) }}"
                                   class="inline-flex items-center px-3 py-2 bg-dark-surface border border-dark-border rounded-lg text-xs font-mono text-text-muted hover:text-neon-cyan hover:border-neon-cyan/30 transition">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Modifier
                                </a>
                            @endcan
                            @can('delete', $entretien)
                                <form action="{{ route('entretiens.destroy', $entretien) }}" method="POST" onsubmit="return confirm('Supprimer cet entretien ?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-2 bg-dark-surface border border-dark-border rounded-lg text-xs font-mono text-neon-orange hover:bg-neon-orange/5 hover:border-neon-orange/30 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <div class="glass rounded-2xl p-12 text-center animate-fade-up">
                    <svg class="w-16 h-16 mx-auto text-text-dim mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="font-mono text-base font-medium text-text-muted mb-2">Aucun entretien</h3>
                    <p class="font-mono text-xs text-text-dim mb-6">Les entretiens apparaîtront ici une fois ajoutés à une candidature.</p>
                    <a href="{{ route('candidatures.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-neon-cyan/10 border border-neon-cyan/30 rounded-lg font-mono text-xs text-neon-cyan uppercase tracking-wider hover:bg-neon-cyan/20 hover:border-neon-cyan/50 shadow-glow-sm transition">
                        Voir mes candidatures
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
