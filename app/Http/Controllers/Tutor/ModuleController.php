<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Module;
use App\Models\Course;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::whereHas('course', fn($q) => $q->where('tutor_id', auth()->id()))
                         ->with('course')
                         ->get();

        return view('tutor.modules.index', compact('modules'));
    }

    public function create()
    {
        $courses = Course::where('tutor_id', auth()->id())->get();
        return view('tutor.modules.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:video,pdf,text',
            'content_url' => 'nullable|string',
            'content_file'=> 'nullable|file',
            'order_index' => 'nullable|integer',
            'duration'    => 'nullable|integer',
            'is_required' => 'nullable|boolean',
        ]);

        $fileName = null;

        // VALIDASI SESUAI TIPE
        if (in_array($request->type, ['video','pdf'])) {

            $request->validate([
                'content_file' => $request->type === 'video'
                    ? 'required|mimes:mp4|max:512000'
                    : 'required|mimes:pdf|max:51200',
            ]);

            // SLUG + TIMESTAMP
            $baseName = Str::slug($request->content_url ?? $request->title);
            $extension = $request->file('content_file')->getClientOriginalExtension();
            $fileName = $baseName . '-' . time() . '.' . $extension;

            // CEK DUPLIKASI
            if (Storage::disk('public')->exists('modules/'.$fileName)) {
                return back()->withErrors([
                    'content_file' => 'File dengan nama tersebut sudah ada.'
                ]);
            }

            // SIMPAN FILE
            $request->file('content_file')
                    ->storeAs('modules', $fileName, 'public');
        }

        Module::create([
            'course_id'   => $request->course_id,
            'title'       => $request->title,
            'type'        => $request->type,
            'content_url' => $fileName,
            'order_index' => $request->order_index ?? 0,
            'duration'    => $request->duration,
            'is_required' => $request->boolean('is_required'),
        ]);

        return redirect()
            ->route('tutor.modules.index')
            ->with('success', 'Module berhasil dibuat.');
    }

    public function edit(Module $module)
    {
        $this->authorize('update', $module);
        $courses = Course::where('tutor_id', auth()->id())->get();
        return view('tutor.modules.edit', compact('module', 'courses'));
    }

    public function update(Request $request, Module $module)
    {
        // 1. VALIDASI
        $validated = $request->validate([
            'course_id'     => 'required|exists:courses,id',
            'title'         => 'required|string|max:255',
            'type'          => 'required|in:video,pdf,text',
            'content_url'   => 'nullable|string|max:255',
            'content_file'  => 'nullable|file|mimes:mp4,pdf',
            'order_index'   => 'nullable|integer',
            'duration'      => 'nullable|integer',
            'is_required'   => 'nullable|boolean',
        ]);

        $contentUrl = $module->content_url; // default: pakai yang lama

        // 2. JIKA ADA FILE BARU DI-UPLOAD
        if ($request->hasFile('content_file')) {

            // Validasi tambahan sesuai tipe
            if (
                ($request->type === 'video' && $request->file('content_file')->getClientOriginalExtension() !== 'mp4') ||
                ($request->type === 'pdf'   && $request->file('content_file')->getClientOriginalExtension() !== 'pdf')
            ) {
                return back()->withErrors([
                    'content_file' => 'Tipe file tidak sesuai dengan tipe modul.',
                ]);
            }

            // HAPUS FILE LAMA JIKA ADA
            if ($module->content_url && Storage::disk('public')->exists('modules/'.$module->content_url)) {
                Storage::disk('public')->delete('modules/'.$module->content_url);
            }

            // 3. AUTO RENAME (slug + timestamp)
            $extension = $request->file('content_file')->getClientOriginalExtension();
            $baseName  = $request->content_url
                ? Str::slug($request->content_url)
                : Str::slug($request->title);

            $fileName = $baseName . '-' . time() . '.' . $extension;

            // 4. SIMPAN FILE
            $request->file('content_file')
                    ->storeAs('modules', $fileName, 'public');

            $contentUrl = $fileName;
        }

        // 5. UPDATE DATA
        $module->update([
            'course_id'   => $validated['course_id'],
            'title'       => $validated['title'],
            'type'        => $validated['type'],
            'content_url' => $contentUrl,
            'order_index' => $validated['order_index'] ?? 0,
            'duration'    => $validated['duration'],
            'is_required' => $request->boolean('is_required'),
        ]);

        return redirect()
            ->route('tutor.modules.index')
            ->with('success', 'Modul berhasil diperbarui');
    }

    public function destroy(Module $module)
    {
        $this->authorize('delete', $module);
        $module->delete();
        return redirect()->route('tutor.modules.index')->with('success', 'Module berhasil dihapus');
    }

    public function show(Module $module)
    {
        // Optional: keamanan tutor
        if ($module->course->tutor_id !== auth()->id()) {
            abort(403);
        }

        $module->load(['course', 'quizzes']);

        return view('tutor.modules.show', compact('module'));
    }

}
