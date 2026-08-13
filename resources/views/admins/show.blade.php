<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            รายละเอียดผู้เรียน: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('admins.index') }}" class="text-blue-600 hover:underline">
                ย้อนกลับ
            </a>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="font-bold text-lg mb-3">Permissions / Roles</h3>

                <p>
                    <strong>Roles:</strong>
                    {{ $user->getRoleNames()->join(', ') ?: '-' }}
                </p>

                <p>
                    <strong>Permissions:</strong>
                    {{ $user->getAllPermissions()->pluck('name')->join(', ') ?: '-' }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="font-bold text-lg mb-3">คอร์สที่เรียน</h3>

                @forelse ($user->courses as $course)
                    <div class="border rounded-lg p-4 mb-4">
                        <h4 class="font-semibold text-lg">
                            {{ $course->course_name }}
                        </h4>

                        <div class="mt-3 space-y-2">
                            @forelse ($course->lessons as $lesson)
                                @php
                                    $learnedLesson = $user->lessons->firstWhere('id', $lesson->id);
                                    $status = $learnedLesson?->pivot?->status;
                                @endphp

                                <div class="flex justify-between border-t pt-2">
                                    <span>{{ $lesson->lesson_name }}</span>

                                    @if ($status === 'passed')
                                        <span class="text-green-600 font-semibold">ผ่าน</span>
                                    @elseif ($status === 'failed')
                                        <span class="text-red-600 font-semibold">ไม่ผ่าน</span>
                                    @elseif ($status)
                                        <span class="text-yellow-600 font-semibold">{{ $status }}</span>
                                    @else
                                        <span class="text-gray-500">ยังไม่ได้เรียน</span>
                                    @endif
                                </div>
                            @empty
                                <p class="text-gray-500">คอร์สนี้ยังไม่มีบทเรียน</p>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">ยังไม่มีคอร์สที่เรียน</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
