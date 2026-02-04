@extends('admin.layout')

@section('content')

    <div class="container p-4">

        <h3 class="mb-4">Konsert Zonaları</h3>

        <form>

            <!-- ================= VIP BISTRO ================= -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>VIP Bistro</strong>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked
                               onchange="toggleZone(this, 'bistro-body')">
                    </div>
                </div>

                <div class="card-body" id="bistro-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">1 masanın max tutumu</label>
                            <input type="number" class="form-control"
                                   id="bistro-seat"
                                   placeholder="Məs: 2"
                                   oninput="updateBistroCapacity()">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Max masa sayı</label>
                            <input type="number" class="form-control"
                                   id="bistro-table-count"
                                   placeholder="Məs: 10"
                                   oninput="updateBistroCapacity()">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">1 masanın qiyməti</label>
                            <input type="number" class="form-control"
                                   placeholder="Məs: 300 AZN">
                        </div>

                    </div>

                    <div class="mt-3">
                        <strong>Ümumi tutum:</strong>
                        <span id="bistro-capacity">0</span> nəfər
                    </div>
                </div>
            </div>

            <!-- ================= AYAQÜSTÜ ================= -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Ayaqüstü zona</strong>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                               onchange="toggleZone(this, 'standing-body')">
                    </div>
                </div>

                <div class="card-body d-none" id="standing-body">
                    <div class="row g-2">
                        <div class="col">
                            <input type="number" class="form-control" placeholder="Tutum">
                        </div>
                        <div class="col">
                            <input type="number" class="form-control" placeholder="Qiymət">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= VIP ================= -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>VIP</strong>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked
                               onchange="toggleZone(this, 'vip-body')">
                    </div>
                </div>

                <div class="card-body" id="vip-body">
                    <button type="button" class="btn btn-sm btn-success mb-2"
                            onclick="addRow()">
                        + Sıra əlavə et
                    </button>

                    <div id="vip-rows"></div>
                </div>
            </div>

            <button class="btn btn-primary mt-3">Yadda saxla</button>

        </form>
    </div>

    <script>
        /* ON / OFF */
        function toggleZone(checkbox, bodyId) {
            document.getElementById(bodyId)
                .classList.toggle('d-none', !checkbox.checked);
        }

        /* ===== VIP BISTRO CAPACITY ===== */
        function updateBistroCapacity() {
            const seat = Number(document.getElementById('bistro-seat').value) || 0;
            const tables = Number(document.getElementById('bistro-table-count').value) || 0;

            document.getElementById('bistro-capacity').innerText = seat * tables;
        }

        /* ===== VIP (SIRA) ===== */
        function addRow() {
            const div = document.createElement('div');
            div.className = 'row g-2 align-items-center mb-2';

            div.innerHTML = `
        <div class="col">
            <input type="number" class="form-control" placeholder="Sıra">
        </div>
        <div class="col">
            <input type="number" class="form-control" placeholder="Tutum">
        </div>
        <div class="col">
            <input type="number" class="form-control" placeholder="Qiymət">
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-danger btn-sm"
                    onclick="this.closest('.row').remove()">
                Sil
            </button>
        </div>
    `;

            document.getElementById('vip-rows').appendChild(div);
        }
    </script>

@endsection
