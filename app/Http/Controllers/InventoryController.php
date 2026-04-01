<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function index(): Response
    {
        $inventories = Inventory::with('product.supplier')
            ->latest()
            ->paginate(10);

        return Inertia::render('Inventories/Index', [
            'inventories' => $inventories,
        ]);
    }

    public function edit(Inventory $inventory): Response
    {
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory->load('product.supplier'),
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity'          => 'required|integer|min:0',
            'reorder_level'     => 'required|integer|min:0',
            'location'          => 'required|string|max:255',
            'last_restocked_at' => 'nullable|date',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory record deleted.');
    }
}
