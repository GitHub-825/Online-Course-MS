<?php
namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Courses;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function list()
    {
        $courses = Courses::with('teacher')->get();
        return view('student.courses.list', compact('courses'));
    }

    public function enroll($id)
    {
        $exists = Enrollment::where('student_id',auth()->id())->where('course_id',$id)->exists();
        if($exists) return back()->with('error','Already enrolled');

        Enrollment::create([
            'student_id'=>auth()->id(),
            'course_id'=>$id
        ]);
        return back()->with('success','Enrolled');
    }

    public function unenroll($id)
    {
        Enrollment::where('student_id',auth()->id())->where('course_id',$id)->delete();
        return back();
    }

    public function myCourses()
    {
        $courses = Enrollment::where('student_id',auth()->id())->with('course.teacher')->get();
        return view('student.courses.mycourses', compact('courses'));
    }
}
