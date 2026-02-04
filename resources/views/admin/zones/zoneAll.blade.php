@extends('admin.layout')

@section('content')
    <div class="container mt-4">

        <a href="{{ route('admin.zones.create') }}" class="btn btn-success mb-3">
            + Yeni Zona
        </a>

        @foreach($zones as $zone)
            <div class="card mb-3">
                <div class="card-body">

                    <strong>{{ $zone->name }}</strong>
                    <small class="text-muted">({{ $zone->type }})</small>

                    @if($zone->type === 'standing')
                        <div>Qiymət: {{ $zone->price }} ₼</div>
                        <div>Kapasite: {{ $zone->max_capacity }}</div>
                    @else
                        <table class="table table-sm mt-2">
                            <thead>
                            <tr>
                                <th>Sıra</th>
                                <th>Yer</th>
                                <th>Qiymət</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($zone->seats as $seat)
                                <tr>
                                    <td>{{ $seat->row }}</td>
                                    <td>{{ $seat->count }}</td>
                                    <td>{{ $seat->price }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif

                    <div class="mt-2 d-flex gap-2">
                        <a href="{{ route('admin.zones.edit', $zone->id) }}"
                           class="btn btn-warning btn-sm">Dəyiş</a>

                        <form method="POST"
                              action="{{ route('admin.zones.destroy', $zone->id) }}"
                              onsubmit="return confirm('Silmək istədiyinizə əminsiniz?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Sil</button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach

    </div>
@endsection
