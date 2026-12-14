<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHouseRequest;
use App\Models\House;
use App\Services\HouseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HouseController extends Controller
{
    public function index(): View
    {
        $houses = House::where('is_active', true)
            ->latest()
            ->paginate(9);

        return view('houses.index', compact('houses'));
    }

    public function show(House $house): View
    {
        abort_unless($house->is_active || auth()->user()?->isAdmin(), 404);

        $reviews = $house->reviews()
            ->where('is_approved', true)
            ->with('user')
            ->latest()
            ->get();

        return view('houses.show', compact('house', 'reviews'));
    }

    public function adminIndex(): View
    {
        $houses = House::latest()->paginate(15);

        return view('admin.houses.index', compact('houses'));
    }

    public function create(): View
    {
        return view('admin.houses.form', [
            'house' => new House(),
        ]);
    }

    public function edit(House $house): View
    {
        return view('admin.houses.form', compact('house'));
    }

    public function store(StoreHouseRequest $request, HouseService $houseService): RedirectResponse
    {
        $house = $houseService->create($request->validated());

        return redirect()
            ->route('admin.houses.index')
            ->with('success', "Домик «{$house->name}» создан.");
    }

    public function update(StoreHouseRequest $request, House $house, HouseService $houseService): RedirectResponse
    {
        $houseService->update($house, $request->validated());

        return redirect()
            ->route('admin.houses.index')
            ->with('success', 'Изменения сохранены.');
    }

    public function destroy(House $house, HouseService $houseService): RedirectResponse
    {
        try {
            $houseService->delete($house);

            return redirect()
                ->route('admin.houses.index')
                ->with('success', 'Домик удалён.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}