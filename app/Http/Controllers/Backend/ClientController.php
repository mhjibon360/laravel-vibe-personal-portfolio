<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $clients = Client::query()->latest()->paginate(10);

        return view('backend.pages.client.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.pages.client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('client_image')) {
            $validated['client_image'] = $request->file('client_image')->store('clients', 'public');
        }

        Client::create($validated);

        return redirect()->route('clients.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Client created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client): View
    {
        return view('backend.pages.client.show', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client): View
    {
        return view('backend.pages.client.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $previousImage = $client->client_image;
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('client_image')) {
            $validated['client_image'] = $request->file('client_image')->store('clients', 'public');
        } else {
            unset($validated['client_image']);
        }

        $client->update($validated);

        if ($previousImage && $previousImage !== $client->client_image) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('clients.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Client updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client): RedirectResponse
    {
        $previousImage = $client->client_image;
        $client->delete();

        if ($previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('clients.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Client deleted successfully.',
        ]);
    }
}
