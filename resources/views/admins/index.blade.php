<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Admin Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message></x-message>
            <form method="GET" action="{{ route('admins.index') }}" class="mb-6">
                <div class="flex gap-2">

                    <input type="text" name="search" value="{{ $search }}" placeholder="ค้นหาชื่อ หรือ นามสกุล"
                        class="w-full rounded-md border-gray-300">

                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md">
                        ค้นหา
                    </button>
                </div>
            </form>
            @if ($users !== null)

                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left">ชื่อผู้ใช้</th>
                                <th class="p-3 text-left">อีเมล</th>
                                <th class="p-3 text-left">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-t">
                                    <td class="p-3">{{ $user->name }}</td>
                                    <td class="p-3">{{ $user->email }}</td>
                                    <td class="p-3">
                                        <a href="{{ route('admins.show', $user->id) }}"
                                            class="text-blue-600 hover:underline">
                                            ดูรายละเอียด
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @else
                <p class="text-gray-500">ไม่พบข้อมูล</p>
            @endif
        </div>
    </div>

</x-app-layout>
