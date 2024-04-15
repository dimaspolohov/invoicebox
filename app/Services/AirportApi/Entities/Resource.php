<?php

namespace App\Services\AirportApi\Entities;

class Resource
{
    protected array $media = [];
    protected array $additionalServices = [];
    protected array $rates = [];

    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $type,
        public string $kind,
        public string $mode,
        public string $flightDirection,
        public ?string $terminal = null,
        public ?string $location = null,
        public ?string $schedule = null,
        public ?string $phone = null,
        public ?string $description = null,
        public ?array $features = null,
        public ?Airport $airport = null,
        public ?Organization $organization = null,
    )
    {
    }

    public function setAirport(Airport $airport): void
    {
        $this->airport = $airport;
    }

    public function setOrganization(Organization $organization): void
    {
        $this->organization = $organization;
    }

    public function addMedia(Media|array $media): void
    {
        if(is_array($media))
        {
            $this->media = array_merge($this->media, $media);
            return;
        }

        $this->media[] = $media;
    }

    public function getMedia(): array
    {
        return $this->media;
    }

    public function addAdditionalServices(AdditionalService|array $service): void
    {
        if(is_array($service))
        {
            $this->additionalServices = array_merge($this->additionalServices, $service);
            return;
        }

        $this->additionalServices[] = $service;
    }

    public function getAdditionalServices(): array
    {
        return $this->additionalServices;
    }

    public function addRates(Rate|array $rate): void
    {
        if(is_array($rate))
        {
            $this->rates = array_merge($this->rates, $rate);
            return;
        }

        $this->rates[] = $rate;
    }

    public function getRates(): array
    {
        return $this->rates;
    }
}