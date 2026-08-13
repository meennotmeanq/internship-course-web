<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Courses / Edit
            </h2>
            <a href="{{ route('courses.index') }}" class="bg-slate-700 text-sm rounded-md text-white p-3 y-2">
                Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('courses.update', $course->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div>
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <label for="" class="text-sm font-medium">ชื่อคอร์ส</label>
                            <div class="my-3">
                                <input value="{{ old('course_name', $course->course_name) }}"
                                    placeholder="กรุณากรอกชื่อคอร์ส" name="course_name"
                                    class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                @error('course_name')
                                    <p class="text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="" class="text-sm font-medium">เนื้อหาของคอร์ส</label>
                                <div class="my-3">
                                    <textarea placeholder="กรุณากรอกเนื้อหาของคอร์ส" name="course_description"
                                        class=" border-gray-300 shadow-sm w-1/2 rounded-lg">{{ old('course_description', $course->course_description) }}</textarea>
                                    @error('course_description')
                                        <p class="text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="" class="text-sm font-medium">รูปภาพของคอร์ส</label>
                                    <div class="my-3">
                                        <input type="file" value="{{ old('course_image', $course->course_image) }}"
                                            name="course_image" class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                        @error('course_image')
                                            <p class="text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="" class="text-sm font-medium">วิดีโอของคอร์ส</label>
                                        <div class="my-3">
                                            <input type="file"
                                                value="{{ old('course_video', $course->course_video) }}"
                                                name="course_video" class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                            @error('course_video')
                                                <p class="text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="my-3">
                                            <label for="permission_name" class="text-sm font-medium">สิทธิ์การเข้าถึง
                                                (Permission Required)</label>
                                            <select name="permission_name" id="permission_name"
                                                class="border-gray-300 shadow-sm w-1/2 rounded-lg block my-3">
                                                <option value="">Public (เห็นทุกคน)</option>
                                                @if ($permissions->isNotEmpty())
                                                    @foreach ($permissions as $permission)
                                                        <option value="{{ $permission->name }}"
                                                            {{ old('permission_name', $course->permission_name) == $permission->name ? 'selected' : '' }}>
                                                            {{ $permission->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('permission_name')
                                                <p class="text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button
                                            class="bg-green-700 hover:bg-green-600 text-white px-4 py-2 rounded-md shadow-sm">Update</button>
                                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
