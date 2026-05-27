<?php

namespace App\Http\Controllers;

use App\Models\CulturalEvent;
use App\Models\EventImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CulturalEventCrudController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cultural-events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'nullable|date',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'video_url' => 'nullable|url',
        ]);

        $event = CulturalEvent::create([
            'event_type' => $request->event_type,
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'video_url' => $request->video_url,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('event_images', 'public');
                $event->images()->create([
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('cultural-events-crud.index')->with('success', 'Evento cultural creado exitosamente.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = CulturalEvent::with('images')->get();
        return view('cultural-events.index', compact('events'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CulturalEvent $event)
    {
        $event->load('images');
        return view('cultural-events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CulturalEvent $event)
    {
        $request->validate([
            'event_type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'nullable|date',
            'video_url' => 'nullable|url',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:event_images,id',
        ]);

        $event->update([
            'event_type' => $request->event_type,
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'video_url' => $request->video_url,
        ]);

        // Lógica para manejar la eliminación de imágenes
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = EventImage::find($imageId);
                if ($image && $image->cultural_event_id === $event->id) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                }
            }
        }

        // Lógica para manejar la subida de nuevas imágenes
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('event_images', 'public');
                $event->images()->create([
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('cultural-events-crud.index')->with('success', 'Evento actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CulturalEvent $event)
    {
        $event->delete();
        return redirect()->route('cultural-events-crud.index')->with('success', 'Evento eliminado exitosamente.');
    }
}