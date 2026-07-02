<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Class') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('classes.update', $class) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Class Name *</label>
                            <input type="text" name="class_name" value="{{ old('class_name', $class->class_name) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Section</label>
                            <input type="text" name="section" value="{{ old('section', $class->section) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Capacity *</label>
                            <input type="number" name="capacity" value="{{ old('capacity', $class->capacity) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Room Number</label>
                            <input type="text" name="room_number" value="{{ old('room_number', $class->room_number) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300">
                        </div>
<div class="mb-4">
    <label class="block text-gray-700 text-sm font-bold mb-2">Assign Teacher</label>
    <select name="teacher_id" class="w-full rounded-md border-gray-300">
        <option value="">-- Select Teacher --</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" {{ old('teacher_id', $class->teacher_id) == $teacher->id ? 'selected' : '' }}>
                {{ $teacher->name }} ({{ $teacher->email }})
            </option>
        @endforeach
    </select>
</div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status *</label>
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300" required>
                                <option value="active" {{ old('status', $class->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $class->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Class
                            </button>
                            <a href="{{ route('classes.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>