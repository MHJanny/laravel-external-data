<?php

namespace App\Services;

use App\Contracts\DataSourceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Generator;

class DummyJsonService implements DataSourceInterface
{
    protected string $baseUrl = 'https://dummyjson.com';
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
                    'name' => $userData['firstName'] . ' ' . $userData['lastName'],
                    'username' => $userData['username'],
                    'email' => $userData['email'],
                    'gender' => $userData['gender'] ?? null,
                    'birth_date' => $userData['birthDate'] ?? null,
                    'image_url' => $userData['image'] ?? null,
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
                    'views' => $postData['views'] ?? 0,
                    'likes' => $postData['reactions']['likes'] ?? $postData['likes'] ?? 0,
                    'dislikes' => $postData['reactions']['dislikes'] ?? $postData['dislikes'] ?? 0,
                ];
            }

            yield $normalizedBatch;
        }
    }

    protected function fetchAll(string $resource): Generator
    {
        $skip = 0;
        $total = null;
        $endpoint = '/' . $resource;

        do {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->requestTimeout)
                ->connectTimeout($this->connectTimeout)
                ->retry($this->retryTimes, $this->retrySleep)
                ->get($endpoint, [
                    'limit' => $this->limit,
                    'skip' => $skip,
                ]);

            if ($response->failed()) {
                Log::error("Failed to fetch {$resource}", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'skip' => $skip,
                ]);
                $response->throw();
            }

            $data = $response->json();
            $items = $data[$resource] ?? [];
            
            // Determines total
            if ($total === null) {
                $total = $data['total'] ?? 0;
            }

            if (empty($items)) {
                break;
            }

            yield $items;

            $skip += $this->limit;

        } while ($skip < $total);
    }
}
