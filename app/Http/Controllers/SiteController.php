<?php

namespace App\Http\Controllers;

use App\Models\{Alumni, Berita, Ekstrakurikuler, Fasilitas, FormulirPendaftaran, Galeri, KontakSekolah, PesanKontak, Pengumuman, Prestasi, ProfilSekolah, StatistikSekolah};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteController extends Controller
{
    private function img(?string $path): ?string
    {
        return $path ? Storage::url($path) : null;
    }

    /** Tampilan kartu generik: tiap item dinormalkan ke title/meta/text/image/url/badge/icon. */
    private function cards(string $title, string $subtitle, $items, array $extra = [])
    {
        return view('guest.cards', array_merge(['title' => $title, 'subtitle' => $subtitle, 'cards' => $items], $extra));
    }

    public function home()
    {
        return view('guest.home', [
            'stat' => StatistikSekolah::first(),
            'profil' => ProfilSekolah::first(),
            'berita' => Berita::where('status', 'publish')->latest('tanggal')->take(3)->get(),
            'pengumuman' => Pengumuman::latest('tanggal')->take(3)->get(),
            'prestasi' => Prestasi::latest('tahun')->take(3)->get(),
            'ekskul' => Ekstrakurikuler::take(8)->get(),
        ]);
    }

    public function profil()
    {
        return view('guest.profil', ['profil' => ProfilSekolah::first(), 'kontak' => KontakSekolah::first()]);
    }

    public function fasilitas()
    {
        $items = Fasilitas::all()->map(fn ($m) => ['title' => $m->nama, 'text' => $m->deskripsi, 'image' => $this->img($m->foto)]);
        return $this->cards('Fasilitas Sekolah', 'Sarana dan prasarana penunjang kegiatan belajar.', $items);
    }

    public function prestasi()
    {
        $items = Prestasi::latest('tahun')->get()->map(fn ($m) => [
            'title' => $m->judul, 'badge' => trim("$m->tingkat • $m->tahun", ' •'), 'meta' => $m->kategori,
            'text' => "Peraih: $m->peraih" . ($m->keterangan ? " — $m->keterangan" : ''), 'image' => $this->img($m->foto), 'icon' => 'fa-trophy',
        ]);
        return $this->cards('Prestasi Sekolah & Siswa', 'Pencapaian di bidang akademik, vokasi, olahraga, dan seni.', $items);
    }

    public function ekskul()
    {
        $items = Ekstrakurikuler::all()->map(fn ($m) => [
            'title' => $m->nama, 'meta' => $m->jadwal, 'text' => trim(($m->deskripsi ?? '') . ($m->pembina ? "\nPembina: $m->pembina" : '')),
            'icon' => $m->icon, 'url' => route('berita', ['ekskul' => $m->id]), 'link' => 'Berita kegiatan',
        ]);
        return $this->cards('Ekstrakurikuler', 'Wadah bakat, kreativitas, dan karakter siswa.', $items);
    }

    public function berita(Request $q)
    {
        $list = Berita::where('status', 'publish')
            ->when($q->filled('q'), fn ($x) => $x->where('judul', 'like', '%' . $q->q . '%'))
            ->when($q->filled('ekskul'), fn ($x) => $x->where('ekstrakurikuler_id', $q->ekskul))
            ->latest('tanggal')->paginate(9)->withQueryString();
        $list->getCollection()->transform(fn ($m) => [
            'title' => $m->judul, 'meta' => $m->tanggal->translatedFormat('d F Y'), 'text' => str($m->isi)->limit(130),
            'image' => $this->img($m->gambar), 'url' => route('berita.show', $m), 'link' => 'Baca selengkapnya',
        ]);
        return $this->cards('Berita & Kegiatan', 'Kabar terbaru dari SMKS Yapim Balige.', $list, ['search' => true, 'paginate' => true]);
    }

    public function beritaShow(Berita $berita)
    {
        abort_unless($berita->status === 'publish', 404);
        return view('guest.berita-show', ['b' => $berita, 'lain' => Berita::where('status', 'publish')->where('id', '!=', $berita->id)->latest('tanggal')->take(3)->get()]);
    }

    public function pengumuman()
    {
        $items = Pengumuman::latest('tanggal')->get()->map(fn ($m) => [
            'title' => $m->judul, 'meta' => $m->tanggal->translatedFormat('d F Y'), 'text' => $m->isi,
            'url' => $this->img($m->file), 'link' => 'Unduh lampiran', 'icon' => 'fa-bullhorn',
        ]);
        return $this->cards('Pengumuman', 'Informasi resmi dari sekolah.', $items);
    }

    public function galeri()
    {
        $items = Galeri::latest('id')->get()->map(fn ($m) => ['title' => $m->judul, 'image' => $this->img($m->foto), 'meta' => $m->tanggal?->translatedFormat('d F Y')]);
        return $this->cards('Galeri Kegiatan', 'Dokumentasi kegiatan dan fasilitas sekolah.', $items);
    }

    public function alumni()
    {
        $items = Alumni::where('disetujui', 1)->get()->map(fn ($m) => [
            'title' => $m->nama, 'badge' => "Angkatan $m->angkatan", 'meta' => trim("$m->pekerjaan • $m->jalur_masuk", ' •'), 'text' => $m->testimoni, 'image' => $this->img($m->foto), 'icon' => 'fa-user-graduate',
        ]);
        return $this->cards('Alumni', 'Informasi alumni yang telah disetujui untuk dipublikasikan.', $items);
    }

    public function pendaftaran()
    {
        $f = FormulirPendaftaran::first();
        return view('guest.pendaftaran', ['f' => $f, 'url' => $this->img($f?->file)]);
    }

    public function kontak()
    {
        return view('guest.kontak', ['kontak' => KontakSekolah::first()]);
    }

    public function kontakKirim(Request $q)
    {
        PesanKontak::create($q->validate([
            'nama' => 'required|max:100', 'email' => 'nullable|email|max:150', 'subjek' => 'required|max:150', 'isi' => 'required|max:2000',
        ]));
        return back()->with('ok', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
