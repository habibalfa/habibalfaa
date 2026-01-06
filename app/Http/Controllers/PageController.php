<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use Exception;

class PageController extends Controller
{
    public function index()
    {
        $page = Page::all();
        return view('backend.content.page.list', compact('page'));
    }

    public function tambah()
    {
        return view('backend.content.page.formTambah');
    }

    public function prosesTambah(Request $request)
    {
        $this->validate($request, [
            'judul_page' => 'required',
            'isi_page' => 'required',
        ]);

        $page = new Page();
        $page->judul_page = $request->judul_page;
        $page->isi_page = $request->isi_page;
        $page->status_page = 1;

        try {
            $page->save();
            return redirect(route('page.index'))->with('pesan', ['success', 'Berhasil Tambah Page']);
        } catch (\Exception $e) {
            return redirect(route('page.index'))->with('pesan', ['danger', 'Gagal Tambah Page']);
        }
    }

    public function ubah($id_page)
    {
        $page = Page::findOrFail($id_page);
        return view('backend.content.page.formUbah', compact('page'));
    }

    public function prosesUbah(Request $request)
    {
        $this->validate($request, [
            'id_page' => 'required',
            'judul_page' => 'required',
            'isi_page' => 'required',
            'status_page' => 'required',

        ]);

        $page = Page::findOrFail($request->id_page);
        $page->judul_page = $request->judul_page;
        $page->isi_page = $request->isi_page;
        $page->status_page = $request->status_page;

        try {
            $page->save();
            return redirect(route('page.index'))->with('pesan', ['success', 'Berhasil Ubah Kategori']);
        } catch (\Exception $e) {
            return redirect(route('page.index'))->with('pesan', ['danger', 'Gagal Ubah Kategori']);
        }
    }

    public function hapus($id_page)
    {
        $page = Page::findOrFail($id_page);

        try {
            $page->delete();
            return redirect(route('page.index'))->with('pesan', ['success', 'Berhasil Hapus Page']);
        } catch (\Exception $e) {
            return redirect(route('page.index'))->with('pesan', ['danger', 'Gagal Hapus Page']);
        }
    }
}
