<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Satu controller untuk seluruh menu "Kelola Data" admin.
 * Konfigurasi tiap menu ada di config/crud.php.
 */
class CrudController extends Controller
{
    private function cfg(string $r): array
    {
        return config("crud.$r") ?? abort(404);
    }

    private function fileFields(array $c): array
    {
        return array_values(array_filter($c['fields'], fn ($f) => in_array($f['t'], ['image', 'file'])));
    }

    private function save(Request $q, string $r, array $c, $item)
    {
        $rules = [];
        foreach ($c['fields'] as $f) {
            $isFile = in_array($f['t'], ['image', 'file']);
            $needed = !empty($f['req']) && !($item && $item->{$f['n']});
            $rules[$f['n']] = $isFile ? ($needed ? 'required|' : 'nullable|') . $f['r'] : $f['r'];
        }
        $data = $q->validate($rules);

        foreach ($this->fileFields($c) as $f) {
            unset($data[$f['n']]);
            if ($q->hasFile($f['n'])) {
                if ($item && $item->{$f['n']}) {
                    Storage::disk('public')->delete($item->{$f['n']});
                }
                $data[$f['n']] = $q->file($f['n'])->store($r, 'public');
            }
        }
        $item ? $item->update($data) : $c['model']::create($data);
    }

    public function index(string $r)
    {
        $c = $this->cfg($r);
        if (!empty($c['single'])) {
            return view('admin.crud.form', ['r' => $r, 'c' => $c, 'item' => $c['model']::first()]);
        }
        return view('admin.crud.index', ['r' => $r, 'c' => $c, 'items' => $c['model']::latest('id')->paginate(10)]);
    }

    public function create(string $r)
    {
        $c = $this->cfg($r);
        abort_if(!empty($c['readonly']) || !empty($c['single']), 404);
        return view('admin.crud.form', ['r' => $r, 'c' => $c, 'item' => null]);
    }

    public function store(Request $q, string $r)
    {
        $c = $this->cfg($r);
        abort_if(!empty($c['readonly']), 404);
        $single = !empty($c['single']);
        $this->save($q, $r, $c, $single ? $c['model']::first() : null);
        return redirect()->route('admin.index', $r)->with('ok', 'Data berhasil disimpan.');
    }

    public function edit(string $r, int $id)
    {
        $c = $this->cfg($r);
        abort_if(!empty($c['readonly']) || !empty($c['single']), 404);
        return view('admin.crud.form', ['r' => $r, 'c' => $c, 'item' => $c['model']::findOrFail($id)]);
    }

    public function update(Request $q, string $r, int $id)
    {
        $c = $this->cfg($r);
        abort_if(!empty($c['readonly']) || !empty($c['single']), 404);
        $this->save($q, $r, $c, $c['model']::findOrFail($id));
        return redirect()->route('admin.index', $r)->with('ok', 'Data berhasil diperbarui.');
    }

    public function destroy(string $r, int $id)
    {
        $c = $this->cfg($r);
        abort_if(!empty($c['single']), 404);
        $item = $c['model']::findOrFail($id);
        foreach ($this->fileFields($c) as $f) {
            if ($item->{$f['n']}) {
                Storage::disk('public')->delete($item->{$f['n']});
            }
        }
        $item->delete();
        return back()->with('ok', 'Data berhasil dihapus.');
    }
}
