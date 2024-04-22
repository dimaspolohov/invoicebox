<?php

namespace App\Services\AirportApi;

use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\Entities\Contact;
use App\Services\AirportApi\Entities\Flight;
use App\Services\AirportApi\Entities\Passanger;
use App\Services\AirportApi\Entities\Resource;
use App\Services\AirportApi\Entities\OrderRequest;
use App\Services\AirportApi\Entities\Order;
use App\Services\AirportApi\Traits\HasRate;
use Illuminate\Support\Facades\Http;

class OrderService extends ApiService
{
    use HasRate;

    protected OrderRequest $order;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'orders';
    }

    public function create(): ?Order
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->post($this->baseUrl . $this->prepareQueryString($this->getQueryParameters()), $this->order->toArray());

        if($response->status() >= 400)
        {
            return null;
        }

        return $this->buildOrderResponse($response->json());
    }

    protected function buildOrderResponse(array $args): Order
    {
        return new Order(
            contactName: $args['contactName'],
            total: $args['total'],
        );
    }

    public function buildOrderRequest(OrderCreateRequest $request): self
    {
        $this->order = new OrderRequest(
            contractId: config('app.airports_api.contract'),
            resourceId: $request->resourceID,
            flight: new Flight( // If resource in departure - send arrival airport and contrary.
                number: $request->flightNumber,
                type: $request->resourceAirport == $request->departureAirport ? 'Arrival' : 'Departure',
                date: $request->resourceAirport == $request->departureAirport ? $request->arrivalTime : $request->departureTime,
                cityCode: $request->resourceAirport == $request->departureAirport ? $request->arrivalAirport : $request->departureAirport,
            ),
            passanger: new Passanger(
                fullName: $request->underName
            ),
            contact: new Contact(
                name: $request->contactName,
                phone: $request->contactPhone,
                email: $request->contactEmail,
            ),
            type: 'Standard',
        );

        return $this;
    }

    public function onlyRate(): self
    {
        $this->setRate();
        return $this;
    }

    protected function getQueryParameters(): array
    {
        return $this->getParams();
    }
}