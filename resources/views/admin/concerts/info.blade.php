@extends('admin.layout')

@section('title', $concert->title)

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-3">{{ $concert->title }}</h2>

                <p class="mb-1"><strong>Tarix:</strong> {{ $concert->date }}</p>
                <p class="mb-3"><strong>Məkan:</strong> {{ $concert->venue }}</p>
                <p class="mb-3"><strong>Zona:</strong> {{ $concert->zones->name ?? '-' }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.concerts.zones', $concert->id) }}" class="btn btn-primary">
                        Zonaları idarə et
                    </a>

                    <a href="#" class="btn btn-outline-secondary">Satışları izləyin</a>
                </div>
            </div>
        </div>
    </div>
@endsection

