<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Airport;
use App\Services\AirportApi\Entities\Media;
use App\Services\AirportApi\Entities\Organization;
use App\Services\AirportApi\Entities\Resource;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;

class MediaService extends ApiService
{
    use HasPagination, HasFilter;

    protected string $fileBaseUrl;

    public function __construct(string $apiBaseUrl)
    {
        $this->baseUrl = $apiBaseUrl . 'resources';
        $this->fileBaseUrl = $apiBaseUrl . 'files';
    }

    public function getAll(string $code): ?array
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . $code . '/medias' . $this->prepareQueryString($this->getQueryParameters()));

        if($response->status() >= 400 || !$response->json('data'))
        {
            return null;
        }

        $medias = [];

        foreach($response['data'] as $m)
        {
            $medias[] = new Media(
                id: $m['id'],
                name: $m['name'],
                code: $m['code'],
                fileId: $m['fieldId'],
                index: $m['index'],
                description: $m['discription'],
                path: $this->fileBaseUrl . '/' . $m['fieldId'],
            );
        }

        return $medias;
    }

    protected function getQueryParameters(): array
    {
        return array_merge(
            $this->getPaginationOptions(),
            $this->getFilterOptions(),
        );
    }
}