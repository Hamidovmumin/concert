@extends('admin.layout')

@section('title', 'Yeni Konsert əlavə et')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">{{ $concert->title }} üzərində deyişiklik etmek</h4>
                    </div>

                    <div class="card-body">

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.concerts.update',$concert->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">Konsert Adı</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title',$concert->title) }}">
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label">Tarix</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror"
                                       id="date" name="date" value="{{ old('date',$concert->date) }}">
                                @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="time" class="form-label">Saat</label>
                                <input type="time" class="form-control @error('time') is-invalid @enderror"
                                       id="time" name="time" value="{{ old('time',$concert->time) }}">
                                @error('time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="venue" class="form-label">Məkan</label>
                                <input type="text" class="form-control @error('venue') is-invalid @enderror"
                                       id="venue" name="venue" value="{{ old('venue',$concert->venue) }}">
                                @error('venue')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="zona" class="form-label">Zona</label>
                                <select id="zona" name="zona" class="form-control @error('zona') is-invalid @enderror">
                                    <option value="">Zona seçin</option>
                                    @foreach($zones as $zone)
                                        <option value="{{ $zone->id }}"
                                            {{ old('zona', $concert->zone_id) == $zone->id ? 'selected' : '' }}>
                                            {{ $zone->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('zona')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Yenilə</button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
