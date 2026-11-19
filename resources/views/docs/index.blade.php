@extends('layouts.app')

@section('titulo', 'Gestor de Documentos')

@section('content')

    {{-- ── Formulario de subida ── --}}
    <div class="upload-card">
        <h2>📤 Subir nuevo documento</h2>
        <form action="{{ route('docs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="titulo">Título</label>
                    <input type="text" name="titulo" id="titulo" placeholder="Nombre del documento" value="{{ old('titulo') }}" required>
                </div>
                <div class="form-group">
                    <label for="archivo">Archivo PDF (máx. 10 MB)</label>
                    <input type="file" name="archivo" id="archivo" accept=".pdf" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">⬆️ Subir</button>
                </div>
            </div>
        </form>
    </div>

    {{-- ── Tabla de documentos ── --}}
    @if($docs->isEmpty())
        <div class="empty-state">
            <div class="icon">📂</div>
            <p>Aún no hay documentos. ¡Sube el primero!</p>
        </div>
    @else
        <table class="doc-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($docs as $index => $doc)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            {{-- Enlace que abre el PDF en nueva pestaña --}}
                            <a href="{{ asset('storage/' . $doc->ruta) }}" target="_blank" class="doc-link">
                                📄 {{ $doc->titulo }}
                            </a>
                        </td>
                        <td>{{ $doc->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="card-actions">
                                {{-- Botón editar --}}
                                <button class="btn btn-warning btn-sm" onclick="document.getElementById('edit-doc-{{ $doc->id }}').classList.toggle('hidden')">
                                    ✏️ Editar
                                </button>

                                {{-- Formulario de eliminación --}}
                                <form action="{{ route('docs.destroy', $doc) }}" method="POST" onsubmit="return confirm('¿Eliminar este documento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Eliminar</button>
                                </form>
                            </div>

                            {{-- Formulario de edición (oculto) --}}
                            <div id="edit-doc-{{ $doc->id }}" class="hidden" style="margin-top:.75rem">
                                <form action="{{ route('docs.update', $doc) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group" style="margin-bottom:.5rem">
                                        <label>Nuevo título</label>
                                        <input type="text" name="titulo" value="{{ $doc->titulo }}" required>
                                    </div>
                                    <div class="form-group" style="margin-bottom:.5rem">
                                        <label>Reemplazar PDF (opcional)</label>
                                        <input type="file" name="archivo" accept=".pdf">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">💾 Guardar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <style>.hidden { display: none; }</style>
@endsection
