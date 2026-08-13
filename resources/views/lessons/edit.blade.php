<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lesson / Edit
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('lessons.detail', $lesson->id) }}"
                    class="bg-slate-600 text-sm rounded-md text-white p-3 y-2 hover:bg-slate-700 transition-all duration-300">
                    Back</a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('lessons.update', $lesson->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div>
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <label for="" class="text-sm font-medium">ชื่อบทเรียน</label>
                            <div class="my-3">
                                <input value="{{ old('lesson_name', $lesson->lesson_name) }}"
                                    placeholder="กรุณากรอกชื่อบทเรียน" name="lesson_name"
                                    class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                @error('lesson_name')
                                    <p class="text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="" class="text-sm font-medium">เนื้อหาบทเรียน</label>
                                <div class="my-3">
                                    <textarea placeholder="กรุณากรอกเนื้อหาของบทเรียน" name="lesson_description"
                                        class=" border-gray-300 shadow-sm w-1/2 rounded-lg">{{ old('lesson_description', $lesson->lesson_description) }}</textarea>
                                    @error('lesson_description')
                                        <p class="text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button
                                    class=" bg-green-700 hover:bg-green-600 text-white px-4 py-2 rounded-md shadow-sm transition-all duration-300">Submit</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
