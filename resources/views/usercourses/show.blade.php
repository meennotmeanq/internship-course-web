<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('ข้อมูลหลักสูตร ' . $course->course_name) }}
            </h2>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex justify-between mb-4">
            <a href="{{ route('courses.indexUser') }}"
                class="bg-slate-600 text-sm rounded-md text-white p-3 hover:bg-slate-700 transition-all duration-300">ย้อนกลับ</a>
            @hasanyrole('superadmin|admin')
                <a href="{{ route('lessons.create', ['course_id' => $course->id]) }}"
                    class="btn btn-success bg-green-600 text-sm rounded-md text-white p-3 hover:bg-green-700 transition-all duration-300">เพิ่มบทเรียน</a>
            @endhasanyrole
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message></x-message>

            <div class="flex flex-col md:flex-row gap-6">
                <!-- Video Section -->
                <div class="w-full md:w-1/2">
                    <div class="bg-black rounded-2xl overflow-hidden shadow-lg">
                        @if ($course->course_video != '')
                            <video class="w-full aspect-video" controls>
                                <source src="{{ asset('storage/' . $course->course_video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    </div>
                </div>

                <!-- Content Section -->
                <div class="w-full md:w-1/2 bg-gray-200 rounded-2xl p-6 shadow-lg">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4 break-words">
                        {{ $course->course_name }}
                    </h2>
                    <div class="text-gray-700 leading-relaxed break-words whitespace-pre-line">
                        {{ $course->course_description }}
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
            @php
                $isEnrolled = auth()->user()->courses->contains($course->id);
            @endphp

            @if (!$isEnrolled)
                <form method="POST" action="{{ route('courses.enroll', $course->id) }}" class="mb-6">
                    @csrf

                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md">
                        เริ่มเรียน
                    </button>
                </form>
            @else
                {{-- แสดงบทเรียนทั้งหมด --}}
                @if ($course->lessons->isNotEmpty())
                    <h2 class="text-2xl font-bold mb-4 break-words">
                        บทเรียนทั้งหมด
                    </h2>

                    @foreach ($course->lessons as $lesson)
                        <a href="{{ route('lessons.detail', $lesson->id) }}">
                            <div class="mb-4 p-4 rounded-lg bg-gray-200 hover:bg-gray-400 transition-all duration-300">
                                <h3 class="text-xl font-bold shadow-sm">{{ $lesson->lesson_name }}</h3>
                                <p class="text-gray-700 line-clamp-4">{{ $lesson->lesson_description }}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                    <h2 class="text-2xl font-bold mb-4 break-words">ยังไม่มีบทเรียน</h2>
                @endif
            @endif

        </div>

    </div>
</x-app-layout>
