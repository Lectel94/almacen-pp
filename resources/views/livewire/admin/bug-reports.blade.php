<div>
    <style>
        /* Estilos para el modal de reporte de bugs */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
            z-index: 1050;
        }

        .modal-dialog {
            position: relative;
            width: auto;
            margin: 1.75rem auto;
            pointer-events: none;
        }

        .modal-dialog-centered {
            display: flex;
            align-items: center;
            min-height: calc(100% - 3.5rem);
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 100%;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .2);
            border-radius: 0.3rem;
            outline: 0;
            max-height: 90vh;
        }

        .modal-header {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1rem;
            border-bottom: 1px solid #dee2e6;
            border-top-left-radius: calc(0.3rem - 1px);
            border-top-right-radius: calc(0.3rem - 1px);
        }

        .modal-header .btn-close {
            background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
            padding: 0.5rem;
            border: 0;
            font-size: 1rem;
            cursor: pointer;
            opacity: 0.5;
        }

        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .modal-body {
            position: relative;
            flex: 1 1 auto;
            padding: 1rem;
            overflow-y: auto;
        }

        .modal-footer {
            display: flex;
            flex-wrap: wrap;
            flex-shrink: 0;
            align-items: center;
            justify-content: flex-end;
            padding: 0.75rem;
            border-top: 1px solid #dee2e6;
            border-bottom-right-radius: calc(0.3rem - 1px);
            border-bottom-left-radius: calc(0.3rem - 1px);
        }

        /* Botones */
        .btn {
            display: inline-block;
            font-weight: 400;
            line-height: 1.5;
            text-align: center;
            text-decoration: none;
            vertical-align: middle;
            cursor: pointer;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
        }

        .btn-danger {
            color: #fff;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #bb2d3b;
            border-color: #b02a37;
        }

        .btn-secondary {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5c636a;
            border-color: #565e64;
        }

        .btn-primary {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.2rem;
        }

        /* Formularios */
        .form-label {
            margin-bottom: 0.5rem;
            display: inline-block;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            color: #212529;
            background-color: #fff;
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        textarea.form-control {
            min-height: calc(1.5em + 0.75rem + 2px);
        }

        /* Alertas */
        .alert {
            position: relative;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }

        .alert-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border-color: #badbcc;
        }

        .alert-info {
            color: #055160;
            background-color: #cff4fc;
            border-color: #b6effb;
        }

        .alert-dismissible {
            padding-right: 3rem;
        }

        .alert-dismissible .btn-close {
            position: absolute;
            top: 0;
            right: 0;
            z-index: 2;
            padding: 1.25rem 1rem;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        .bg-warning {
            background-color: #ffc107;
            color: #000;
        }

        .bg-info {
            background-color: #0dcaf0;
            color: #000;
        }

        .bg-success {
            background-color: #198754;
            color: #fff;
        }

        .bg-secondary {
            background-color: #6c757d;
            color: #fff;
        }

        /* Cards */
        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: 0.25rem;
            margin-bottom: 1rem;
        }

        .card-header {
            padding: 0.5rem 1rem;
            margin-bottom: 0;
            background-color: rgba(0, 0, 0, .03);
            border-bottom: 1px solid rgba(0, 0, 0, .125);
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1rem;
        }

        .bg-light {
            background-color: #f8f9fa;
        }

        /* Tablas */
        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
            border-collapse: collapse;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
            padding: 0.5rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, .075);
        }

        .table-dark {
            background-color: #212529;
            color: #fff;
        }

        /* Paginación */
        .pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            border-radius: 0.25rem;
        }

        .page-link {
            position: relative;
            display: block;
            padding: 0.5rem 0.75rem;
            margin-left: -1px;
            line-height: 1.25;
            color: #0d6efd;
            background-color: #fff;
            border: 1px solid #dee2e6;
            text-decoration: none;
        }

        .page-link:hover {
            z-index: 2;
            color: #0a58ca;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }

        /* Utilidades */
        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #6c757d;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .mb-1 {
            margin-bottom: 0.25rem;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .mt-1 {
            margin-top: 0.25rem;
        }

        .mt-2 {
            margin-top: 0.5rem;
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .me-1 {
            margin-right: 0.25rem;
        }

        .me-2 {
            margin-right: 0.5rem;
        }

        .ms-2 {
            margin-left: 0.5rem;
        }

        .p-3 {
            padding: 1rem;
        }

        .p-4 {
            padding: 1.5rem;
        }

        .rounded {
            border-radius: 0.25rem;
        }

        .border {
            border: 1px solid #dee2e6;
        }

        .w-auto {
            width: auto;
        }

        .d-block {
            display: block;
        }

        .d-inline-block {
            display: inline-block;
        }

        .position-fixed {
            position: fixed;
        }

        .bottom-0 {
            bottom: 0;
        }

        .end-0 {
            right: 0;
        }

        .m-4 {
            margin: 1.5rem;
        }

        .shadow-lg {
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, .175);
        }

        .rounded-circle {
            border-radius: 50%;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
        }

        /* Footer */
        .footer {
            background-color: #212529;
            color: #fff;
            padding: 1rem 0;
            margin-top: auto;
        }
    </style>


    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-bug me-2"></i>Reportes de Bugs
                <span class="badge bg-info ms-2">{{ $reports->total() }} total</span>
            </h3>
            <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 300px;">
                    <input type="text" wire:model.live="search" class="form-control"
                        placeholder="Buscar por título, descripción o usuario...">
                    <div class="input-group-append">
                        <div class="btn btn-default">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="mb-3">
                <label class="me-2"><strong>Filtrar por estado:</strong></label>
                <select wire:model.live="statusFilter" class="w-auto form-control d-inline-block">
                    <option value="">Todos los estados</option>
                    <option value="pending">Pendiente</option>
                    <option value="in_progress">En progreso</option>
                    <option value="resolved">Resuelto</option>
                    <option value="closed">Cerrado</option>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">

                        <th style="width: 5%">ID</th>
                        <th style="width: 15%">Usuario</th>
                        <th style="width: 25%">Título</th>
                        <th style="width: 10%">Imagen</th>
                        <th style="width: 10%">Estado</th>
                        <th style="width: 15%">Fecha</th>
                        <th style="width: 20%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        <tr>
                            <td>#{{ $report->id }}</td>
                            <td>
                                <strong>{{ $report->user?->name ?? 'Invitado' }}</strong>
                                <br>
                                <small class="text-muted">{{ $report->user?->email ?? 'Sin sesión' }}</small>
                            </td>
                            <td>
                                <strong>{{ $report->title }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($report->description, 80) }}</small>
                            </td>
                            <td class="text-center">
                                @if($report->image_path)
                                <button wire:click="viewImage"
                                    wire:click.prevent="$set('selectedReport', {{ $report->id }})"
                                    class="btn btn-sm btn-info">
                                    <i class="fas fa-image"></i> Ver
                                </button>
                                @else
                                <span class="text-muted">
                                    <i class="fas fa-ban"></i> Sin imagen
                                </span>
                                @endif
                            </td>
                            <td>{!! $report->status_badge !!}</td>
                            <td>
                                {{ $report->created_at->format('d/m/Y') }}
                                <br>
                                <small>{{ $report->created_at->format('H:i') }} hs</small>
                            </td>
                            <td>
                                <button wire:click="viewDetails({{ $report->id }})" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Ver detalles
                                </button>
                                <button wire:click="deleteReport({{ $report->id }})"
                                    wire:confirm="¿Estás seguro de eliminar este reporte?"
                                    class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center">
                                <i class="mb-3 fas fa-inbox fa-3x text-muted"></i>
                                <p class="mb-0">No hay reportes de bugs</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $reports->links() }}
            </div>
        </div>
    </div>

    <!-- Modal de detalles del reporte -->
    @if($showDetailsModal && $selectedReport)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="text-white modal-header bg-primary">
                    <h5 class="modal-title">
                        <i class="fas fa-bug me-2"></i>Detalles del Reporte #{{ $selectedReport->id }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeDetailsModal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 card">
                                <div class="card-header bg-light">
                                    <strong><i class="fas fa-user me-1"></i> Información del usuario</strong>
                                </div>
                                <div class="card-body">
                                    <p><strong>Nombre:</strong> {{ $selectedReport->user?->name ?? 'Invitado' }}</p>
                                    <p><strong>Email:</strong> {{ $selectedReport->user?->email ?? 'No disponible' }}
                                    </p>
                                    <p><strong>Fecha reporte:</strong> {{ $selectedReport->created_at->format('d/m/Y
                                        H:i:s') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 card">
                                <div class="card-header bg-light">
                                    <strong><i class="fas fa-info-circle me-1"></i> Información técnica</strong>
                                </div>
                                <div class="card-body">
                                    <p><strong>URL:</strong> <a href="{{ $selectedReport->url }}" target="_blank">{{
                                            $selectedReport->url }}</a></p>
                                    <p><strong>Navegador:</strong> {{ $selectedReport->browser ?? 'No disponible' }}</p>
                                    <p><strong>Estado actual:</strong> {!! $selectedReport->status_badge !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 card">
                        <div class="card-header bg-light">
                            <strong><i class="fas fa-heading me-1"></i> Título del reporte</strong>
                        </div>
                        <div class="card-body">
                            <h5>{{ $selectedReport->title }}</h5>
                        </div>
                    </div>

                    <div class="mb-3 card">
                        <div class="card-header bg-light">
                            <strong><i class="fas fa-align-left me-1"></i> Descripción del problema</strong>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $selectedReport->description }}</p>
                        </div>
                    </div>

                    @if($selectedReport->image_path)
                    <div class="mb-3 card">
                        <div class="card-header bg-light">
                            <strong><i class="fas fa-image me-1"></i> Captura de pantalla</strong>
                        </div>
                        <div class="text-center card-body">
                            <img src="{{ $selectedReport->image_url }}" alt="Captura del bug"
                                class="border rounded img-fluid" style="max-height: 400px; cursor: pointer;"
                                onclick="window.open('{{ $selectedReport->image_url }}', '_blank')">
                            <br>
                            <small class="mt-2 text-muted">Haz clic en la imagen para ver en tamaño completo</small>
                        </div>
                    </div>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Estado:</strong></label>
                                <select wire:model="newStatus" class="form-control">
                                    <option value="pending">Pendiente</option>
                                    <option value="in_progress">En progreso</option>
                                    <option value="resolved">Resuelto</option>
                                    <option value="closed">Cerrado</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Notas del administrador:</strong></label>
                                <textarea wire:model="adminNotes" class="form-control" rows="4"
                                    placeholder="Agrega notas sobre la resolución del bug, comentarios para el usuario, etc..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeDetailsModal">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                    <button type="button" class="btn btn-primary" wire:click="updateReport">
                        <i class="fas fa-save"></i> Actualizar reporte
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal para ver imagen ampliada -->
    @if($showImageModal && $selectedReport && $selectedReport->image_path)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.8);">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="bg-transparent border-0 modal-content">
                <div class="text-center modal-body">
                    <img src="{{ $selectedReport->image_url }}" alt="Captura completa" class="rounded img-fluid"
                        style="max-height: 90vh;">
                    <br>
                    <button type="button" class="mt-3 btn btn-light" wire:click="closeImageModal">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>