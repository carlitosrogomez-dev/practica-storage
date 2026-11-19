<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocController extends Controller
{
    /**
     * Muestra la lista de documentos.
     */
    public function index()
    {
        try {
            $docs = Doc::orderBy('created_at', 'desc')->get();
            return view('docs.index', compact('docs'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar los documentos: ' . $e->getMessage());
        }
    }

    /**
     * Almacena un nuevo documento PDF.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'titulo'  => 'required|string|max:255',
                'archivo' => 'required|file|mimes:pdf|max:10240',
            ]);

            $ruta = $request->file('archivo')->store('docs', 'public');

            Doc::create([
                'titulo' => $request->titulo,
                'ruta'   => $ruta,
            ]);

            return redirect()->route('docs.index')->with('success', 'Documento subido correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->route('docs.index')->with('error', 'Error al subir el documento: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza (reemplaza) un documento existente.
     */
    public function update(Request $request, Doc $doc)
    {
        try {
            $request->validate([
                'titulo'  => 'required|string|max:255',
                'archivo' => 'nullable|file|mimes:pdf|max:10240',
            ]);

            if ($request->hasFile('archivo')) {
                // Borrar el archivo antiguo del disco
                if (Storage::disk('public')->exists($doc->ruta)) {
                    Storage::disk('public')->delete($doc->ruta);
                }

                $ruta = $request->file('archivo')->store('docs', 'public');
                $doc->ruta = $ruta;
            }

            $doc->titulo = $request->titulo;
            $doc->save();

            return redirect()->route('docs.index')->with('success', 'Documento actualizado correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->route('docs.index')->with('error', 'Error al actualizar el documento: ' . $e->getMessage());
        }
    }

    /**
     * Elimina un documento y su archivo físico.
     */
    public function destroy(Doc $doc)
    {
        try {
            // Borrar el archivo físico del disco
            if (Storage::disk('public')->exists($doc->ruta)) {
                Storage::disk('public')->delete($doc->ruta);
            }

            $doc->delete();

            return redirect()->route('docs.index')->with('success', 'Documento eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('docs.index')->with('error', 'Error al eliminar el documento: ' . $e->getMessage());
        }
    }
}
