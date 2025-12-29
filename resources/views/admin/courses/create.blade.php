@extends('layouts.admin')

@section('title', 'Create Course')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.courses.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium mb-2 inline-flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Courses
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Create New Course</h1>
        <p class="text-gray-600 mt-1">Fill in the details to create a course for any instructor</p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md border border-gray-200 p-6 space-y-6" x-data="courseForm()">
        @csrf

        <!-- Instructor Selection -->
        <div>
            <label for="instructor_id" class="block text-sm font-medium text-gray-700 mb-2">
                Instructor <span class="text-red-500">*</span>
            </label>
            <select name="instructor_id" id="instructor_id" required
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('instructor_id') border-red-300 @enderror">
                <option value="">Select Instructor</option>
                @foreach($instructors as $instructor)
                    <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                        {{ $instructor->name }} ({{ $instructor->email }})
                    </option>
                @endforeach
            </select>
            @error('instructor_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                Course Title <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('title') border-red-300 @enderror"
                placeholder="e.g., Complete Web Development Bootcamp">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                Description <span class="text-red-500">*</span>
            </label>
            <textarea name="description" id="description" rows="5" required
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('description') border-red-300 @enderror"
                placeholder="Provide a detailed description of the course...">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Thumbnail -->
        <div>
            <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">
                Course Thumbnail
            </label>
            <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('thumbnail') border-red-300 @enderror">
            <p class="mt-1 text-xs text-gray-500">Recommended: 1280x720px, Max 2MB (JPG, PNG, GIF)</p>
            @error('thumbnail')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Price and Free Checkbox -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                    Course Price (USD) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                    <input type="number" name="price" id="price" x-model="coursePrice" :value="totalLessonPrice" min="0" step="0.01" required readonly
                        class="w-full pl-8 rounded-lg border-2 border-gray-300 bg-gray-50 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('price') border-red-300 @enderror">
                </div>
                <p class="mt-1 text-xs text-gray-500" x-show="lessons.length > 0">Auto-calculated from lesson prices</p>
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center pt-8">
                <input type="checkbox" name="is_free" id="is_free" value="1" {{ old('is_free') ? 'checked' : '' }}
                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                <label for="is_free" class="ml-2 block text-sm text-gray-700">
                    Mark as Free Course
                </label>
            </div>
        </div>

        <!-- Duration and Level -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="duration_hours" class="block text-sm font-medium text-gray-700 mb-2">
                    Duration (Hours)
                </label>
                <input type="number" name="duration_hours" id="duration_hours" value="{{ old('duration_hours') }}" min="0"
                    class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('duration_hours') border-red-300 @enderror"
                    placeholder="e.g., 10">
                @error('duration_hours')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                    Level
                </label>
                <select name="level" id="level"
                    class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('level') border-red-300 @enderror">
                    <option value="">Select Level</option>
                    <option value="beginner" {{ old('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="intermediate" {{ old('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="advanced" {{ old('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
                @error('level')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Status -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                Status <span class="text-red-500">*</span>
            </label>
            <select name="status" id="status" required
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('status') border-red-300 @enderror">
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Requirements -->
        <div>
            <label for="requirements" class="block text-sm font-medium text-gray-700 mb-2">
                Requirements
            </label>
            <textarea name="requirements" id="requirements" rows="4"
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('requirements') border-red-300 @enderror"
                placeholder="Enter each requirement on a new line...">{{ old('requirements') }}</textarea>
            <p class="mt-1 text-xs text-gray-500">List any prerequisites or requirements for the course</p>
            @error('requirements')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- What You Will Learn -->
        <div>
            <label for="what_you_will_learn" class="block text-sm font-medium text-gray-700 mb-2">
                What You Will Learn
            </label>
            <textarea name="what_you_will_learn" id="what_you_will_learn" rows="4"
                class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200 @error('what_you_will_learn') border-red-300 @enderror"
                placeholder="Enter each learning outcome on a new line...">{{ old('what_you_will_learn') }}</textarea>
            <p class="mt-1 text-xs text-gray-500">List key learning outcomes and skills students will gain</p>
            @error('what_you_will_learn')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Lessons Section -->
        <div class="border-t pt-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Course Lessons</h3>
                    <p class="text-sm text-gray-600 mt-1">Add lessons with individual pricing for this course</p>
                </div>
                <button type="button" @click="addLesson" class="btn-pulse px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors inline-flex items-center">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Lesson
                </button>
            </div>

            <!-- Lessons List -->
            <div class="space-y-4">
                <template x-if="lessons.length === 0">
                    <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No lessons added yet. Click "Add Lesson" to create your first lesson.</p>
                    </div>
                </template>

                <template x-for="(lesson, index) in lessons" :key="index">
                    <div class="bg-gray-50 rounded-lg p-4 border-2 border-gray-200 shadow-sm">
                        <div class="flex justify-between items-start mb-3">
                            <h4 class="text-md font-semibold text-gray-800" x-text="'Lesson ' + (index + 1)"></h4>
                            <button type="button" @click="removeLesson(index)" class="text-red-600 hover:text-red-800 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Lesson Title -->
                            <div class="md:col-span-2">
                                <label :for="'lesson_title_' + index" class="block text-sm font-medium text-gray-700 mb-1">
                                    Lesson Title <span class="text-red-500">*</span>
                                </label>
                                <input type="text" :name="'lessons[' + index + '][title]'" :id="'lesson_title_' + index" x-model="lesson.title" required
                                    class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200"
                                    placeholder="e.g., Introduction to Web Development">
                            </div>

                            <!-- Lesson Description -->
                            <div class="md:col-span-2">
                                <label :for="'lesson_description_' + index" class="block text-sm font-medium text-gray-700 mb-1">
                                    Description
                                </label>
                                <textarea :name="'lessons[' + index + '][description]'" :id="'lesson_description_' + index" x-model="lesson.description" rows="2"
                                    class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200"
                                    placeholder="Brief description of the lesson..."></textarea>
                            </div>

                            <!-- Video URL -->
                            <div>
                                <label :for="'lesson_video_' + index" class="block text-sm font-medium text-gray-700 mb-1">
                                    Video URL
                                </label>
                                <input type="url" :name="'lessons[' + index + '][video_url]'" :id="'lesson_video_' + index" x-model="lesson.video_url"
                                    class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200"
                                    placeholder="https://youtube.com/...">
                            </div>

                            <!-- Duration -->
                            <div>
                                <label :for="'lesson_duration_' + index" class="block text-sm font-medium text-gray-700 mb-1">
                                    Duration (minutes)
                                </label>
                                <input type="number" :name="'lessons[' + index + '][duration_minutes]'" :id="'lesson_duration_' + index" x-model="lesson.duration_minutes" min="0"
                                    class="w-full rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200"
                                    placeholder="e.g., 45">
                            </div>

                            <!-- Price -->
                            <div>
                                <label :for="'lesson_price_' + index" class="block text-sm font-medium text-gray-700 mb-1">
                                    Price (USD)
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                                    <input type="number" :name="'lessons[' + index + '][price]'" :id="'lesson_price_' + index" x-model="lesson.price" min="0" step="0.01"
                                        class="w-full pl-8 rounded-lg border-2 border-gray-300 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-1px_rgba(0,0,0,0.06),inset_0_2px_4px_rgba(0,0,0,0.05)] focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:shadow-[0_8px_16px_-4px_rgba(99,102,241,0.3),inset_0_2px_4px_rgba(0,0,0,0.05)] transition-all duration-200"
                                        placeholder="0.00">
                                </div>
                            </div>

                            <!-- Is Free -->
                            <div class="flex items-center pt-6">
                                <input type="checkbox" :name="'lessons[' + index + '][is_free]'" :id="'lesson_free_' + index" x-model="lesson.is_free" value="1"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label :for="'lesson_free_' + index" class="ml-2 block text-sm text-gray-700">
                                    Free Lesson
                                </label>
                            </div>

                            <!-- Order (Hidden, set automatically) -->
                            <input type="hidden" :name="'lessons[' + index + '][order]'" :value="index + 1">
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('admin.courses.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="btn-pulse px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                Create Course
            </button>
        </div>
    </form>
</div>

<script>
function courseForm() {
    return {
        lessons: [],
        coursePrice: 0,
        get totalLessonPrice() {
            if (this.lessons.length === 0) return 0;
            return this.lessons.reduce((total, lesson) => {
                const price = parseFloat(lesson.price) || 0;
                return total + price;
            }, 0).toFixed(2);
        },
        addLesson() {
            this.lessons.push({
                title: '',
                description: '',
                video_url: '',
                duration_minutes: '',
                price: '',
                is_free: false
            });
        },
        removeLesson(index) {
            this.lessons.splice(index, 1);
        }
    }
}
</script>
@endsection
