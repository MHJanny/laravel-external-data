<?php

namespace App\Services;

use App\Contracts\DataSourceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Generator;

class JsonPlaceholderService implements DataSourceInterface
{
    protected string $baseUrl = 'https://jsonplaceholder.typicode.com';
    protected int $limit = 100;
    protected int $retryTimes = 3;
    protected int $retrySleep = 100;
    protected int $connectTimeout = 10;
    protected int $requestTimeout = 30;

    public function fetchUsers(): Generator
    {
        foreach ($this->fetchAll('users') as $users) {
            $normalizedBatch = [];
            foreach ($users as $userData) {
                $normalizedBatch[] = [
                    'external_id' => $userData['id'],
                    'name' => $userData['name'],
                    'username' => $userData['username'],
                    'email' => $userData['email'],
                    'gender' => null,
                    'birth_date' => null,
                    'image_url' => null,
                ];
            }
            yield $normalizedBatch;
        }
    }

    public function fetchPosts(): Generator
    {
        foreach ($this->fetchAll('posts') as $posts) {
            $normalizedBatch = [];
            foreach ($posts as $postData) {
                $normalizedBatch[] = [
                    'external_id' => $postData['id'],
                    'external_user_id' => $postData['userId'],
                    'title' => $postData['title'],
                    'body' => $postData['body'],
                    'views' => 0, // Not available
                    'likes' => 0, // Not available
                    'dislikes' => 0, // Not available
                ];
            }
            yield $normalizedBatch;
        }
    }

    protected function fetchAll(string $resource): Generator
    {
        $start = 0;

        do {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->requestTimeout)
                ->connectTimeout($this->connectTimeout)
                ->retry($this->retryTimes, $this->retrySleep)
                ->get("/{$resource}", [
                    '_limit' => $this->limit,
                    '_start' => $start,
                ]);

            if ($response->failed()) {
                Log::error("Failed to fetch {$resource} from JsonPlaceholder", [
                    'status' => $response->status(),
                    'start' => $start,
                ]);
                $response->throw();
            }

            $items = $response->json();

            if (empty($items)) {
                break;
            }

            yield $items;

            $start += $this->limit;
            
            // End of list check
            if (count($items) < $this->limit) {
                break;
            }

        } while (true);
    }
}
