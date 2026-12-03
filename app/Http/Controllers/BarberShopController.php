<?php

namespace App\Http\Controllers;

use App\Models\BarberShop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarberShopController extends Controller
{
    private const CITY = 'Benguerir';

    public function index()
    {
        $user = Auth::user();
        $this->authorizeManagement();
        $query = BarberShop::with(['barberShopImages' => fn ($images) => $images->orderByDesc('is_primary')->orderBy('id')])
            ->withCount(['barberMen', 'services', 'barberShopImages'])
            ->orderByDesc('is_active')
            ->latest();

        if ($user && $user->isAdmin()) {
            // Administrators can manage every shop.
        } elseif ($user && $user->isBarberShop()) {
            $query->where('user_id', $user->id);
        } else {
            abort(403);
        }

        $barbershops = $query->paginate(10);

        return view('barbershop.index', compact('barbershops'));
    }

    public function create()
    {
        $this->authorizeManagement();

        return view('barbershop.create');
    }

    public function store(Request $request)
    {
        $this->authorizeManagement();
        $data = $request->validate($this->shopRules());
        unset($data['images']);

        $barbershop = BarberShop::create([
            ...$data,
            'city' => self::CITY,
            'user_id' => Auth::id(),
        ]);

        $this->storeImages($request, $barbershop);

        return redirect()->route('barbershop.index')->with('success', 'Barbershop created successfully.');
    }

    public function show(BarberShop $barbershop)
    {
        $this->authorizeShop($barbershop);
        $barbershop->load([
            'barberMen' => fn ($barbers) => $barbers->orderBy('name'),
            'services.serviceImages',
            'barberShopImages' => fn ($images) => $images->orderByDesc('is_primary')->orderBy('id'),
        ])->loadCount(['barberMen', 'services', 'barberShopImages']);

        return view('barbershop.show', compact('barbershop'));
    }

    public function storeGalleryImages(Request $request, BarberShop $barbershop)
    {
        $this->authorizeShop($barbershop);
        $request->validate([
            'images' => ['required', 'array', 'max:8'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $this->storeImages($request, $barbershop);

        return redirect()->route('barbershop.show', $barbershop)
            ->with('success', 'Photos ajoutées à la galerie.');
    }

    public function edit(BarberShop $barbershop)
    {
        $this->authorizeShop($barbershop);
        $barbershop->load('barberShopImages');

        return view('barbershop.edit', compact('barbershop'));
    }

    public function update(Request $request, BarberShop $barbershop)
    {
        $this->authorizeShop($barbershop);
        $data = $request->validate($this->shopRules());
        unset($data['images']);
        $data['city'] = self::CITY;

        $barbershop->update($data);
        $this->storeImages($request, $barbershop);

        return redirect()->route('barbershop.show', $barbershop)->with('success', 'Salon mis à jour.');
    }

    public function toggleStatus(BarberShop $barbershop)
    {
        $this->authorizeShop($barbershop);
        $barbershop->update(['is_active' => !$barbershop->is_active]);

        return redirect()->route('barbershop.show', $barbershop)->with(
            'success',
            $barbershop->is_active ? 'Barbershop activated.' : 'Barbershop deactivated.'
        );
    }

    public function destroy(BarberShop $barbershop)
    {
        $this->authorizeShop($barbershop);
        $barbershop->delete();

        return redirect()->route('barbershop.index')->with('success', 'Barbershop deleted successfully.');
    }

    private function shopRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'zip' => ['required', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'Longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ];
    }

    private function storeImages(Request $request, BarberShop $barbershop): void
    {
        foreach ($request->file('images', []) as $image) {
            $path = $image->store('barbershop_images', 'public');
            $isPrimary = !$barbershop->barberShopImages()->where('is_primary', true)->exists();

            $barbershop->barberShopImages()->create([
                'path' => $path,
                'is_primary' => $isPrimary,
            ]);
        }
    }

    private function authorizeShop(BarberShop $barbershop): void
    {
        $user = Auth::user();
        $this->authorizeManagement();

        if ($user && $user->isBarberShop() && (int) $barbershop->user_id !== (int) $user->id) {
            abort(403, 'This barbershop does not belong to your account.');
        }
    }

    private function authorizeManagement(): void
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isBarberShop())) {
            abort(403);
        }
    }
}
