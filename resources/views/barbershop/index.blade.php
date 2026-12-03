@extends('layout.primary')

@section('title', 'Gestion des salons')

@section('content')
<style>
    .shops-page { padding:clamp(1rem, 2vw, 1.75rem); border-radius:18px; background:#f7f9fc; }
    .shops-page .shop-card { border:1px solid #e8edf5; border-radius:16px; overflow:hidden; height:100%; box-shadow:0 5px 20px rgba(25,45,80,.05); transition:transform .18s,box-shadow .18s; }
    .shops-page .shop-card:hover { transform:translateY(-3px); box-shadow:0 10px 25px rgba(25,45,80,.1); }
    .shops-page .shop-image, .shops-page .shop-empty { height:155px; width:100%; }
    .shops-page .shop-image { display:block; object-fit:cover; background:#eaf2ff; }
    .shops-page .shop-empty { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:.3rem; background:linear-gradient(135deg,#f0f5ff,#e7efff); color:#8298b8; }
    .shops-page .shop-empty i { font-size:2rem; }
    .shops-page .shop-empty span { font-size:.8rem; font-weight:600; }
    .shops-page .shop-card .card-body { display:flex; flex-direction:column; }
    .shops-page .shop-card h4 { font-size:1.15rem; line-height:1.3; }
    .shops-page .shop-address { min-height:2.6em; line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .shops-page .shop-stats { display:flex; flex-wrap:wrap; gap:.45rem; }
    .shops-page .shop-stats span { background:#f3f7ff; color:#315b9d; border-radius:999px; padding:.32rem .65rem; font-size:.78rem; white-space:nowrap; }
    .shops-page .btn-primary { background:#1769e0 !important; border-color:#1769e0 !important; color:#fff !important; }
    .shops-page .btn-primary:hover { background:#1454b8 !important; border-color:#1454b8 !important; }
    .shops-page .shop-actions { display:grid; grid-template-columns:minmax(0,1fr) 44px 44px; gap:.55rem; margin-top:auto; padding-top:.25rem; }
    .shops-page .shop-actions .btn { min-width:0; min-height:44px; display:inline-flex; align-items:center; justify-content:center; }
    .shops-page .shop-actions .manage-btn { gap:.45rem; white-space:nowrap; font-weight:600; }
    .shops-page .shop-actions .icon-btn { width:44px; padding:0; }
    .shops-page .shop-actions .icon-btn i { font-size:1.15rem; }
    @media(max-width:575px) {
        .shops-page { padding:.75rem; }
        .shops-page .shop-image, .shops-page .shop-empty { height:135px; }
        .shops-page .shop-actions { grid-template-columns:minmax(0,1fr) 42px 42px; gap:.4rem; }
        .shops-page .shop-actions .icon-btn { width:42px; }
        .shops-page .shop-actions .manage-btn { font-size:.88rem; }
    }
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
                    @if($cover)<img class="shop-image" src="{{ asset('storage/' . $cover->path) }}" alt="{{ $barbershop->name }}">@else<div class="shop-empty"><i class="mdi mdi-store-outline"></i><span>Aucune photo pour le moment</span></div>@endif
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="flex-grow-1 min-w-0"><h4 class="fw-bold mb-1">{{ $barbershop->name }}</h4><div class="shop-address text-muted small"><i class="mdi mdi-map-marker-outline me-1"></i>{{ $barbershop->address }}, {{ $barbershop->city }}</div></div>
                            <span class="badge {{ $barbershop->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $barbershop->is_active ? 'Actif' : 'Désactivé' }}</span>
                        </div>
                        <div class="shop-stats my-3">
                            <span><i class="mdi mdi-account-tie me-1"></i>{{ $barbershop->barber_men_count }} barbiers</span>
                            <span><i class="mdi mdi-content-cut me-1"></i>{{ $barbershop->services_count }} prestations</span>
                            <span><i class="mdi mdi-image-multiple me-1"></i>{{ $barbershop->barber_shop_images_count }} photos</span>
                        </div>
                        <div class="shop-actions">
                            <a href="{{ route('barbershop.show', $barbershop) }}" class="btn btn-primary manage-btn"><i class="mdi mdi-cog"></i><span>Gérer le salon</span></a>
                            <a href="{{ route('barbershop.edit', $barbershop) }}" class="btn btn-light icon-btn" aria-label="Modifier {{ $barbershop->name }}" title="Modifier"><i class="mdi mdi-pencil"></i></a>
                            <form method="POST" action="{{ route('barbershop.status', $barbershop) }}">@csrf @method('PATCH')<button class="btn btn-light icon-btn" aria-label="{{ $barbershop->is_active ? 'Désactiver' : 'Activer' }} {{ $barbershop->name }}" title="{{ $barbershop->is_active ? 'Désactiver' : 'Activer' }}"><i class="mdi {{ $barbershop->is_active ? 'mdi-pause-circle-outline text-warning' : 'mdi-play-circle-outline text-success' }}"></i></button></form>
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
