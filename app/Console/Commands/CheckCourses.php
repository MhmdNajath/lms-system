<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;

class CheckCourses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:courses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check courses in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $courses = Course::all(['id', 'title', 'thumbnail', 'instructor_id']);

        $this->info('Total courses: ' . $courses->count());
        $this->newLine();

        foreach ($courses as $course) {
            $this->line('ID: ' . $course->id);
            $this->line('Title: ' . $course->title);
            $this->line('Thumbnail: ' . ($course->thumbnail ?: 'NULL'));
            $this->line('Instructor ID: ' . $course->instructor_id);
            $this->newLine();
        }

        return Command::SUCCESS;
    }
}
