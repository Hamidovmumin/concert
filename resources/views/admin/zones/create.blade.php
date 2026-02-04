@extends('admin.layout')

@section('title', 'Yeni Zona əlavə et')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Yeni Zona əlavə et</h5>
                    </div>

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                Zəhmət olmasa xətaları düzəldin.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.add.zones') }}">
                            @csrf

                            <!-- Zona adı -->
                            <div class="mb-3">
                                <label class="form-label">Zona adı</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="A, B, C"
                                    value="{{ old('name') }}"
                                    required
                                >
                            </div>

                            <!-- Zona tipi -->
                            <div class="mb-3">
                                <label class="form-label">Zona tipi</label>
                                <select name="type" class="form-select" required>
                                    <option value="">Seçin</option>
                                    <option value="standing" {{ old('type') == 'standing' ? 'selected' : '' }}>
                                        Ayaqüstü
                                    </option>
                                    <option value="seated" {{ old('type') == 'seated' ? 'selected' : '' }}>
                                        Oturacaqlı
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">
                                Zona əlavə et
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
