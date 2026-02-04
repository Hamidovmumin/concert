<?php

namespace App\Http\Controllers\Zone;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Zone;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ZoneController extends Controller
{
    public function zoneAll()
    {
        $zones = Zone::all();
        return view('admin.zones.zoneAll', compact('zones'));
    }

    public function index($id)
    {
        $concert = Concert::with('zones.seats')->findOrFail($id);

        // Blade-ə göndəririk
        return view('admin.zones.index', compact('concert'));
    }

    public function create()
    {
        return view('admin.zones.create');
    }

    public function edit(Zone $zone)
    {
        $zone->load('seats');
        return view('admin.zones.update', compact('zone'));
    }

    public function update(Request $request, Zone $zone)
    {
        // 1. Zone-u update et
        $zone->update([
            'name'         => $request->name,
            'type'         => $request->type,
            'price'        => $request->type === 'standing' ? $request->price : null,
            'max_capacity' => $request->type === 'standing' ? $request->max_capacity : null,
        ]);

        // 2. Əgər SEATED-dirsə → köhnə seat-ləri sil
        if ($request->type === 'seated') {
            Seat::where('zone_id', $zone->id)->delete();

            // 3. Yenidən seat-lər əlavə et
            if ($request->rows) {
                foreach ($request->rows as $row) {
                    Seat::create([
                        'zone_id' => $zone->id,
                        'row'     => $row['name'],
                        'price'   => $row['price'],
                        'count'   => $row['count'],
                    ]);
                }
            }
        } else {
            // Əgər standing-ə çevrilibsə → seat-ləri tam sil
            Seat::where('zone_id', $zone->id)->delete();
        }

        return redirect()
            ->route('admin.zones')
            ->with('success', 'Zona yeniləndi');
    }

    public function destroy(Zone $zone)
    {
        Seat::where('zone_id', $zone->id)->delete();
        $zone->delete();

        return back()->with('success', 'Zona silindi');
    }


    public function store(Request $request)
    {
        if($request->isMethod('post')){
            $request->validate([
                'name' => 'required',
                'type' => 'required',
            ]);

            Zone::create($request->all());

        }
        return redirect()->route('admin.zones')->with('success', 'Zona əlavə olundu!');
    }


}
