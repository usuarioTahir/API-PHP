<?php

$BASE_URL = 'https://jsonplaceholder.typicode.com/posts';

function makeRequest(string $method, string $url, array $data = []): array {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if (!empty($data)) {
        $json = json_encode($data);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($json)
        ]);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'status' => $httpCode,
        'body'   => json_decode($response, true)
    ];
}

function getAllPosts(string $baseUrl): array {
    return makeRequest('GET', $baseUrl);
}

function getPostById(string $baseUrl, int $id): array {
    return makeRequest('GET', $baseUrl . '/' . $id);
}

function createPost(string $baseUrl, array $data): array {
    return makeRequest('POST', $baseUrl, $data);
}

function updatePost(string $baseUrl, int $id, array $data): array {
    return makeRequest('PUT', $baseUrl . '/' . $id, $data);
}

function deletePost(string $baseUrl, int $id): array {
    return makeRequest('DELETE', $baseUrl . '/' . $id);
}