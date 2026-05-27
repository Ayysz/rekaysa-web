<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Projects;
use Datatables;

class ProjectController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Projects::all();

        return view('pages.admin.project.index', [
            'projects' => $projects,
        ]);
    }

    public function getTechnologies()
    {
        return Projects::pluck('technology')->unique()->toArray();
    }

    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        return view('pages.admin.project.create', [
            'technologies' => $this->getTechnologies(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'technology'  => 'required|string|max:255',
                'status'      => 'required|string|max:255',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->hasFile('image')) {
                // Simpan ke disk 'public' agar bisa diakses via web
                $validated['image'] = $request->file('image')->store('img', 'public_images');
            }

            Projects::create($validated);

            return redirect()->route('admin.project.index')
                ->with('success', 'Data project berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error($e->getTraceAsString());
            Log::error($e->getMessage());
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.')->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        try {
            Log::info("Edit Project $id");
            $project = Projects::findOrFail($id);
            return view('pages.admin.project.edit', [
                'project' => $project,
                'technologies' => $this->getTechnologies(),
            ]);
        } catch (\Throwable $th) {
            return redirect()
                    ->back()
                    ->with('error', $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, int $id)
    {
        try {
            $project = Projects::findOrFail($id);

            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'technology'  => 'required|string|max:255',
                'status'      => 'required|string|max:255',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($project->image) {
                    Storage::disk('public_images')->delete($project->image);
                }
                $validated['image'] = $request->file('image')->store('img', 'public_images');
            }
            // Jika tidak ada upload baru, 'image' tidak akan ada di $validated
            // sehingga field image di DB tidak akan tertimpa.

            $project->update($validated);

            return redirect()->route('admin.project.index')
                ->with('success', 'Data project berhasil diperbarui.');
        } catch (\Throwable $e) {
            \Log::error($e->getMessage());
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $project = Projects::findOrFail($id);
        if ($project->image) {
            Storage::disk('public_images')->delete($project->image);
        }
        $project->delete();
        return redirect()
                ->route('admin.project.index')
                ->with('success', 'Data Projects Berhasil Dihapus');
    }

    public function exportsPDF()
    {
        try {
            $datas = Projects::all();

            $pdf = Pdf::loadView('pages.exports.project', ["projects" => $datas]);

            $currentDate = date('Y-m-d');
            $pdf->setOption('title', "Laporan Projects - $currentDate");
            return $pdf->download("laporan_projects-$currentDate.pdf");
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('error', $th->getMessage());
        }
    }
}
