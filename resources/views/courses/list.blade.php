<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('หลักสูตร') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message></x-message>
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr class="border-b">
                        <th class="px-6 py-3 text-left" width="60">#</th>
                        <th class="px-6 py-3 text-left">คอร์ส</th>
                        <th class="px-6 py-3 text-left">เนื้อหา</th>
                        <th class="px-6 py-3 text-left">รูปภาพ</th>
                        <th class="px-6 py-3 text-left">วิดีโอ</th>
                        <th class="px-6 py-3 text-left">วันที่สร้าง</th>
                        <th class="px-6 py-3 text-center" width="180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($courses->isNotEmpty())
                        @foreach ($courses as $course)
                            <tr class="border-b">
                                <td class="px-6 py-3 text-left">{{ $course->id }}</td>
                                <td class="px-6 py-3 text-left">
                                    {{ $course->course_name }}</td>
                                <td class="px-6 py-3 text-left">
                                    {{ \Illuminate\Support\Str::limit($course->course_description, 50) }}
                                </td>
                                <td class="px-6 py-3 text-left">
                                    @if ($course->course_image != '')
                                        <img src="{{ asset('storage/' . $course->course_image) }}"
                                            alt="{{ $course->course_name }}" class="w-16 h-16 object-cover">
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-left">
                                    @if ($course->course_video != '')
                                        <video width="320" height="240" controls>
                                            <source src="{{ asset('storage/' . $course->course_video) }}"
                                                type="video/mp4">
                                        </video>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-left">
                                    {{ \Carbon\Carbon::parse($course->created_at)->format('d M, Y') }}</td>
                                <td class="px-6 py-3 text-center">
                                    @hasanyrole('superadmin|admin')
                                        <a href="{{ route('courses.edit', $course->id) }}"
                                            class="bg-slate-700 text-sm rounded-md text-white p-3 y-2 hover:bg-slate-600">แก้ไข</a>
                                        <a href="javascript:void(0);" onclick="deleteCourses({{ $course->id }})"
                                            class="bg-red-700 text-sm rounded-md text-white p-3 y-2 hover:bg-red-600">ลบ</a>
                                    @endhasanyrole
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="my-3">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteCourses(id) {
                if (confirm('แน่ใจว่าต้องการลบคอร์สนี้หรือไม่?')) {
                    $.ajax({
                        url: "{{ route('courses.destroy') }}",
                        type: "delete",
                        data: {
                            id: id
                        },
                        dataType: "json",
                        headers: {
                            'x-csrf-token': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            window.location.href = "{{ route('courses.index') }}";
                        }
                    });
                }
            }
        </script>
    </x-slot>
</x-app-layout>
