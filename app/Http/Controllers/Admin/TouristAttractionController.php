<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Models\TouristAttraction;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Jobs\PreCalculateRecommendations;

class TouristAttractionController extends Controller
{
    public function index()
    {
        $attraction = TouristAttraction::where('admin_id', Auth::guard('admin')->id())->first();
        $isSubmitted = $attraction ? true : false;

        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);

        return view('admin.manage_tourist_attraction', [    
            'touristAttraction' => $attraction,
            'tourist_attraction_name' => $attraction ? ($attraction->tourist_attraction_name ?? '-') : null,
            'hero_image' => $attraction ? ($attraction->hero_image ?? '-') : null,
            'description' => $attraction ? ($attraction->description ?? '-') : null,
            'location' => $attraction ? ($attraction->location ?? '-') : null,
            'latitude' => $attraction ? ($attraction->latitude ?? '-') : null,
            'longitude' => $attraction ? ($attraction->longitude ?? '-') : null,
            'category' => $attraction && $attraction->category ? json_decode($attraction->category) : [],   
            'facilities' => $attraction && $attraction->facilities ? implode(', ', json_decode($attraction->facilities)) : ($isSubmitted ? '-' : null),            
            'tourist_attraction_photos' => $attraction->tourist_attraction_photos ?? '[]',
            'tourist_attraction_videos' => $attraction->tourist_attraction_videos ?? '[]',
            'isSubmitted' => $isSubmitted,
            'admin' => $admin,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tourist_attraction_name' => 'required|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'description' => 'required|string|max:10000',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'category' => 'required|array',
            'facilities' => 'required|string|max:1000',
            'tourist_attraction_photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tourist_attraction_videos.*' => 'nullable|file|mimetypes:video/mp4,video/mpeg|max:10240',
        ]);

        $description = $request->input('description');
        $description = strip_tags($description, '<p><strong><em><br><ul><ol><li>'); // Filter tag HTML

        $facilitiesArray = array_map('trim', explode(',', $validated['facilities'])); 
        $categoryArray = $request->input('category', []);

        $adminId = Auth::guard('admin')->id();
        if (!$adminId) {
            return redirect()->back()->withErrors(['error' => 'Admin ID tidak ditemukan.']);
        }

        $heroImagePath = $request->file('hero_image')->store('images/tourist_attractions/hero', 'public');

        $photoPaths = [];
        if ($request->hasFile('tourist_attraction_photos')) {
            foreach ($request->file('tourist_attraction_photos') as $photo) {
                $photoPaths[] = $photo->store('images/tourist_attractions/photos', 'public');
            }
        }

        $videoPaths = [];
        if ($request->hasFile('tourist_attraction_videos')) {
            foreach ($request->file('tourist_attraction_videos') as $video) {
                $videoPaths[] = $video->store('images/tourist_attractions/videos', 'public');
            }
        }

        try {
            TouristAttraction::create([
                'admin_id' => $adminId,
                'tourist_attraction_name' => $validated['tourist_attraction_name'],
                'hero_image' => $heroImagePath, 
                'description' => $description,
                'location' => $validated['location'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'category' => json_encode($categoryArray),
                'facilities' => json_encode($facilitiesArray),
                'tourist_attraction_photos' => json_encode($photoPaths),
                'tourist_attraction_videos' => json_encode($videoPaths),
            ]);
    
            return redirect()->route('admin.tourist_attraction.index')->with('success', 'Data objek wisata berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambah data objek wisata: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $touristAttraction = TouristAttraction::findOrFail($id);
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);
        $deletedPhotos = session('deleted_photos', []);  
        $deletedVideos = session('deleted_videos', []);  

        return view('admin.edit_tourist_attraction', [
            'touristAttraction' => $touristAttraction,
            'tourist_attraction_name' => $touristAttraction->tourist_attraction_name,
            'hero_image' => $touristAttraction->hero_image,
            'description' => $touristAttraction->description,
            'location' => $touristAttraction->location,
            'latitude' => $touristAttraction->latitude,
            'longitude' => $touristAttraction->longitude,
            'category' => $touristAttraction && $touristAttraction->category ? json_decode($touristAttraction->category) : [], 
            'facilities' => $touristAttraction->facilities ? implode(', ', json_decode($touristAttraction->facilities, true)) : '',  
            'tourist_attraction_photos' => $touristAttraction->tourist_attraction_photos,
            'tourist_attraction_videos' => $touristAttraction->tourist_attraction_videos, 
            'admin' => $admin,
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'tourist_attraction_name' => 'required|string|max:255',
                'hero_image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
                'description' => 'required|string',
                'location' => 'required|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'category' => 'required|array',
                'facilities' => 'required|string|max:1000', 
                'tourist_attraction_photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'tourist_attraction_videos.*' => 'nullable|file|mimetypes:video/mp4,video/mpeg|max:10240',
            ], [
                'tourist_attraction_name.required' => 'Nama objek wisata harus diisi.',
                'description.required' => 'Deskripsi harus diisi.',
                'location.required' => 'Lokasi harus diisi.',
                'category.required' => 'Kategori harus dipilih.',
                'facilities.required' => 'Fasilitas harus diisi.',
                'hero_image.image' => 'Gambar latar harus berupa file gambar.',
                'hero_image.mimes' => 'Gambar latar harus berformat jpeg, png, atau jpg.',
                'hero_image.max' => 'Ukuran gambar latar maksimal 2MB.',
                'tourist_attraction_photos.*.max' => 'Ukuran setiap foto tidak boleh melebihi 2MB.',
                'tourist_attraction_photos.*.image' => 'File harus berupa gambar.',
                'tourist_attraction_photos.*.mimes' => 'Foto harus berformat jpeg, png, atau jpg.'
            ]);

            
            $attraction = TouristAttraction::findOrFail($id);

            
            $oldDescription = $attraction->description;

            
            $currentPhotos = json_decode($attraction->tourist_attraction_photos, true) ?? [];
            $currentVideos = json_decode($attraction->tourist_attraction_videos, true) ?? [];

            // Hapus foto yang ditandai
            $deletedPhotos = $request->input('deleted_photos', []);
            if (!empty($deletedPhotos)) {
                foreach ($deletedPhotos as $photo) {
                    Storage::disk('public')->delete($photo);
                }
                $currentPhotos = array_values(array_diff($currentPhotos, $deletedPhotos));
            }

            // Hapus video yang ditandai
            $deletedVideos = $request->input('deleted_videos', []);
            if (!empty($deletedVideos)) {
                foreach ($deletedVideos as $video) {
                    Storage::disk('public')->delete($video);
                }
                $currentVideos = array_values(array_diff($currentVideos, $deletedVideos));
            }

            // Proses hero image
            if ($request->has('deleted_images')) {
                // Hapus hero image lama jika ada
                if ($attraction->hero_image) {
                    Storage::disk('public')->delete($attraction->hero_image);
                }
                $attraction->hero_image = null;
            }

            // Upload hero image baru
            if ($request->hasFile('hero_image')) {
                $heroImagePath = $request->file('hero_image')->store('images/tourist_attractions/hero', 'public');
                $attraction->hero_image = $heroImagePath;
            }

            // Proses foto tambahan
            if ($request->hasFile('tourist_attraction_photos')) {
                $photoPaths = [];
                foreach ($request->file('tourist_attraction_photos') as $photo) {
                    $photoPaths[] = $photo->store('images/tourist_attractions/photos', 'public');
                }
                $currentPhotos = array_merge($currentPhotos, $photoPaths);
            }

            // Proses video tambahan
            if ($request->hasFile('tourist_attraction_videos')) {
                $videoPaths = [];
                foreach ($request->file('tourist_attraction_videos') as $video) {
                    $videoPaths[] = $video->store('images/tourist_attractions/videos', 'public');
                }
                $currentVideos = array_merge($currentVideos, $videoPaths);
            }

            // Proses fasilitas
            $description = strip_tags($request->input('description'), '<p><strong><em><br><ul><ol><li>');
            $categoryArray = $request->input('category', []);
            $facilitiesArray = array_map('trim', explode(',', $validated['facilities']));

            // Update data objek wisata
            $attraction->update([
                'tourist_attraction_name' => $validated['tourist_attraction_name'],
                'description' => $description,
                'location' => $validated['location'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'category' => json_encode($categoryArray),
                'facilities' => json_encode($facilitiesArray),
                'tourist_attraction_photos' => json_encode($currentPhotos),
                'tourist_attraction_videos' => json_encode($currentVideos),
            ]);

            // Cek apakah deskripsi telah diubah
            if ($oldDescription !== $attraction->description) {
                // Hapus cache yang ada untuk objek wisata ini
                Cache::forget("recommendations_for_attraction_{$id}");

                // Dispatch job untuk menghitung ulang rekomendasi
                PreCalculateRecommendations::dispatch($attraction->id);
            }

            // Redirect dengan pesan sukses
            return redirect()->route('admin.tourist_attraction.index')
                ->with('success', 'Data objek wisata berhasil diperbarui!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tangkap error validasi
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian formulir.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data objek wisata. Silakan coba lagi.');
        }
    } 

}
