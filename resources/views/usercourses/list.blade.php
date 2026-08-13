<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('หลักสูตรทั้งหมด') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex gap-4 flex-wrap justify-start">
            <x-message></x-message>
            @if ($courses->isNotEmpty())
                @foreach ($courses as $course)
                    <div
                        class="w-80 h-[28rem] rounded-xl bg-white shadow-lg hover:scale-105 transition-transform duration-300 overflow-hidden flex flex-col">

                        <a href="{{ route('courses.showUser', $course->id) }}" class="flex flex-col h-full">
                            <div class="w-full h-64 shrink-0">
                                @if ($course->course_image != '')
                                    <img src="{{ asset('storage/' . $course->course_image) }}"
                                        alt="{{ $course->course_name }}" class="object-cover w-full h-full">
                                @endif
                            </div>
                            <div class="p-5 flex flex-col flex-1">
                                <h3 class="text-xl font-bold text-gray-800 line-clamp-2">
                                    {{ $course->course_name }}
                                </h3>
                                <p class="mt-3 text-sm text-gray-600 line-clamp-4 font-normal">
                                    {{ $course->course_description }}
                                </p>
                            </div>
                        </a>

                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
