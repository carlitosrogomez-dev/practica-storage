<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    /**
     * Muestra la galería de imágenes.
     */
    public function index()
    {
        try {
            $photos = Photo::orderBy('created_at', 'desc')->get();
            return view('photos.index', compact('photos'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar las fotos: ' . $e->getMessage());
        }
    }

    /**
     * Almacena una nueva imagen.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'titulo'  => 'required|string|max:255',
                'archivo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            $ruta = $request->file('archivo')->store('photos', 'public');

            Photo::create([
                'titulo' => $request->titulo,
                'ruta'   => $ruta,
            ]);

            return redirect()->route('photos.index')->with('success', 'Imagen subida correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->route('photos.index')->with('error', 'Error al subir la imagen: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza (reemplaza) una imagen existente.
     */
    public function update(Request $request, Photo $photo)
    {
        try {
            $request->validate([
                'titulo'  => 'required|string|max:255',
                'archivo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            if ($request->hasFile('archivo')) {
                // Borrar el archivo antiguo del disco
                if (Storage::disk('public')->exists($photo->ruta)) {
                    Storage::disk('public')->delete($photo->ruta);
                }

                $ruta = $request->file('archivo')->store('photos', 'public');
                $photo->ruta = $ruta;
            }

            $photo->titulo = $request->titulo;
            $photo->save();

            return redirect()->route('photos.index')->with('success', 'Imagen actualizada correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->route('photos.index')->with('error', 'Error al actualizar la imagen: ' . $e->getMessage());
        }
    }

    /**
     * Elimina una imagen y su archivo físico.
     */
    public function destroy(Photo $photo)
    {
        try {
            // Borrar el archivo físico del disco
            if (Storage::disk('public')->exists($photo->ruta)) {
                Storage::disk('public')->delete($photo->ruta);
            }

            $photo->delete();

            return redirect()->route('photos.index')->with('success', 'Imagen eliminada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('photos.index')->with('error', 'Error al eliminar la imagen: ' . $e->getMessage());
        }
    }
}
