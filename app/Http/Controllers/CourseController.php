<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lessons = Lesson::query()->latest()->get();
        $courses = Course::query()->latest()->paginate(10);
        return view("courses.list", [
            "courses" => $courses,
            'lessons' => $lessons,
        ]);
    }
    public function indexUser()
    {
        $user = Auth::user();
        $lessons = Lesson::query()->latest()->get();
        $courses = Course::query()->latest()->get()->filter(function ($course) use ($user) {
            if (!$user) {
                return false;
            }

            if (
                /** @var \App\Models\User $user **/
                $user->hasRole("superadmin")
                || empty($course->permission_name)
            ) {
                return true;
            }

            return $user->can($course->permission_name);
        });

        return view("usercourses.list", [
            "courses" => $courses,
            'lessons' => $lessons,
        ]);
    }

    public function showUser(string $id)
    {
        $course = Course::with('lessons')->findOrFail($id);
        $user = Auth::user();

        if ($user && $user->hasRole("superadmin")) {
            return view("usercourses.show", [
                "course" => $course,
            ]);
        }

        if (
            !empty($course->permission_name)
            && (!$user || !$user->can($course->permission_name))
        ) {
            return redirect()
                ->route("courses.indexUser")
                ->with("error", "คุณไม่มีสิทธิ์เข้าถึงคอร์สนี้");
        }

        return view("usercourses.show", [
            "course" => $course,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::orderBy("name", "asc")->get();
        return view("courses.create", [
            "permissions" => $permissions,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "course_name" => "required|min:5",
            "course_description" => "required",
            "course_image"
            => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "course_video" => "required|mimes:mp4,mov,avi,wmv|max:20480",
        ]);

        if ($validator->passes()) {
            $course = new Course();
            $course->course_name = $request->course_name;
            $course->course_description = $request->course_description;
            $course->course_image = $request
                ->file("course_image")
                ->store("course_images", "public");
            $course->course_video = $request
                ->file("course_video")
                ->store("course_videos", "public");
            $course->permission_name = $request->permission_name;
            $course->save();

            return redirect()
                ->route("courses.index")
                ->with("success", "สร้างคอร์สเรียบร้อยแล้ว");
        } else {
            return redirect()
                ->route("courses.create")
                ->withInput()
                ->withErrors($validator);
        }
    }

    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        $permissions = Permission::orderBy("name", "asc")->get();

        return view("courses.edit", [
            "course" => $course,
            "permissions" => $permissions,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);
        $validator = Validator::make($request->all(), [
            "course_name" => "required|min:5",
            "course_description" => "required",
        ]);

        if ($validator->passes()) {
            $course->course_name = $request->course_name;
            $course->course_description = $request->course_description;

            if ($request->hasFile("course_image")) {
                $course->course_image = $request
                    ->file("course_image")
                    ->store("course_images", "public");
            }

            if ($request->hasFile("course_video")) {
                $course->course_video = $request
                    ->file("course_video")
                    ->store("course_videos", "public");
            }

            $course->permission_name = $request->permission_name;
            $course->save();

            return redirect()
                ->route("courses.index")
                ->with("success", "อัปเดตคอร์สเรียบร้อยแล้ว");
        } else {
            return redirect()
                ->route("courses.edit", $id)
                ->withInput()
                ->withErrors($validator);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $course = Course::find($request->id);

        if ($course == null) {
            session()->flash("error", "ไม่พบคอร์สที่ต้องการลบ");
            return response()->json([
                "status" => false,
            ]);
        }
        $course->delete();

        session()->flash("success", "ลบคอร์สเรียบร้อยแล้ว");
        return response()->json([
            "status" => true,
        ]);
    }
    public function enroll(Course $course)
    {
        $user = Auth::user();

        $user?->load('courses');
        $user->courses()->syncWithoutDetaching([$course->id]);
        return redirect()->route('courses.showUser', $course->id)->with('success', 'คุณได้ลงทะเบียนคอร์สนี้เรียบร้อยแล้ว');
    }
}
