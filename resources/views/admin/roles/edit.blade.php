@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.roles.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium mb-2 inline-flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Roles
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Role: {{ $role->name }}</h1>
        <p class="text-gray-600 mt-1">Update role name and permissions</p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="bg-white rounded-lg shadow-md border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Role Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Role Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('name') border-red-300 @enderror"
                placeholder="e.g., Content Manager"
                {{ in_array($role->name, ['SuperAdmin', 'Admin', 'Instructor', 'Student']) ? 'readonly' : '' }}>
            @if(in_array($role->name, ['SuperAdmin', 'Admin', 'Instructor', 'Student']))
                <p class="mt-1 text-xs text-gray-500">System roles cannot be renamed</p>
            @endif
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Permissions -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
                Assign Permissions
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto p-4 bg-gray-50 rounded-lg border border-gray-200">
                @forelse($permissions as $permission)
                    <label class="flex items-center space-x-3 p-3 hover:bg-white rounded-lg cursor-pointer transition-colors">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                            {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                    </label>
                @empty
                    <p class="col-span-2 text-sm text-gray-500 text-center py-4">No permissions available</p>
                @endforelse
            </div>
            @error('permissions')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('admin.roles.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="btn-pulse px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                Update Role
            </button>
        </div>
    </form>
</div>
@endsection
