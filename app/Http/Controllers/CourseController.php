<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'tutor_id' => 'required|integer',
            'description' => 'nullable|string',
            'thumbnail_url' => 'nullable|string',
        ]);

        // Gunakan thumbnail default jika kosong
        $data = $request->all();
        if(empty($data['thumbnail_url'])){
            $data['thumbnail_url'] = asset('assets/logo.png');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Kursus berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $categories = Category::all();
        return view('courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'tutor_id' => 'required|integer',
            'description' => 'nullable|string',
            'thumbnail_url' => 'nullable|string',
        ]);

        $data = $request->all();
        if(empty($data['thumbnail_url'])){
            $data['thumbnail_url'] = asset('assets/logo.png');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Kursus berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Kursus berhasil dihapus!');
    }
    public function updateStatus(Request $request, Course $course)
    {
        $request->validate([
            'status' => 'required|in:draft,published',
        ]);

        $course->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status kursus berhasil diperbarui.');
    }

}
