<?php
namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Courses::where('teacher_id',auth()->id())->get();
        return view('teacher.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('teacher.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'duration'=>'required'
        ]);

        Courses::create([
            'teacher_id'=>auth()->id(),
            'title'=>$request->title,
            'description'=>$request->description,
            'duration'=>$request->duration
        ]);

        return redirect()->route('courses.index');
    }

    public function edit(string $id)
    {
        $course = Courses::findOrFail($id);
        if($course->teacher_id != auth()->id()) abort(403);
        return view('teacher.courses.edit', compact('course'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'duration'=>'required'
        ]);

        $course = Courses::findOrFail($id);
        if($course->teacher_id != auth()->id()) abort(403);

        $course->update($request->only('title','description','duration'));
        return redirect()->route('courses.index');
    }

    public function destroy(string $id)
    {
        $course = Courses::findOrFail($id);
        if($course->teacher_id != auth()->id()) abort(403);
        $course->delete();
        return redirect()->route('courses.index');
    }

    public function students(string $id)
    {
        $course = Courses::findOrFail($id);
        if($course->teacher_id != auth()->id()) abort(403);

        $students = Enrollment::where('course_id',$id)->with('student')->get();
        return view('teacher.courses.students', compact('course','students'));
    }
}
