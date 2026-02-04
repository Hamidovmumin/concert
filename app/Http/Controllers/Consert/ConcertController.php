<?php

namespace App\Http\Controllers\Consert;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Zone;
use Illuminate\Http\Request;

class ConcertController extends Controller
{

    public function zones(Concert $concert)
    {
        $concert->load('zones');
        return view('admin.zones.index', compact('concert'));
    }

    public function index(){
        $concerts = Concert::all();
        return view('admin.concerts.index', compact('concerts'));
    }

    public function info(Concert $concert){
        return view('admin.concerts.info', compact('concert'));
    }

    public function create(){
        $zones = Zone::all();
        return view('admin.concerts.create', compact('zones'));
    }

    public function edit(Concert $concert)
    {
        $zones = Zone::all();
        return view('admin.concerts.edit', compact('concert', 'zones'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'venue' => 'required|string|max:255',
            'zona' => 'required|exists:zones,id',
        ]);

        $concert = Concert::findOrFail($id);

        $concert->update([
            'title'   => $request->title,
            'date'    => $request->date,
            'time'    => $request->time,
            'venue'   => $request->venue,
            'zone_id' => $request->zona,
        ]);

        return redirect()
            ->route('admin.concerts')
            ->with('success', 'Konsert uğurla yeniləndi');
    }

    public function destroy($id){
        $concerts=Concert::findOrFail($id);
        $concerts->delete();
        return redirect()->route('admin.concerts')->with('success', 'Konsert uğurla silindi.');;
    }

    public function store(Request $request){
        if($request->isMethod('post')){
            $request->validate([
                'title' => 'required|string|max:255',
                'date' => 'required|date',
                'time' => 'required',
            ]);


            Concert::create([
                'title' => $request->title,
                'date' => $request->date,
                'time' => $request->time,
            ]);
            return redirect()->route('admin.dashboard')->with('success', 'Konsert uğurla əlavə edildi!');
        }
        return redirect()->route('admin.concerts.create')->with('success', 'Konserti əlave etmek mümkün deyil!');
    }
}
