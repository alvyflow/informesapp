@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            // All focusable element types...
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)]
                // All non-disabled elements...
                .filter(el => ! el.hasAttribute('disabled'))
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable() { return this.focusables().slice(-1)[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) -1 },
    }"
    x-init="$watch('show', value => {
        if (value) {
            document.body.classList.add('overflow-y-hidden');
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable().focus(), 100)' : '' }}
        } else {
            document.body.classList.remove('overflow-y-hidden');
        }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    <div
        x-show="show"
        class="fixed inset-0 transform transition-all"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <div
        x-show="show"
        class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        {{ $slot }}

        <div class="p-6" x-data="{ showForm: null }">
            <h2 class="text-lg font-medium text-gray-900 mb-4">
                Seleccionar Tipo de Informe
            </h2>
            
            <!-- Botones principales (se muestran cuando no hay formulario visible) -->
            <div class="flex justify-around" x-show="!showForm">
                <x-primary-button x-on:click="showForm = 'anual'">
                    Informe Anual
                </x-primary-button>
                <x-primary-button x-on:click="showForm = 'mensual'">
                    Informe Mensual
                </x-primary-button>
            </div>
        
            <!-- Formulario Anual -->
            <form id="formAnual" 
                  x-show="showForm === 'anual'"
                  action="{{ route('report-comunidad-anual') }}"  
                  method="post" 
                  class="space-y-4">
                @csrf
                <div class="mb-3">
                    <label for="anual" class="block text-sm font-medium text-gray-700">Seleccione el Año</label>
                    <input type="number" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                           id="anio" 
                           name="anio" 
                           placeholder="2024" 
                           min="2020" 
                           max="2080">
                </div>
                <div class="flex justify-between">
                    <x-secondary-button x-on:click="showForm = null">
                        Volver
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        Generar Informe Anual
                    </x-primary-button>
                </div>
            </form>
        
            <!-- Formulario Mensual -->
            <form id="formMensual" 
                  x-show="showForm === 'mensual'" 
                  action="{{ route('report-comunidad-mensual') }}"  
                  method="post" 
                  class="space-y-4">
                @csrf
                <div class="mb-3">
                    <label for="mes" class="block text-sm font-medium text-gray-700">Seleccione el Mes</label>
                    <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                            id="mes" 
                            name="mes">
                            <option value="1">Enero</option>
                            <option value="2">Febrero</option>
                            <option value="3">Marzo</option>
                            <option value="4">Abril</option>
                            <option value="5">Mayo</option>
                            <option value="6">Junio</option>
                            <option value="7">Julio</option>
                            <option value="8">Agosto</option>
                            <option value="9">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>
                            <option value="12">Diciembre</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="anio" class="block text-sm font-medium text-gray-700">Seleccione el Año</label>
                    <input type="number" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                           name="anio" 
                           id="anio" 
                           placeholder="2024" 
                           min="2020" 
                           max="2080">
                </div>
                <div class="flex justify-between">
                    <x-secondary-button x-on:click="showForm = null">
                        Volver
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        Generar Informe Mensual
                    </x-primary-button>
                </div>
            </form>
        
            <!-- Botón Cerrar (solo visible en la vista principal) -->
            <div class="mt-6 flex justify-end" x-show="!showForm">
                <x-secondary-button x-on:click="$dispatch('close-modal', '{{ $name }}')">
                    Cerrar
                </x-secondary-button>
            </div>
        </div>
        
    </div>
</div>
