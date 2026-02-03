<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use Illuminate\Http\Request;

class AlamatPengirimanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $alamat = AlamatPengiriman::where('user_id', $user->id)->paginate(10);

        return view('alamat_pengiriman.index', [
            'title' => 'Alamat Pengiriman',
            'itemalamatpengiriman' => $alamat,
        ])->with('no', ($request->input('page', 1) - 1) * 10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required',
            'no_tlp' => 'required',
            'alamat' => 'required',
            'provinsi' => 'required',
            'kota' => 'required',
            'kecamatan' => 'required',
            'kelurahan' => 'required',
            'kodepos' => 'required',
        ]);

        $data = $request->all();
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'utama';

        $alamat = AlamatPengiriman::create($data);

        AlamatPengiriman::where('id', '!=', $alamat->id)
            ->update(['status' => 'tidak']);

        return back()->with('success', 'Alamat pengiriman berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        $alamat = AlamatPengiriman::findOrFail($id);
        $alamat->update(['status' => 'utama']);
        AlamatPengiriman::where('id', '!=', $id)->update(['status' => 'tidak']);

        return back()->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        AlamatPengiriman::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
