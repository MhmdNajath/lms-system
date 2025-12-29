<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;
use Illuminate\Support\Facades\File;

class DiagnoseStorage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:diagnose';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose storage and thumbnail issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Storage Diagnostic ===');
        $this->newLine();

        // Check storage paths
        $this->info('1. Storage Paths:');
        $this->line('   Storage root: ' . storage_path('app/public'));
        $this->line('   Public link: ' . public_path('storage'));
        $this->line('   Link exists: ' . (file_exists(public_path('storage')) ? 'YES' : 'NO'));
        $this->line('   Storage dir exists: ' . (is_dir(storage_path('app/public')) ? 'YES' : 'NO'));
        $this->newLine();

        // Check configuration
        $this->info('2. Configuration:');
        $this->line('   APP_URL: ' . config('app.url'));
        $this->line('   Public disk URL: ' . config('filesystems.disks.public.url'));
        $this->newLine();

        // Check courses
        $this->info('3. Courses with Thumbnails:');
        $courses = Course::whereNotNull('thumbnail')->get();

        if ($courses->count() === 0) {
            $this->warn('   No courses with thumbnails found');
        } else {
            foreach ($courses as $course) {
                $this->line('   Course: ' . $course->title);
                $this->line('   - Thumbnail path (DB): ' . $course->thumbnail);
                $fullPath = storage_path('app/public/' . $course->thumbnail);
                $this->line('   - Full path: ' . $fullPath);
                $this->line('   - File exists: ' . (file_exists($fullPath) ? 'YES' : 'NO'));
                $this->line('   - URL: ' . asset('storage/' . $course->thumbnail));
                $this->newLine();
            }
        }

        // Check storage contents
        $this->info('4. Files in storage/app/public:');
        $files = File::allFiles(storage_path('app/public'));

        if (count($files) === 0) {
            $this->warn('   No files found in storage');
        } else {
            foreach ($files as $file) {
                $this->line('   ' . $file->getRelativePathname());
            }
        }

        $this->newLine();
        $this->info('=== Diagnostic Complete ===');

        return Command::SUCCESS;
    }
}
