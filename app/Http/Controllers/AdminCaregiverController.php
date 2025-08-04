<?php

namespace App\Http\Controllers;

use App\Models\Caregiver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminCaregiverController extends Controller
{
    /**
     * Store a newly created caregiver in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCaregiver($request);
        $validated['image'] = $this->uploadPublicImage($request, 'image', 'caregiver', 'images/c1.jpg');

        Caregiver::create($validated);

        return back()->with('success', 'Caregiver added successfully.');
    }

    /**
     * Update an existing caregiver record.
     */
    public function update(Request $request, Caregiver $caregiver): RedirectResponse
    {
        $validated = $this->validateCaregiver($request);
        $validated['image'] = $this->uploadPublicImage($request, 'image', 'caregiver', $caregiver->image);

        $caregiver->update($validated);

        return back()->with('success', 'Caregiver updated successfully.');
    }

    /**
     * Remove a caregiver record.
     */
    public function destroy(Caregiver $caregiver): RedirectResponse
    {
        $caregiver->delete();

        return back()->with('success', 'Caregiver deleted successfully.');
    }

    /**
     * Validate caregiver form inputs.
     *
     * @return array<string, mixed>
     */
    private function validateCaregiver(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialty' => ['required', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'rate_per_day' => ['required', 'integer', 'min:500'],
            'service_area' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
