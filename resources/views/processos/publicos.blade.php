@extends('layouts.main_layout', [
    'titulo' => 'Processos Públicos',
])

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-bold text-emerald-700 uppercase">Processos Públicos</h3>
        </div>

        <table class="w-full border-collapse">
            <thead class="bg-slate-100">
                <tr class="text-left text-sm text-emerald-700">
                    <th class="p-4">Número SEI</th>
                    <th class="p-4">Relator</th>
                    <th class="p-4">Etapa Atual</th>
                    <th class="p-4">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                @forelse($processos as $processo)
                    <tr>
                        <td class="p-4 font-medium text-emerald-900">{{ $processo->numero_sei }}</td>
                        <td class="p-4">{{ $processo->relator?->nome ?? '-' }}</td>
                        <td class="p-4">{{ $processo->etapa_atual?->tipo_display ?? 'Sem etapa' }}</td>
                        <td class="p-4">
                            <button type="button" data-abrir-detalhe="#detalhe-pub-{{ $loop->index }}"
                                class="text-white bg-green-700 hover:bg-green-800 px-4 py-1 rounded-xl font-bold transition-colors">
                                Detalhes
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-4 text-slate-500" colspan="4">Nenhum processo público.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @foreach($processos as $processo)
        <div id="detalhe-pub-{{ $loop->index }}" class="detalhe-overlay hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-3xl w-full max-h-[85vh] overflow-y-auto p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
                    <div class="min-w-0 flex-1">
                        <h2 class="font-bold text-emerald-900 text-2xl">Processo SEI {{ $processo->numero_sei }}</h2>
                        <p class="text-sm text-slate-600 mt-1">
                            <span class="font-bold text-emerald-900">Relator:</span>
                            {{ $processo->relator?->nome ?? 'Não designado' }}
                            ·
                            <span class="font-bold text-emerald-900">Etapa atual:</span>
                            {{ $processo->etapa_atual ? ($processo->etapa_atual->tipo_display . ' (' . $processo->etapa_atual->status_display . ')') : 'Sem etapa' }}
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @include('processos.partials.acoes-download', [
                                'processo' => $processo,
                                'compacto' => true,
                            ])
                        </div>
                    </div>
                    <button type="button" data-fechar-detalhe
                        class="text-slate-400 hover:text-slate-700 text-xl font-bold leading-none rounded-xl">X</button>
                </div>

                @include('processos.partials.detalhe-abas', [
                    'uid' => 'pub-' . $loop->index,
                    'processo' => $processo,
                    'documentosPorEtapa' => $documentosPorEtapa,
                    'rodadas' => $rodadasPorProcesso->get($processo->numero_sei, collect()),
                    'somenteLeitura' => true,
                ])
            </div>
        </div>
    @endforeach
@endsection
