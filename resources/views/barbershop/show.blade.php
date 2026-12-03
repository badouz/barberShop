@extends('layout.primary')

@section('title', $barbershop->name . ' · Gestion du salon')

@section('content')
<style>
    .shop-admin { --shop-blue:#1769e0; --shop-muted:#718096; }
    .shop-admin .shop-hero { border:0; border-radius:18px; overflow:hidden; box-shadow:0 8px 28px rgba(25,45,80,.08); }
    .shop-admin .shop-cover { height:220px; background:#eaf2ff; position:relative; }
    .shop-admin .shop-cover img { width:100%; height:100%; object-fit:cover; }
    .shop-admin .shop-cover-empty { height:100%; display:grid; place-items:center; color:#8ba0bd; font-size:3rem; }
    .shop-admin .shop-status { position:absolute; top:16px; left:16px; }
    .shop-admin .section-card { height:100%; border:1px solid #e8edf5; border-radius:16px; box-shadow:0 5px 20px rgba(25,45,80,.05); }
    .shop-admin .section-card .card-body { padding:1.35rem; }
    .shop-admin .item-row { padding:.85rem 0; border-bottom:1px solid #eef1f6; }
    .shop-admin .item-row:last-child { border-bottom:0; }
    .shop-admin .gallery-thumb { height:130px; object-fit:cover; border-radius:12px; width:100%; }
    .shop-admin .stat-pill { background:#f3f7ff; color:#315b9d; border-radius:999px; padding:.35rem .7rem; font-size:.82rem; }
    @media(max-width:575px) { .shop-admin .shop-cover {height:165px} .shop-admin .header-actions {width:100%} }
</style>

<div class="col-12 shop-admin">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="card shop-hero mb-4">
        <div class="shop-cover">
            @if($barbershop->barberShopImages->first())
                <img src="{{ asset('storage/' . $barbershop->barberShopImages->first()->path) }}" alt="{{ $barbershop->name }}">
            @else
                <div class="shop-cover-empty"><i class="mdi mdi-store"></i></div>
            @endif
            <span class="badge shop-status {{ $barbershop->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $barbershop->is_active ? 'Actif' : 'Désactivé' }}
            </span>
        </div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h2 class="fw-bold mb-2">{{ $barbershop->name }}</h2>
                    <p class="text-muted mb-3"><i class="mdi mdi-map-marker-outline me-1"></i>{{ $barbershop->address }}, {{ $barbershop->city }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="stat-pill"><i class="mdi mdi-account-tie me-1"></i>{{ $barbershop->barber_men_count }} barbier(s)</span>
                        <span class="stat-pill"><i class="mdi mdi-content-cut me-1"></i>{{ $barbershop->services_count }} prestation(s)</span>
                        <span class="stat-pill"><i class="mdi mdi-image-multiple me-1"></i>{{ $barbershop->barber_shop_images_count }} photo(s)</span>
                    </div>
                </div>
                <div class="header-actions d-flex flex-wrap gap-2">
                    <a href="{{ route('barbershop.edit', $barbershop) }}" class="btn btn-outline-primary"><i class="mdi mdi-pencil me-1"></i>Modifier le salon</a>
                    <a href="{{ route('reservation.services', ['shop_id' => $barbershop->id]) }}" target="_blank" class="btn btn-light"><i class="mdi mdi-open-in-new me-1"></i>Voir la page</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <section class="card section-card"><div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div><h4 class="fw-bold mb-1">Barbiers</h4><p class="text-muted small mb-0">Les personnes qui travaillent dans ce salon.</p></div>
                    <a href="{{ route('barbermen.create', ['barbershop_id' => $barbershop->id]) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-plus me-1"></i>Ajouter</a>
                </div>
                @forelse($barbershop->barberMen as $barber)
                    <div class="item-row d-flex justify-content-between align-items-center gap-2">
                        <div><div class="fw-bold">{{ $barber->name }}</div><small class="text-muted">Barbier</small></div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('barbermen.edit', $barber) }}" class="btn btn-sm btn-light" aria-label="Modifier {{ $barber->name }}"><i class="mdi mdi-pencil"></i></a>
                            <form method="POST" action="{{ route('barbermen.destroy', $barber) }}" onsubmit="return confirm('Supprimer ce barbier ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" aria-label="Supprimer {{ $barber->name }}"><i class="mdi mdi-delete"></i></button></form>
                        </div>
                    </div>
                @empty <p class="text-muted py-3 mb-0">Aucun barbier ajouté pour le moment.</p> @endforelse
            </div></section>
        </div>

        <div class="col-xl-6">
            <section class="card section-card"><div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div><h4 class="fw-bold mb-1">Prestations</h4><p class="text-muted small mb-0">Prix, durée et photos de vos services.</p></div>
                    <a href="{{ route('services.create', ['barbershop_id' => $barbershop->id]) }}" class="btn btn-primary btn-sm"><i class="mdi mdi-plus me-1"></i>Ajouter</a>
                </div>
                @forelse($barbershop->services as $service)
                    <div class="item-row d-flex justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            @if($service->serviceImages->first())<img src="{{ asset('storage/' . $service->serviceImages->first()->path) }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:10px">@else <span class="d-grid place-items-center bg-light rounded" style="width:48px;height:48px"><i class="mdi mdi-content-cut text-muted"></i></span>@endif
                            <div><div class="fw-bold">{{ $service->name }}</div><small class="text-muted">{{ $service->price }} DH · {{ $service->duration }} min · {{ $service->serviceImages->count() }} photo(s)</small></div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-light" aria-label="Modifier {{ $service->name }}"><i class="mdi mdi-pencil"></i></a>
                            <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Supprimer cette prestation ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" aria-label="Supprimer {{ $service->name }}"><i class="mdi mdi-delete"></i></button></form>
                        </div>
                    </div>
                @empty <p class="text-muted py-3 mb-0">Aucune prestation ajoutée pour le moment.</p> @endforelse
            </div></section>
        </div>
    </div>

    <section class="card section-card mb-4"><div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div><h4 class="fw-bold mb-1">Photos du salon</h4><p class="text-muted small mb-0">Choisissez la photo de couverture et ajoutez plusieurs images à la fois.</p></div>
            <form method="POST" action="{{ route('barbershop.images.store', $barbershop) }}" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                @csrf
                <input class="form-control" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required style="max-width:280px">
                <button class="btn btn-primary"><i class="mdi mdi-upload me-1"></i>Ajouter des photos</button>
            </form>
        </div>
        <div class="row g-3">
            @forelse($barbershop->barberShopImages as $image)
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="border rounded-3 p-2 h-100">
                        <img class="gallery-thumb" src="{{ asset('storage/' . $image->path) }}" alt="Photo de {{ $barbershop->name }}">
                        <div class="d-flex justify-content-between align-items-center mt-2 gap-2">
                            @if($image->is_primary)<span class="badge bg-primary">Couverture</span>@else
                                <form method="POST" action="{{ route('shop-images.primary', $image) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Définir en couverture</button></form>
                            @endif
                            <form method="POST" action="{{ route('shop-images.destroy', $image) }}" onsubmit="return confirm('Supprimer cette photo ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" aria-label="Supprimer cette photo"><i class="mdi mdi-delete"></i></button></form>
                        </div>
                    </div>
                </div>
            @empty <div class="col-12"><p class="text-muted mb-0">Aucune photo pour ce salon.</p></div> @endforelse
        </div>
    </div></section>

    <a href="{{ route('barbershop.index') }}" class="btn btn-light mb-3"><i class="mdi mdi-arrow-left me-1"></i>Retour aux salons</a>
</div>
@endsection
