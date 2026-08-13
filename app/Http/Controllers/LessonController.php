<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lessons = Lesson::first();
        return view('lessons.index', [
            'lessons' => $lessons,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $course_id = $request->course_id;
        $course = Course::findOrFail($course_id);
        return view('lessons.create', [
            'course' => $course,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lesson_name' => 'required|min:5',
            'lesson_description' => 'required',
        ]);

        if ($validator->passes()) {
            $lesson = new Lesson();
            $lesson->course_id = $request->course_id;
            $lesson->lesson_name = $request->lesson_name;
            $lesson->lesson_description = $request->lesson_description;
            $lesson->save();

            return redirect()->route('courses.showUser', ['id' => $request->course_id])->with('success', 'บทเรียนถูกสร้างเรียบร้อยแล้ว');
        } else {
            return redirect()->route('lessons.create')->withInput()->withErrors($validator);
        }
    }

    public function show($id)
    {
        $course = Course::first();
        $lesson = Lesson::findOrFail($id);
        return view('lessons.detail', [
            'lesson' => $lesson,
            'course' => $course,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::first();
        $lesson = Lesson::findOrFail($id);
        return view('lessons.edit', [
            'lesson' => $lesson,
            'course' => $course
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'lesson_name' => 'required|min:5',
            'lesson_description' => 'required'
        ]);

        if ($validator->passes()) {
            $lesson = Lesson::findOrFail($id);
            $lesson->course_id = $request->course_id;
            $lesson->lesson_name = $request->lesson_name;
            $lesson->lesson_description = $request->lesson_description;
            $lesson->save();

            return redirect()->route('courses.showUser', $request->course_id)->with('success', 'แก้ไขเรียบร้อยแล้ว');
        } else {
            return redirect()->route('lessons.edit')->withInput()->withErrors($validator);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $lesson = Lesson::find($request->id);

        if ($lesson == null) {
            session()->flash('error', 'ไม่พบบทเรียนที่ต้องการลบ');
            return response()->json([
                'status' => false,
            ]);
        }
        $lesson->delete();

        session()->flash('success', 'ลบบทเรียนเรียบร้อยแล้ว');
        return response()->json([
            'status' => true,
        ]);
    }
    public function complete(Lesson $lesson)
    {
        $user = Auth::user();
        $user?->load('lessons');

        $user->lessons()->syncWithoutDetaching([
            $lesson->id => [
                'status' => 'passed',
                'started_at' => now(),
            ]
        ]);
        return redirect()->back()->with('success', 'ฉันเรียนบทเรียนนี้เรียบร้อยแล้ว');
    }
}
