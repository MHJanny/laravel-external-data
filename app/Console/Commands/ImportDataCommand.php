<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use App\Contracts\DataSourceInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class ImportDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-data {--fresh : Truncate users and posts before import}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import users and posts from the configured external data source';

    /**
     * Create a new command instance.
     */
    public function __construct(
        protected DataSourceInterface $dataSource
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if ($this->option('fresh')) {
            $this->info('Truncating existing users and posts...');
            User::query()->truncate();
            Post::query()->truncate();
        } else {
            $this->info('Importing without truncation');
        }

        $sourceName = config('services.data_source');

        $this->info("Starting data import from source: {$sourceName}");
        Log::info("Starting data import from source: {$sourceName}");

        try {
            $service = $this->dataSource;
            
            // Import Users
            $this->info('Importing users...');
            $totalUsers = 0;

            foreach ($service->fetchUsers() as $users) {
                $upsertData = array_map(function ($user) {
                    return array_merge($user, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }, $users);

                if (!empty($upsertData)) {
                    User::upsert(
                        $upsertData,
                        ['external_id'],
                        ['name', 'username', 'email', 'gender', 'birth_date', 'image_url', 'updated_at']
                    );
                    
                    $count = count($upsertData);
                    $totalUsers += $count;
                    $this->info("Imported batch of {$count} users.");
                }
            }
            $this->info("User import completed. Total: {$totalUsers}");


            // Import Posts
            $this->info('Importing posts...');
            $totalPosts = 0;

            foreach ($service->fetchPosts() as $posts) {
                $upsertData = [];

                foreach ($posts as $postData) {
                    $upsertData[] = [
                        'external_id' => $postData['external_id'],
                        'external_user_id' => $postData['external_user_id'],
                        'title' => $postData['title'],
                        'body' => $postData['body'],
                        'views' => $postData['views'],
                        'likes' => $postData['likes'],
                        'dislikes' => $postData['dislikes'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (!empty($upsertData)) {
                    Post::upsert(
                        $upsertData,
                        ['external_id'],
                        ['external_user_id', 'title', 'body', 'views', 'likes', 'dislikes', 'updated_at']
                    );

                    $count = count($upsertData);
                    $totalPosts += $count;
                    $this->info("Imported batch of {$count} posts.");
                }
            }

            $this->info("Post import completed. Total: {$totalPosts}");
            Log::info("Data import completed successfully.");
            
            return Command::SUCCESS;

        } catch (Throwable $e) {
            $this->error('Import failed: ' . $e->getMessage());
            Log::error('Import failed', ['exception' => $e]);
            return Command::FAILURE;
        }
    }
}
