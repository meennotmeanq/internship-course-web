<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    //search bar in the admin panel ค้นหา user, course, lesson หน้า admin index
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $users = null;
        if ($search !== '') {
            $users = User::query()->with([
                'courses.lessons',
                'lessons'
                => function ($query) {
                    $query->select('lessons.id')->withPivot('status', 'started_at')->withTimestamps();
                }
            ])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")->orWhereHas('courses', function ($courseQuery) use ($search) {
                        $courseQuery->where('course_name', 'like', "%{$search}%");
                    })->orWhereHas('lessons', function ($lessonQuery) use ($search) {
                        $lessonQuery->where('lesson_name', 'like', "%{$search}%");
                    });
                })->paginate(10)->withQueryString();
        }
        return view('admins.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }
    public function showUser(User $user)
    {
        $user->load('courses.lessons', 'lessons');
        return view('admins.show', [
            'user' => $user,
        ]);
    }
}
