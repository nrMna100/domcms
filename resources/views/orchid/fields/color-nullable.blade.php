@component($typeForm, get_defined_vars())
    <div data-controller="color-nullable"
         data-color-nullable-name-value="{{ $name }}"
         class="color-nullable-wrapper">

        <div class="input-group">
            {{-- Основной color input с прозрачностью для невыбранного состояния --}}
            <input
                type="color"
                {{
                    $attributes->class([
                        'form-control',
                        'color-nullable-input',
                        'is-invalid' => $errors->has($name),
                    ])->merge([
                        'data-color-nullable-target' => 'colorInput',
                        'data-action' => 'input->color-nullable#updateDisplay change->color-nullable#updateDisplay',
                    ])
                }}
                value="{{ $attributes->get('value') ?: '#000000' }}"
            >

            {{-- Индикатор состояния --}}
            <span class="input-group-text color-status"
                  data-color-nullable-target="statusIndicator">
                <i class="icon-circle" data-color-nullable-target="statusIcon"></i>
            </span>

            <button type="button"
                    class="btn btn-outline-secondary"
                    data-action="click->color-nullable#clearColor"
                    title="Очистить цвет"
                    data-color-nullable-target="clearBtn">
                ×
            </button>
        </div>

        {{-- Текст статуса --}}
        <small class="form-text text-muted" data-color-nullable-target="statusText">
            Цвет не выбран
        </small>

        {{-- Скрытый инпут для передачи null --}}
        <input type="hidden"
               name="{{ $name }}"
               value="{{ $attributes->get('value') ?: '' }}"
               data-color-nullable-target="hiddenInput">
    </div>
@endcomponent
