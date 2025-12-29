# Lesson Pricing Feature

## Overview

The Create Course form now supports adding lessons directly when creating a course, with individual pricing for each lesson.

## Features Added

### 1. Database Schema

-   **Migration**: `2025_12_28_150438_add_price_to_lessons_table.php`
-   Added `price` column (decimal 10,2) to lessons table
-   Allows individual pricing for each lesson

### 2. Lesson Model Updates

-   Added `price` to fillable array
-   Added `price` casting as decimal:2
-   Supports per-lesson pricing logic

### 3. Dynamic Lesson Form (Alpine.js)

The create course form now includes:

-   **Add Lesson** button with green pulse animation
-   Dynamic lesson fields that can be added/removed
-   Empty state with visual guidance
-   Lesson counter (Lesson 1, Lesson 2, etc.)

### 4. Lesson Fields

Each lesson includes:

-   **Title** (required) - Lesson name
-   **Description** (optional) - Brief description
-   **Video URL** (optional) - Link to video content
-   **Duration** (optional) - Duration in minutes
-   **Price** (optional) - Individual lesson price in USD
-   **Is Free** (checkbox) - Mark lesson as free
-   **Order** (hidden) - Automatically set based on position

### 5. Controller Updates

`Admin\CourseController@store`:

-   Added validation for lessons array
-   Validates each lesson's fields
-   Uses DB transaction for atomic creation
-   Creates course and all lessons together
-   Properly handles lesson pricing and free status

## How to Use

### Creating a Course with Lessons

1. Navigate to Admin → Courses → Create New Course
2. Fill in the course details (instructor, title, description, etc.)
3. Scroll to the "Course Lessons" section
4. Click **"Add Lesson"** button to add a new lesson
5. Fill in lesson details:
    - Enter lesson title (required)
    - Add description, video URL, and duration (optional)
    - Set individual price for the lesson (optional)
    - Check "Free Lesson" to make it free
6. Click **"Add Lesson"** again to add more lessons
7. To remove a lesson, click the trash icon on the lesson card
8. Click **"Create Course"** to save the course with all lessons

### Features

-   **Dynamic Addition**: Add unlimited lessons dynamically
-   **Individual Pricing**: Each lesson can have its own price
-   **Free Lessons**: Mark specific lessons as free
-   **Auto Ordering**: Lessons are automatically ordered
-   **Visual Feedback**: Empty state when no lessons added
-   **Validation**: All lesson data is validated on submission
-   **Transaction Safety**: Course and lessons created atomically

## Technical Details

### Alpine.js Component

```javascript
function courseForm() {
    return {
        lessons: [],
        addLesson() {
            this.lessons.push({
                title: "",
                description: "",
                video_url: "",
                duration_minutes: "",
                price: "",
                is_free: false,
            });
        },
        removeLesson(index) {
            this.lessons.splice(index, 1);
        },
    };
}
```

### Validation Rules

```php
'lessons' => 'nullable|array',
'lessons.*.title' => 'required|string|max:255',
'lessons.*.description' => 'nullable|string',
'lessons.*.video_url' => 'nullable|url',
'lessons.*.duration_minutes' => 'nullable|integer|min:0',
'lessons.*.price' => 'nullable|numeric|min:0',
'lessons.*.is_free' => 'nullable|boolean',
'lessons.*.order' => 'required|integer|min:1',
```

### Database Transaction

```php
DB::transaction(function () use ($validated, $request) {
    $lessons = $validated['lessons'] ?? [];
    unset($validated['lessons']);

    $course = Course::create($validated);

    if (!empty($lessons)) {
        foreach ($lessons as $lessonData) {
            $lessonData['course_id'] = $course->id;
            $lessonData['is_free'] = isset($lessonData['is_free']) && $lessonData['is_free'];
            $course->lessons()->create($lessonData);
        }
    }
});
```

## Benefits

1. **Efficiency**: Create courses with lessons in one step
2. **Flexibility**: Individual pricing per lesson
3. **User Experience**: Smooth, intuitive interface
4. **Data Integrity**: Transaction ensures consistency
5. **Validation**: Comprehensive validation rules
6. **Modern UI**: Animated buttons and smooth interactions

## Files Modified

-   `database/migrations/2025_12_28_150438_add_price_to_lessons_table.php` (created)
-   `app/Models/Lesson.php` (updated fillable and casts)
-   `resources/views/admin/courses/create.blade.php` (added lesson section)
-   `app/Http/Controllers/Admin/CourseController.php` (updated store method)

## Next Steps (Optional Enhancements)

1. Add lesson content editor (rich text)
2. Allow file attachments per lesson
3. Add lesson prerequisites
4. Implement drag-and-drop reordering
5. Add lesson preview before saving
6. Support lesson duplication
7. Add bulk lesson import (CSV/Excel)
