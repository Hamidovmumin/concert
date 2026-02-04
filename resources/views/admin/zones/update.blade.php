@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <div class="card">
            <div class="card-body">

                <form method="POST"
                      action="{{ isset($zone)
            ? route('admin.zones.update', $zone->id)
            : route('admin.zones') }}">

                    @csrf
                    @isset($zone)
                        @method('PUT')
                    @endisset

                    <select name="type" id="zone-type" class="form-select mb-3">
                        <option value="">Seçin</option>
                        <option value="standing" {{ old('type', $zone->type ?? '')=='standing'?'selected':'' }}>
                            Ayaqüstü
                        </option>
                        <option value="seated" {{ old('type', $zone->type ?? '')=='seated'?'selected':'' }}>
                            Seated
                        </option>
                    </select>

                    {{-- STANDING --}}
                    <div id="standing">
                        <input class="form-control mb-2" name="name"
                               value="{{ old('name',$zone->name ?? '') }}" placeholder="Zona adı">

                        <input class="form-control mb-2" name="price"
                               value="{{ old('price',$zone->price ?? '') }}" placeholder="Qiymət">

                        <input class="form-control mb-2" name="max_capacity"
                               value="{{ old('max_capacity',$zone->max_capacity ?? '') }}" placeholder="Kapasite">
                    </div>

                    {{-- SEATED --}}
                    <div id="seated">
                        <input class="form-control mb-2" name="name"
                               value="{{ old('name',$zone->name ?? '') }}" placeholder="Zona adı">

                        <div id="rows">
                            @isset($zone)
                                @foreach($zone->seats as $i=>$seat)
                                    <div class="row mb-2">
                                        <input class="col" name="rows[{{ $i }}][name]" value="{{ $seat->row }}">
                                        <input class="col" name="rows[{{ $i }}][price]" value="{{ $seat->price }}">
                                        <input class="col" name="rows[{{ $i }}][count]" value="{{ $seat->count }}">
                                    </div>
                                @endforeach
                            @endisset
                        </div>

                        <button type="button" id="addRow" class="btn btn-sm btn-primary">
                            + sıra
                        </button>
                    </div>

                    <button class="btn btn-success mt-3">Yadda saxla</button>
                </form>

            </div>
        </div>
    </div>

    <script>
        let type = document.getElementById('zone-type');
        let standing = document.getElementById('standing');
        let seated = document.getElementById('seated');
        let index = {{ isset($zone) ? $zone->seats->count() : 0 }};

        function toggle(){
            standing.style.display = type.value==='standing' ? 'block':'none';
            seated.style.display = type.value==='seated' ? 'block':'none';
        }
        toggle();
        type.addEventListener('change',toggle);

        document.getElementById('addRow').onclick = function(){
            document.getElementById('rows').insertAdjacentHTML('beforeend',`
        <div class="row mb-2">
            <input class="col" name="rows[${index}][name]" placeholder="Row adı (A, B...)">
            <input class="col" name="rows[${index}][price]" placeholder="Qiymet">
            <input class="col" name="rows[${index}][count]" placeholder="Yer sayı">
        </div>
    `);
            index++;
        }
    </script>
@endsection
