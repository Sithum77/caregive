<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    /**
     * Store a newly created product in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['image'] = $this->uploadPublicImage($request, 'image', 'product', 'images/wheel.png');

        Product::create($validated);

        return back()->with('success', 'Product added successfully.');
    }

    /**
     * Update an existing product record.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['image'] = $this->uploadPublicImage($request, 'image', 'product', $product->image);

        $product->update($validated);

        return back()->with('success', 'Product updated successfully.');
    }

    /**
     * Remove a product record.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    /**
     * Validate product form inputs.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
