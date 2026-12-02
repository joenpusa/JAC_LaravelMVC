@php
    $cargos = [
        ['name' => 'presidente_id', 'id' => 'presidente', 'label' => 'Presidente', 'placeholder' => 'Seleccione el presidente', 'col' => 'col-12 col-md-6'],
        ['name' => 'vicepresidente_id', 'id' => 'vicepresidente', 'label' => 'Vicepresidente', 'placeholder' => 'Seleccione el vicepresidente', 'col' => 'col-12 col-md-6'],
        ['name' => 'secretario_id', 'id' => 'secretario', 'label' => 'Secretario', 'placeholder' => 'Seleccione el secretario', 'col' => $colBottom ?? 'col-12 col-md-6'],
        ['name' => 'tesorero_id', 'id' => 'tesorero', 'label' => 'Tesorero', 'placeholder' => 'Seleccione el tesorero', 'col' => $colBottom ?? 'col-12 col-md-6'],
        ['name' => 'fiscal_id', 'id' => 'fiscal', 'label' => 'Fiscal', 'placeholder' => 'Seleccione el fiscal', 'col' => $colBottom ?? 'col-12 col-md-6'],
    ];
@endphp

@foreach ($cargos as $cargo)
    @php
        $selectedId = old($cargo['name'], $modelo?->{$cargo['name']} ?? null);
        $selectedFuncionario = $selectedId ? $funcionariosSeleccionados->get($selectedId) : null;
    @endphp
    <div class="{{ $cargo['col'] }}">
        <label for="{{ $cargo['id'] }}">{{ $cargo['label'] }}</label>
        <select name="{{ $cargo['name'] }}"
                id="{{ $cargo['id'] }}"
                class="form-select select2-dignatario"
                style="width: 100%"
                data-ajax-url="{{ route('funcionarios.buscar') }}"
                data-placeholder="{{ $cargo['placeholder'] }}">
            <option value="">{{ $cargo['placeholder'] }}</option>
            @if ($selectedFuncionario)
                <option value="{{ $selectedFuncionario->id }}" selected>
                    {{ $selectedFuncionario->num_documento }} - {{ $selectedFuncionario->nombre }}
                </option>
            @endif
        </select>
    </div>
@endforeach
