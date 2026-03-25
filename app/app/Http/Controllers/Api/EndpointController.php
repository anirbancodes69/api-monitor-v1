<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEndpointRequest;
use App\Services\EndpointService;
use Illuminate\Http\Request;

class EndpointController extends Controller
{
    protected $service;

    public function __construct(EndpointService $service)
    {
        $this->service = $service;
    }

    public function store(StoreEndpointRequest $request)
    {
        $endpoint = $this->service->create(
            $request->validated(),
            $request->user()
        );

        return response()->json($endpoint);
    }

    public function index(Request $request)
    {
        return response()->json(
            $this->service->list($request->user())
        );
    }
}
