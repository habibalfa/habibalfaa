<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Kategori;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::with('kategori')->get();
        return view('backend.content.berita.list', compact('berita'));
    }

    public function tambah()
    {
        $kategori = Kategori::all();
        return view('backend.content.berita.formTambah', compact('kategori'));
    }

    public function prosesTambah(Request $request)
    {
        $this->validate($request, [
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'id_kategori' => 'required',
            'gambar_berita' => 'required'

        ]);

        if ($request->hasFile('gambar_berita')) {
            // Get the file from the request
            $file = $request->file('gambar_berita');
        
            // Define the file name (hashed name)
            $gambar_berita = $file->hashName();
        
            // Store the file in the 'public/img' directory
            $file->storeAs('public/img', $gambar_berita);
        
            // Create a new Berita instance and save the data
            $berita = new Berita();
            $berita->judul_berita = $request->judul_berita;
            $berita->isi_berita = $request->isi_berita;
            $berita->id_kategori = $request->id_kategori;
            $berita->gambar_berita = $gambar_berita;
        
            // Save the Berita instance to the database
            $berita->save();
        } else {
            // Handle the case where no file was uploaded
            // For example, you might set a default image or return an error
            return back()->with('error', 'Please upload an image.');
        }
        

        try {
            $berita->save();
            return redirect(route('berita.index'))->with('pesan', ['success', 'Berhasil Tambah Berita']);
        } catch (\Exception $e) {
            return redirect(route('berita.index'))->with('pesan', ['danger', 'Gagal Tambah Berita']);
        }
    }

    public function ubah($id_berita)
    {
        $berita = Berita::findOrFail($id_berita);
        $kategori = Kategori::all();
        return view('backend.content.berita.formUbah', compact('berita', 'kategori'));
    }

    public function prosesUbah(Request $request)
    {
        $this->validate($request, [
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'id_kategori' => 'required',

        ]);

        $berita = Berita::findOrFail($request->id_berita);
        $berita->judul_berita = $request->judul_berita;
        $berita->isi_berita = $request->isi_berita;
        $berita->id_kategori = $request->id_kategori;

        if ($request->hasFile('gambar_berita')) {
            $request->file('gambar_berita')->store('public/img');
            $gambar_berita = $request->file('gambar_berita')->hashName();
            $berita->gambar_berita = $gambar_berita;
        }

        try {
            $berita->save();
            return redirect(route('berita.index'))->with('pesan', ['success', 'Berhasil Ubah Berita']);
        } catch (\Exception $e) {
            return redirect(route('berita.index'))->with('pesan', ['danger', 'Gagal Ubah Berita']);
        }
    }

    public function hapus($id_berita)
    {
        $berita = Berita::findOrFail($id_berita);

        try {
            $berita->delete();
            return redirect(route('berita.index'))->with('pesan', ['success', 'Berhasil Hapus Berita']);
        } catch (\Exception $e) {
            return redirect(route('berita.index'))->with('pesan', ['danger', 'Gagal Hapus Berita']);
        }
    }
}
