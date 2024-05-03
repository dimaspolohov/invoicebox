<?php

namespace App\Services\AirportApi;

use Exception;
use App\Services\AirportApi\Traits\BuildingError;
use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\Entities\Contact;
use App\Services\AirportApi\Entities\Flight;
use App\Services\AirportApi\Entities\Passanger;
use App\Services\AirportApi\Entities\OrderRequest;
use App\Services\AirportApi\Entities\Order;
use App\Services\AirportApi\Entities\Resource;
use App\Services\AirportApi\Traits\HasRate;
use App\Services\AirportApi\Traits\HasPay;
use Illuminate\Support\Facades\Http;

class OrderService extends ApiService
{
    use HasRate;
    use HasPay;
    use BuildingError;

    protected OrderRequest $orderRequest;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'orders';
    }

    public function getOne(string $code): Order
    {
        $response = Http::withHeaders($this->getHeaders())
                        ->get($this->baseUrl . '/' . $code);

        if ($response->status() >= 400) {
            if (!empty($response->json()['errors'])) {
                foreach ($response->json()['errors'] as $key => $error) {
                    $this->addError($key, $error[0]);
                }
                throw new Exception($this->getErrors());
            } else {
                throw new Exception('Error order creation');
            }
        }

        return $this->buildOrderResponse($response->json());
    }

    /**
     * @throws Exception
     */
    public function create(): Order
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->post(
                        $this->baseUrl . $this->prepareQueryString($this->getQueryParameters()),
                        $this->orderRequest->toArray()
                    );

        if ($response->status() >= 400) {
            if (!empty($response->json()['errors'])) {
                foreach ($response->json()['errors'] as $key => $error) {
                    $this->addError($key, $error[0]);
                }
                throw new Exception($this->getErrors());
            } else {
                throw new Exception('Error order creation');
            }
        }

        return $this->buildOrderResponse($response->json());
    }

    public function pay(int $id): Order
    {
        $response = Http::withHeaders($this->getHeaders())
            ->patch($this->baseUrl . '/' . $id . '/pay', $this->getPaymentOptions());

        if ($response->status() >= 400) {
            if (!empty($response->json()['errors'])) {
                foreach ($response->json()['errors'] as $key => $error) {
                    $this->addError($key, $error[0]);
                }
                throw new Exception($this->getErrors());
            } else {
                throw new Exception('Error order creation');
            }
        }

        return $this->buildOrderResponse($response->json());
    }

    protected function buildOrderResponse(array $args): Order
    {
        $resource = $args['spans'][0]['resources'][0]['resource'];

        return new Order(
            contactName: $args['contactName'],
            total: $args['total'],
            status: $args['status'],
            resource: new Resource(
                id: $resource['id'],
                code: $resource['code'],
                name: $resource['name'],
                type: $resource['type'],
                kind: $resource['kind'],
                mode: $resource['mode'],
                flightDirection: $resource['flightDirection'],
            ),
            id: $args['id'],
        );
    }

    public function buildOrderRequest(OrderCreateRequest $request): self
    {
        $this->orderRequest = new OrderRequest(
            contractId: config('app.airports_api.contract'),
            resourceId: $request->resourceID,
            type: config('app.airports_api.order_type'),
            flight: new Flight( // If resource in departure - send arrival airport and contrary.
                number: $request->flightNumber,
                type: $request->resourceAirport == $request->departureAirport ? 'Arrival' : 'Departure',
                date: $request->resourceAirport == $request->departureAirport ?
                    $request->arrivalTime : $request->departureTime,
                cityCode: $request->resourceAirport == $request->departureAirport ?
                    $request->arrivalAirport : $request->departureAirport,
            ),
            passanger: new Passanger(
                fullName: $request->underName
            ),
            contact: new Contact(
                name: $request->contactName,
                phone: $request->contactPhone,
                email: $request->contactEmail,
            ),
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
