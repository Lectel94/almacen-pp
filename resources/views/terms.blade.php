<x-guest-layout>
    {{-- <div class="pt-4 bg-gray-100">
        <div class="flex flex-col items-center min-h-screen pt-6 sm:pt-0"> --}}

            <!-- Page Header Start -->
            <div class="container-fluid page-header wow fadeIn" data-wow-delay="0.1s">
                <div class="container">
                    <h1 class="mb-3 display-3 animated slideInDown">{{ __('store.footer_terms_conditions') }}</h1>
                    <nav aria-label="breadcrumb animated slideInDown">
                        <ol class="mb-0 breadcrumb">
                            <li class="breadcrumb-item"><a class="text-body" href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item text-dark active" aria-current="page">{{
                                __('store.footer_terms_conditions') }}
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- Page Header End -->


            <!-- Terms & Conditions Section -->
            <div class="py-12">

                <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
                    <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg wow fadeIn" style="padding: 3%;">
                        <div class="container max-w-4xl px-4 mx-auto">
                            <h1 class="mb-8 text-4xl font-bold text-gray-800">Términos y Condiciones</h1>

                            <div class="prose prose-lg max-w-none">
                                <!-- Aceptación -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">1. Aceptación de Términos</h2>
                                    <p class="text-gray-600">
                                        Al acceder y utilizar los servicios de <strong>LatinsFlavors</strong>, usted
                                        acepta
                                        estar sujeto
                                        a estos términos y condiciones. Estos términos aplican a todas las transacciones
                                        B2B
                                        realizadas
                                        a través de nuestro sitio web y plataformas.
                                    </p>
                                </div>

                                <!-- Cuentas B2B -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">2. Cuentas Comerciales B2B
                                    </h2>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">2.1 Elegibilidad</h3>
                                    <p class="mb-4 text-gray-600">
                                        Los servicios están disponibles exclusivamente para negocios registrados
                                        legalmente.
                                        Se requiere documentación comercial válida para abrir una cuenta mayorista.
                                    </p>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">2.2 Responsabilidades de la
                                        Cuenta</h3>
                                    <ul class="pl-6 text-gray-600 list-disc">
                                        <li>Mantener la confidencialidad de credenciales de acceso</li>
                                        <li>Actualizar información comercial cuando sea necesario</li>
                                        <li>Notificar uso no autorizado inmediatamente</li>
                                    </ul>
                                </div>

                                <!-- Pedidos y Precios -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">3. Pedidos y Precios</h2>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">3.1 Precios Mayoristas</h3>
                                    <p class="mb-4 text-gray-600">
                                        Los precios están sujetos a cambio sin previo aviso. Los descuentos por volumen
                                        aplican
                                        según los términos acordados en cada cuenta comercial.
                                    </p>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">3.2 Confirmación de Pedidos
                                    </h3>
                                    <p class="mb-4 text-gray-600">
                                        Los pedidos se consideran confirmados una vez recibida la confirmación por
                                        escrito de
                                        LatinsFlavors.
                                        Nos reservamos el derecho de rechazar pedidos por disponibilidad de inventario.
                                    </p>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">3.3 Mínimos de Compra</h3>
                                    <p class="text-gray-600">
                                        Pueden aplicarse mínimos de compra según el tipo de producto y ubicación de
                                        entrega.
                                    </p>
                                </div>

                                <!-- Pagos -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">4. Términos de Pago</h2>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">4.1 Condiciones de Pago</h3>
                                    <ul class="pl-6 mb-4 text-gray-600 list-disc">
                                        <li>Pago contra entrega para nuevos clientes</li>
                                        <li>Términos netos 15-30 días para clientes aprobados</li>
                                        <li>Facturación electrónica disponible</li>
                                    </ul>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">4.2 Morosidad</h3>
                                    <p class="text-gray-600">
                                        Pagos atrasados pueden resultar en suspensión de servicios y cargos por mora del
                                        1.5%
                                        mensual.
                                    </p>
                                </div>

                                <!-- Entregas -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">5. Política de Entregas</h2>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">5.1 Área de Cobertura</h3>
                                    <p class="mb-4 text-gray-600">
                                        Entregamos en todo Texas. Envíos nacionales disponibles para pedidos
                                        calificados.
                                    </p>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">5.2 Tiempos de Entrega</h3>
                                    <p class="mb-4 text-gray-600">
                                        Los tiempos de entrega varían según ubicación y disponibilidad. Se proporcionará
                                        ventana de entrega estimada al confirmar pedido.
                                    </p>

                                    <h3 class="mb-3 text-xl font-semibold text-gray-700">5.3 Recepción de Mercancía</h3>
                                    <p class="text-gray-600">
                                        El cliente debe verificar la mercancía al momento de entrega. Reclamos por daños
                                        deben reportarse dentro de las 24 horas siguientes.
                                    </p>
                                </div>

                                <!-- Devoluciones -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">6. Política de Devoluciones
                                    </h2>
                                    <p class="mb-3 text-gray-600">Aceptamos devoluciones bajo las siguientes
                                        condiciones:</p>
                                    <ul class="pl-6 text-gray-600 list-disc">
                                        <li>Productos dañados durante transporte (reportado dentro de 24 horas)</li>
                                        <li>Errores en el pedido por parte de LatinsFlavors</li>
                                        <li>Productos que no cumplen con especificaciones de calidad</li>
                                    </ul>
                                    <p class="mt-3 text-gray-600">
                                        <strong>No se aceptan devoluciones por productos perecederos a menos que haya
                                            defectos
                                            de calidad.</strong>
                                    </p>
                                </div>

                                <!-- Propiedad Intelectual -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">7. Propiedad Intelectual</h2>
                                    <p class="text-gray-600">
                                        Todo el contenido del sitio web, logotipos y materiales de marketing son
                                        propiedad
                                        exclusiva de LatinsFlavors. Queda prohibida su reproducción sin autorización.
                                    </p>
                                </div>

                                <!-- Limitación de Responsabilidad -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">8. Limitación de
                                        Responsabilidad</h2>
                                    <p class="text-gray-600">
                                        LatinsFlavors no será responsable por daños indirectos, incidentales o
                                        consecuentes
                                        resultantes del uso de nuestros productos o servicios.
                                    </p>
                                </div>

                                <!-- Ley Aplicable -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">9. Ley Aplicable</h2>
                                    <p class="text-gray-600">
                                        Estos términos se rigen por las leyes del Estado de Texas. Cualquier disputa
                                        será
                                        resuelta en los tribunales competentes de Texas.
                                    </p>
                                </div>

                                <!-- Modificaciones -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">10. Modificaciones</h2>
                                    <p class="text-gray-600">
                                        Nos reservamos el derecho de modificar estos términos en cualquier momento.
                                        Los cambios serán notificados con 30 días de anticipación.
                                    </p>
                                </div>

                                <!-- Contacto -->
                                <div class="mb-8">
                                    <h2 class="mb-4 text-2xl font-semibold text-gray-800">11. Contacto</h2>
                                    <p class="text-gray-600">
                                        Para consultas sobre estos términos:
                                        <strong>cubangroceries@gmail.com</strong>
                                    </p>
                                </div>

                                <p class="text-sm text-gray-500">
                                    <strong>Última actualización:</strong> Septiembre 2025
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{--
        </div>
    </div> --}}
</x-guest-layout>