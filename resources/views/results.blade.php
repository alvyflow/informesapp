<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Results') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Sección de Datos del Usuario -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Datos del Usuario</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nombre:</p>
                            <p class="font-medium">Juan Pérez García</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email:</p>
                            <p class="font-medium">juan.perez@ejemplo.com</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Rol:</p>
                            <p class="font-medium">Usuario Premium</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Fecha de Registro:</p>
                            <p class="font-medium">15/01/2024</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección de Gráficos -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Gráfico 1 -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">Gráfico 1</h3>
                        <div class="h-64">
                            <canvas id="chart1"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico 2 -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">Gráfico 2</h3>
                        <div class="h-64">
                            <canvas id="chart2"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Aquí se añadirán los scripts para inicializar los gráficos
        document.addEventListener('DOMContentLoaded', function() {
            // Inicialización de los gráficos se hará aquí
        });
    </script>
    @endpush
</x-app-layout>