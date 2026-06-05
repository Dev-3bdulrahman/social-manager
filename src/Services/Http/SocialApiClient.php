<?php

namespace Fanzly\SocialManager\Services\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class SocialApiClient
{
    private Client $client;

    public function __construct(?Client $client = null)
    {
        $this->client = $client ?: new Client(['timeout' => 60, 'http_errors' => false]);
    }

    public function get(string $url, array $query = [], array $headers = []): array
    {
        return $this->request('GET', $url, ['query' => $query, 'headers' => $headers]);
    }

    public function postJson(string $url, array $payload = [], array $headers = []): array
    {
        return $this->request('POST', $url, ['json' => $payload, 'headers' => array_merge(['Accept' => 'application/json'], $headers)]);
    }

    public function postForm(string $url, array $payload = [], array $headers = []): array
    {
        return $this->request('POST', $url, ['form_params' => $payload, 'headers' => $headers]);
    }

    public function putBinary(string $url, string $contents, array $headers = []): array
    {
        return $this->request('PUT', $url, ['body' => $contents, 'headers' => $headers]);
    }

    public function multipart(string $url, array $multipart, array $headers = []): array
    {
        return $this->request('POST', $url, ['multipart' => $multipart, 'headers' => $headers]);
    }

    public function request(string $method, string $url, array $options = []): array
    {
        try {
            $response = $this->client->request($method, $url, $options);
        } catch (GuzzleException $e) {
            throw new RuntimeException('HTTP request failed: ' . $e->getMessage(), previous: $e);
        }

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);
        $data = is_array($decoded) ? $decoded : ['raw_body' => $body];
        $data['_http_status'] = $response->getStatusCode();

        if ($response->getStatusCode() >= 400) {
            $message = $data['error']['message'] ?? $data['message'] ?? $body ?: 'API request failed.';
            throw new RuntimeException($message);
        }

        return $data;
    }
}
