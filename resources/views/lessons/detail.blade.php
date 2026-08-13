<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('บทเรียน ' . $lesson->lesson_name) }}
            </h2>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between mb-4">
                <a href="{{ route('courses.showUser', $course->id) }}"
                    class="bg-slate-600 rounded-lg p-3 text-white hover:bg-slate-700 transition-all duration-300">ย้อนกลับ</a>
                <p>
                    @hasanyrole('superadmin|admin')
                        <a href="{{ route('lessons.edit', $lesson->id) }}"
                            class="bg-green-600 rounded-lg p-3 text-white hover:bg-green-700 transition-all duration-300">แก้ไข</a>
                        <a href="javascript:void(0);" onclick="deleteLesson({{ $lesson->id }})"
                            class="bg-red-600 rounded-lg p-3 text-white hover:bg-red-700 transition-all duration-300">ลบ</a>
                    @endhasanyrole
                </p>
            </div>
            <x-message></x-message>
            <div class="w-full bg-gray-200 rounded-2xl p-6 shadow-lg">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 break-words">
                    {{ $lesson->lesson_name }}
                </h2>
                <div class="text-gray-700 leading-relaxed break-words whitespace-pre-line">
                    {{ $lesson->lesson_description }}
                </div>
            </div>
            @php
                $completed = auth()->user()->lessons->firstWhere('id', $lesson->id)?->pivot?->status === 'passed';
            @endphp
            <div class="mt-4 ms-4">
                @if ($completed)
                    <span class="text-green-600 font-semibold">เรียนเสร็จแล้ว</span>
                @else
                    <form method="POST" action="{{ route('lessons.complete', $lesson->id) }}">
                        @csrf

                        <button class="bg-green-600 text-white px-4 py-2 rounded-md">
                            เรียนเสร็จแล้ว
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteLesson(id) {
                if (confirm('แน่ใจว่าต้องการลบบทเรียนนี้หรือไม่?')) {
                    $.ajax({
                        url: "{{ route('lessons.destroy') }}",
                        type: "delete",
                        data: {
                            id: id
                        },
                        dataType: "json",
                        headers: {
                            'x-csrf-token': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            window.location.href = "{{ route('courses.showUser', $course->id) }}";
                        }
                    });
                }
            }
        </script>
    </x-slot>

    </div>
</x-app-layout>
