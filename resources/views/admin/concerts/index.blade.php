@extends('admin.layout')

@section('title', 'Konsertlər')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Konsertlər</h2>
            <a href="{{ route('admin.concerts.create') }}" class="btn btn-success">Yeni Konsert əlavə et</a>
        </div>

        <!-- Success mesajı -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($concerts->isEmpty())
            <div class="alert alert-info">
                Hələ heç bir konsert əlavə olunmayıb.
            </div>
        @else
            <div class="list-group">
                @foreach($concerts as $concert)
                    <div class="list-group-item d-flex justify-content-between align-items-center">

                        <!-- Konsert adı və tarix -->
                        <a href="{{ route('admin.concerts.info', $concert->id) }}" class="text-decoration-none flex-grow-1">
                            <div>
                                <strong>{{ $concert->title }}</strong><br>
                                <small class="text-muted">{{ $concert->date }}</small>
                            </div>
                        </a>

                        <!-- Düzəliş və Sil düymələri -->
                        <div class="d-flex gap-2 ms-3">
                            <!-- Düzəliş -->
                            <a href="{{ route('admin.concerts.edit', $concert->id) }}" class="btn btn-sm btn-warning">Düzəliş</a>

                            <!-- Silmə formu -->
                            <form action="{{ route('admin.concerts.destroy',$concert->id) }}" method="POST"
                                  onsubmit="return confirm('Bu konserti və ona aid bütün zonaları silmək istədiyinizə əminsiniz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                            </form>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
