<div>
    @if (session()->has('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
    @endif

    @if ($mode === 'list')
    <div class="mb-3 card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Gestión de Reviews</h5>
            <div class="gap-2 d-flex">
                <input type="text" class="form-control" placeholder="Buscar título o contenido"
                    wire:model.debounce.300ms="search">
                <select class="form-control" wire:model="status">
                    <option value="">Todos los estados</option>
                    <option value="pending">Pendientes</option>
                    <option value="approved">Aprobadas</option>
                    <option value="rejected">Rechazadas</option>
                </select>
                <select class="form-control" wire:model="productId">
                    <option value="">Todos los productos</option>
                    @foreach ($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" wire:click="create">Nueva Review</button>
            </div>
        </div>

        <div class="p-0 card-body">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Usuario</th>
                        <th>Rating</th>
                        <th>Título</th>
                        <th>Estado</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->product->name ?? 'N/A' }}</td>
                        <td>{{ $r->user->name ?? $r->user_id }}</td>
                        <td>{{ $r->rating }}</td>
                        <td>{{ $r->title }}</td>
                        <td>{{ ucfirst($r->status) }}</td>
                        <td>
                            <button class="btn btn-sm btn-info"
                                wire:click="$emit('editedReview', {{ $r->id }})">Editar</button>
                            <button class="btn btn-sm btn-danger" wire:click="delete({{ $r->id }})"
                                onclick="return confirm('¿Eliminar esta reseña?')">Eliminar</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay reseñas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $reviews->links() }}
        </div>
    </div>
    @endif

    @if ($mode === 'form')
    <div class="card">
        <div class="card-header">
            <strong>{{ $reviewId ? 'Editar Review' : 'Nueva Review' }}</strong>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Producto</label>
                    <select class="form-control" wire:model="product_id">
                        <option value="">Selecciona un producto</option>
                        @foreach ($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                    @error('product_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group col-md-6">
                    <label>Usuario</label>
                    <select class="form-control" wire:model="user_id">
                        <option value="">Selecciona un usuario</option>
                        @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-2">
                    <label>Rating</label>
                    <input type="number" class="form-control" min="1" max="5" wire:model="rating">
                    @error('rating') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group col-md-10">
                    <label>Título</label>
                    <input type="text" class="form-control" wire:model="title">
                    @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Contenido</label>
                <textarea class="form-control" rows="4" wire:model="content"></textarea>
                @error('content') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Estado</label>
                    <select class="form-control" wire:model="status">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="card-footer">
            @if ($reviewId)
            <button class="btn btn-primary" wire:click="update">Guardar cambios</button>
            @else
            <button class="btn btn-success" wire:click="store">Crear Review</button>
            @endif
            <button class="btn btn-secondary" wire:click="cancel" type="button">Cancelar</button>
        </div>
    </div>
    @endif
</div>