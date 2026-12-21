<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $layanan = Layanan::with('images')->latest('layanan_id')->get();

        return view('admin.layanan.index', compact('layanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_layanan' => 'required|string|max:20|unique:layanan,kode_layanan',
            'nama_layanan' => 'required|string|max:100',
            'kategori' => 'required|in:Cuci Kiloan,Cuci Satuan,Dry Clean,Setrika Saja',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'durasi_jam' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string|max:500',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->validationMessages());

        $layanan = Layanan::create(collect($validated)->except('images')->all());
        $this->storeUploadedImages($request, $layanan);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Data Layanan Cuci baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $layanan = Layanan::with('images')->findOrFail($id);

        return view('admin.layanan.show', compact('layanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $layanan = Layanan::with('images')->findOrFail($id);

        return view('admin.layanan.edit', compact('layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $layanan = Layanan::with('images')->findOrFail($id);

        $validated = $request->validate([
            'kode_layanan' => 'required|string|max:20|unique:layanan,kode_layanan,'.$layanan->layanan_id.',layanan_id',
            'nama_layanan' => 'required|string|max:100',
            'kategori' => 'required|in:Cuci Kiloan,Cuci Satuan,Dry Clean,Setrika Saja',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'durasi_jam' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string|max:500',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer',
        ], $this->validationMessages('Kode layanan ini sudah dipakai oleh layanan lain.'));

        $layanan->update(collect($validated)->except(['images', 'delete_images'])->all());

        if (! empty($validated['delete_images'])) {
            $imagesToDelete = $layanan->images()
                ->whereIn('id', $validated['delete_images'])
                ->get();

            foreach ($imagesToDelete as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        $this->storeUploadedImages($request, $layanan);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Data Layanan Cuci berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $layanan = Layanan::with('images')->findOrFail($id);

        foreach ($layanan->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $layanan->delete();

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Data Layanan Cuci berhasil dihapus!');
    }

    /**
     * Simpan beberapa gambar layanan ke storage public dan tabel layanan_images.
     */
    private function storeUploadedImages(Request $request, Layanan $layanan): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $nextSortOrder = ((int) $layanan->images()->max('sort_order')) + 1;

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('layanan-images', 'public');

            $layanan->images()->create([
                'image_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'sort_order' => $nextSortOrder + $index,
            ]);
        }
    }

    /**
     * Pesan validasi terpusat untuk form layanan dan multiple upload gambar.
     *
     * @return array<string, string>
     */
    private function validationMessages(string $uniqueKodeMessage = 'Kode layanan ini sudah dipakai, gunakan kode lain.'): array
    {
        return [
            'kode_layanan.required' => 'Kode layanan wajib diisi.',
            'kode_layanan.unique' => $uniqueKodeMessage,
            'nama_layanan.required' => 'Nama layanan cuci wajib diisi.',
            'kategori.required' => 'Pilih kategori layanan yang valid.',
            'harga.required' => 'Tarif/harga layanan wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan hitung wajib diisi (misal: Kg, Pcs).',
            'durasi_jam.required' => 'Estimasi durasi pengerjaan wajib diisi.',
            'durasi_jam.integer' => 'Durasi pengerjaan harus berupa bilangan bulat.',
            'images.array' => 'Format daftar gambar tidak valid.',
            'images.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar layanan harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2 MB.',
        ];
    }
}
