<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Konsert Zonaları</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .zone-card { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; }
        .zone-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .zone-body input { margin-bottom: 10px; width: 120px; }
    </style>
</head>
<body class="p-4">

<h2>Konsert Zonaları</h2>

<form action="#" method="POST">
    <!-- CSRF token lazım Laravel üçün -->

    <!-- VIP 1 -->
    <div class="zone-card">
        <div class="zone-header">
            <strong>VIP 1</strong>
            <label>
                <input type="checkbox" name="zones[1][is_active]" checked> Aktiv
            </label>
        </div>
        <div class="zone-body">
            <label>Sıra sayı:</label>
            <input type="number" name="zones[1][row_count]" value="5" min="1" max="5"><br>

            <label>Tutum:</label>
            <input type="number" name="zones[1][capacity]" value="200" readonly><br>

            <label>Qiymət:</label>
            <input type="number" name="zones[1][price]" value="150">
        </div>
    </div>

    <!-- VIP 2 -->
    <div class="zone-card">
        <div class="zone-header">
            <strong>VIP 2</strong>
            <label>
                <input type="checkbox" name="zones[2][is_active]" checked> Aktiv
            </label>
        </div>
        <div class="zone-body">
            <label>Sıra sayı:</label>
            <input type="number" name="zones[2][row_count]" value="6" min="1" max="6"><br>

            <label>Tutum:</label>
            <input type="number" name="zones[2][capacity]" value="240" readonly><br>

            <label>Qiymət:</label>
            <input type="number" name="zones[2][price]" value="120">
        </div>
    </div>

    <!-- Ayaqüstü -->
    <div class="zone-card">
        <div class="zone-header">
            <strong>Ayaqüstü</strong>
            <label>
                <input type="checkbox" name="zones[3][is_active]" checked> Aktiv
            </label>
        </div>
        <div class="zone-body">
            <label>Tutum:</label>
            <input type="number" name="zones[3][capacity]" value="500"><br>

            <label>Qiymət:</label>
            <input type="number" name="zones[3][price]" value="50">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Yadda saxla</button>
</form>

</body>
</html>
