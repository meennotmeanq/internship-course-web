<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Permission / Edit
            </h2>
            <a href="{{ route('permissions.index') }}" class="bg-slate-700 text-sm rounded-md text-white p-3 y-2">
                Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
                        @csrf
                        <div>
                            <label for="" class="text-sm font-medium">Name</label>
                            <div class="my-3">
                                <input value="{{ old('name', $permission->name) }}" placeholder="Enter name" name="name"
                                    class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                @error('name')
                                    <p class="text-pink-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <label for="type" class="text-sm font-medium">Type</label>
                            <div class="my-3">
                                <select name="type" id="type" class="border-gray-300 shadow-sm w-1/2 rounded-lg">
                                    <option value="system" {{ old('type', $permission->type) == 'system' ? 'selected' : '' }}>System (สิทธิ์จัดการระบบ)</option>
                                    <option value="course" {{ old('type', $permission->type) == 'course' ? 'selected' : '' }}>Course Access (สิทธิ์เข้าดูคอร์ส)</option>
                                </select>
                                @error('type')
                                    <p class="text-pink-400">{{ $message }}</p>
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
