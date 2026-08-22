@props([
    'type' => 'state',
    'value' => "''",
])
{{-- Selos de situação da frota — porte de components/fl/StatusPill.tsx.
     $value é sempre uma expressão Alpine. `type` escolhe o mapa:
       state   → situação do veículo   (ativo | manutencao | parado | vendido)
       kind    → tipo do veículo       (leve | utilitario | caminhao | onibus)
       order   → ordem de manutenção   (aberta | em-execucao | concluida)
       fine    → multa                 (aberta | paga | recorrida | vencida)
       trip    → viagem                (em-curso | concluida)
       severity→ gravidade da pendência (vencido | critico | atencao) --}}
@switch($type)
    @case('state')
        <x-ui.badge :color="'({ ativo: \'success\', manutencao: \'warning\', parado: \'gray\', vendido: \'error\' })[' . $value . ']'" dot>
            <span x-text="$t('states.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('kind')
        <x-ui.badge color="'gray'"
            :iconExpr="'$q.kindIcon(' . $value . ')'"
            :iconNames="['car', 'van', 'truck', 'bus']">
            <span x-text="$t('kinds.' + ({{ $value }}) + '.name')"></span>
        </x-ui.badge>
        @break

    @case('order')
        <x-ui.badge :color="'({ aberta: \'warning\', \'em-execucao\': \'brand\', concluida: \'success\' })[' . $value . ']'"
            :iconExpr="'({ aberta: \'clock\', \'em-execucao\': \'wrench\', concluida: \'check-circle\' })[' . $value . ']'"
            :iconNames="['clock', 'wrench', 'check-circle']">
            <span x-text="$t('orderStatuses.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('fine')
        <x-ui.badge :color="'({ aberta: \'warning\', paga: \'success\', recorrida: \'brand\', vencida: \'error\' })[' . $value . ']'" dot>
            <span x-text="$t('fineStatuses.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('trip')
        <x-ui.badge :color="'(' . $value . ') === \'em-curso\' ? \'brand\' : \'success\''"
            :iconExpr="'(' . $value . ') === \'em-curso\' ? \'route\' : \'check-circle\''"
            :iconNames="['route', 'check-circle']">
            <span x-text="$t('tripStatuses.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break

    @case('severity')
        <x-ui.badge :color="'$q.severityColor(' . $value . ')'" dot>
            <span x-text="$t('severities.' + ({{ $value }}))"></span>
        </x-ui.badge>
        @break
@endswitch
