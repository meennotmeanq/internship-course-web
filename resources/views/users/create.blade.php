<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                User / Create
            </h2>
            <a href="{{ route('users.index') }}" class="bg-slate-700 text-sm rounded-md text-white p-3 y-2">
                Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div>
                            <label for="" class="text-sm font-medium">Name</label>
                            <div class="my-3">
                                <input value="{{ old('name') }}" placeholder="Enter name" name="name"
                                    class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                @error('name')
                                    <p class="text-pink-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="" class="text-sm font-medium">Email</label>
                                <div class="my-3">
                                    <input value="{{ old('email') }}" placeholder="Enter email" name="email"
                                        type="email" class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                    @error('email')
                                        <p class="text-pink-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="" class="text-sm font-medium">Password</label>
                                    <div class="my-3">
                                        <input value="{{ old('password') }}" placeholder="Enter password"
                                            name="password" type="password"
                                            class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                        @error('password')
                                            <p class="text-pink-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="" class="text-sm font-medium">Confirm Password</label>
                                        <div class="my-3">
                                            <input value="{{ old('confirm_password') }}"
                                                placeholder="Enter confirm password" name="confirm_password"
                                                type="password" class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                            @error('confirm_password')
                                                <p class="text-pink-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="grid grid-cols-4 mb-3">
                                            @if ($roles->isNotEmpty())
                                                @foreach ($roles as $role)
                                                    <div class="mt-3">
                                                        <input type="checkbox" id="role- {{ $role->id }}"
                                                            class="rounded" name= "role[]" value="{{ $role->name }}">
                                                        <label
                                                            for="role- {{ $role->id }}">{{ $role->name }}</label>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>

                                        <hr class="my-5">
                                        <label for="" class="text-sm font-medium">Courses Permission</label>
                                        <div class="grid grid-cols-4 mb-3">
                                            @if ($courses->isNotEmpty())
                                                @foreach ($courses as $course)
                                                    <div class="mt-3">
                                                        <input type="checkbox" id="course- {{ $course->id }}"
                                                            class="rounded" name= "course[]" value="{{ $course->id }}">
                                                        <label
                                                            for="course- {{ $course->id }}">{{ $course->course_name }}</label>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>

                                        <button
                                            class="bg-green-700 hover:bg-green-600 text-white px-4 py-2 rounded-md shadow-sm">Create</button>
                                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
