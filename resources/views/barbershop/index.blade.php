@extends('layout.primary')

@section('title', 'Liste des barbershops')

@section('content')
<h2 class="mb-4 fw-bold text-dark">Barbershops</h2>

<div class="card-custom">
    <div class="mb-4">
        <a href="{{ route('barbershop.create') }}" class="btn btn-primary fw-bold">
            Ajouter un nouveau barbershop
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="text-muted">
                    <th>name</th>
                    <th>city</th>
                    <th>address</th>
                    <th>zip</th>
                    <th>latitude</th>
                    <th>longitude</th>
                    <th>afficher</th>
                    <th>modifier</th>
                    <th>supprimer</th>
                    <th>Services</th>
                    <th>Barbers</th>
                    <th>Status</th>
                    <th>Photos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barbershops as $barbershop)
                <tr @class(['table-secondary text-muted' => !$barbershop->is_active])>
                    <td>{{ $barbershop->name }}</td>
                    <td>Benguerir</td>
                    <td>{{ $barbershop->address }}</td>
                    <td>{{ $barbershop->zip }}</td>
                    <td>{{ $barbershop->latitude }}</td>
                    <td>{{ $barbershop->Longitude }}</td>
                    <td>
                        <a href="{{ route('barbershop.show', ['barbershop' => $barbershop->id]) }}" class="text-decoration-none text-primary">
                            Afficher
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('barbershop.edit', ['barbershop' => $barbershop->id]) }}" class="text-decoration-none text-primary">
                            modifier
                        </a>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('barbershop.destroy', ['barbershop' => $barbershop->id]) }}">
                            @csrf
                            @method("DELETE")
                            <button type="submit" class="btn btn-sm btn-light border">delete</button>
                        </form>
                    </td>
                       <td>
                        <a href="{{ route('bareberservice', ['id' => $barbershop->id]) }}" class="text-decoration-none text-primary">
                            Services
                        </a>
                    </td>
                    <td>{{ $barbershop->barber_men_count }}</td>
                    <td>
                        <span class="badge {{ $barbershop->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $barbershop->is_active ? 'Active' : 'Disabled' }}
                        </span>
                        <form method="POST" action="{{ route('barbershop.status', $barbershop) }}" class="mt-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $barbershop->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                {{ $barbershop->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </td>
                    <td>{{ $barbershop->barber_shop_images_count ?? $barbershop->barberShopImages()->count() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $barbershops->links() }}
        </div>
    </div>
</div>
@endsection
