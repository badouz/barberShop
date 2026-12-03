@extends('layout.primary')

@section('title', 'Gestion des salons')

@section('content')
<style>
    .shops-page .shop-card { border:1px solid #e8edf5; border-radius:16px; overflow:hidden; height:100%; box-shadow:0 5px 20px rgba(25,45,80,.05); transition:transform .18s,box-shadow .18s; }
    .shops-page .shop-card:hover { transform:translateY(-3px); box-shadow:0 10px 25px rgba(25,45,80,.1); }
    .shops-page .shop-image { height:180px; object-fit:cover; width:100%; background:#eaf2ff; }
    .shops-page .shop-empty { height:180px; display:grid; place-items:center; background:#eaf2ff; color:#8ba0bd; font-size:3rem; }
    .shops-page .shop-stats { display:flex; flex-wrap:wrap; gap:.5rem; }
    .shops-page .shop-stats span { background:#f3f7ff; color:#315b9d; border-radius:999px; padding:.32rem .65rem; font-size:.78rem; }
</style>
<div class="col-12 shops-page">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h2 class="fw-bold mb-1">Mes salons</h2><p class="text-muted mb-0">Gérez les barbiers, prestations et photos depuis chaque salon.</p></div>
        <a href="{{ route('barbershop.create') }}" class="btn btn-primary"><i class="mdi mdi-plus me-1"></i>Ajouter un salon</a>
    </div>

    <div class="row g-4">
        @forelse($barbershops as $barbershop)
            @php($cover = $barbershop->barberShopImages->first())
            <div class="col-md-6 col-xl-4">
                <article class="card shop-card {{ !$barbershop->is_active ? 'opacity-75' : '' }}">
                    @if($cover)<img class="shop-image" src="{{ asset('storage/' . $cover->path) }}" alt="{{ $barbershop->name }}">@else<div class="shop-empty"><i class="mdi mdi-store"></i></div>@endif
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div><h4 class="fw-bold mb-1">{{ $barbershop->name }}</h4><div class="text-muted small"><i class="mdi mdi-map-marker-outline me-1"></i>{{ $barbershop->address }}, {{ $barbershop->city }}</div></div>
                            <span class="badge {{ $barbershop->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $barbershop->is_active ? 'Actif' : 'Désactivé' }}</span>
                        </div>
                        <div class="shop-stats my-3">
                            <span><i class="mdi mdi-account-tie me-1"></i>{{ $barbershop->barber_men_count }} barbiers</span>
                            <span><i class="mdi mdi-content-cut me-1"></i>{{ $barbershop->services_count }} prestations</span>
                            <span><i class="mdi mdi-image-multiple me-1"></i>{{ $barbershop->barber_shop_images_count }} photos</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('barbershop.show', $barbershop) }}" class="btn btn-primary flex-grow-1"><i class="mdi mdi-cog me-1"></i>Gérer le salon</a>
                            <a href="{{ route('barbershop.edit', $barbershop) }}" class="btn btn-light" aria-label="Modifier {{ $barbershop->name }}"><i class="mdi mdi-pencil"></i></a>
                            <form method="POST" action="{{ route('barbershop.status', $barbershop) }}">@csrf @method('PATCH')<button class="btn btn-light" aria-label="{{ $barbershop->is_active ? 'Désactiver' : 'Activer' }} {{ $barbershop->name }}"><i class="mdi {{ $barbershop->is_active ? 'mdi-pause-circle-outline text-warning' : 'mdi-play-circle-outline text-success' }}"></i></button></form>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="card border-0 shadow-sm rounded-4"><div class="card-body text-center py-5"><i class="mdi mdi-store-outline text-primary" style="font-size:3rem"></i><h4 class="mt-3">Aucun salon pour le moment</h4><p class="text-muted">Ajoutez un salon pour commencer à gérer son équipe et ses prestations.</p><a href="{{ route('barbershop.create') }}" class="btn btn-primary">Ajouter un salon</a></div></div></div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-4">{{ $barbershops->links() }}</div>
</div>
@endsection
