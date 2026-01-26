<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-xl flex justify-between items-center">
                    Listado de Usuarios
                </div>
                <div class="mb-4 ms-6"> 
                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'genera-informe-comunidad')">
                        Generar Informe
                    </x-primary-button>
                    <x-modal name="genera-informe-comunidad" focusable>
                    </x-modal>
                </div> 

                <div class="px-6 pb-6">
                    <table id="myTable" class="hover min-w-full bg-white border border-gray-200 shadow-sm">
                        <thead class="bg-gray-50 text-center">
                            <tr>
                                <!-- Añadido text-center y clase first-column -->
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider first-column">Nombre</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Informe Mensual</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Informe Anual</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($datos as $dato)
                                <tr>
                                    <!-- Añadido text-center -->
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $dato }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <x-secondary-button x-data="{ usuario: '{{ $dato }}' }" x-on:click.prevent="$dispatch('open-modal', { name: 'informe-usuario-mensual', usuario: usuario })">
                                            Informe Mensual
                                        </x-secondary-button>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <x-secondary-button
                                            x-on:click.prevent="$dispatch('open-modal', {
                                                name: 'informe-usuario-anual',
                                                usuario: '{{ $dato }}'
                                            })">
                                            Informe Anual
                                        </x-secondary-button>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <x-modal-mensual name="informe-usuario-mensual" focusable>
                    </x-mensual>
                    <x-modal-anual name="informe-usuario-anual" focusable>
                    </x-modal-anual>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        /* Primera columna más ancha */
        .first-column {
            width: 50%;
        }
        
        /* Centrado de texto en la tabla */
        #myTable th, #myTable td {
            text-align: center;
        }
    </style>


    
</x-app-layout>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json'
            },
            columnDefs: [
                { 
                    targets: 0,
                    width: '50%',
                    className: 'first-column'
                },
                { 
                    targets: [1, 2],
                    width: '25%'
                }
            ]
        });
    });
</script>
