@extends('layouts.app')

@section('titulo', 'Galería de Fotos')

@section('content')

    {{-- ── Formulario de subida ── --}}
    <div class="upload-card">
        <h2>📤 Subir nueva imagen</h2>
        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="titulo">Título</label>
                    <input type="text" name="titulo" id="titulo" placeholder="Nombre de la imagen" value="{{ old('titulo') }}" required>
                </div>
                <div class="form-group">
                    <label for="archivo">Imagen (JPG, PNG, GIF, WEBP — máx. 5 MB)</label>
                    <input type="file" name="archivo" id="archivo" accept="image/*" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">⬆️ Subir</button>
                </div>
            </div>
        </form>
    </div>

    {{-- ── Galería ── --}}
    @if($photos->isEmpty())
        <div class="empty-state">
            <div class="icon">🖼️</div>
            <p>Aún no hay fotos. ¡Sube la primera!</p>
        </div>
    @else
        <div class="photo-grid">
            @foreach($photos as $photo)
                <div class="photo-card">
                    {{-- Imagen visible --}}
                    <img src="{{ asset('storage/' . $photo->ruta) }}" alt="{{ $photo->titulo }}">

                    <div class="card-body">
                        <h3>{{ $photo->titulo }}</h3>

                        <div class="card-actions">
                            {{-- Botón para mostrar/ocultar formulario de edición --}}
                            <button class="btn btn-warning btn-sm" onclick="document.getElementById('edit-{{ $photo->id }}').classList.toggle('hidden')">
                                ✏️ Editar
                            </button>

                            {{-- Formulario de eliminación --}}
                            <form action="{{ route('photos.destroy', $photo) }}" method="POST" onsubmit="return confirm('¿Eliminar esta imagen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑️ Eliminar</button>
                            </form>
                        </div>
                    </div>

                    {{-- Formulario de edición (oculto por defecto) --}}
                    <div id="edit-{{ $photo->id }}" class="edit-form hidden">
                        <form action="{{ route('photos.update', $photo) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label>Nuevo título</label>
                                <input type="text" name="titulo" value="{{ $photo->titulo }}" required>
                            </div>
                            <div class="form-group">
                                <label>Reemplazar imagen (opcional)</label>
                                <input type="file" name="archivo" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm" style="margin-top:.5rem">💾 Guardar</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <style>.hidden { display: none; }</style>
@endsection
