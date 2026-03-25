<?php

namespace App\Repositories;

use App\Models\Endpoint;

class EndpointRepository
{
    public function create(array $data): Endpoint
    {
        return Endpoint::create($data);
    }

    public function getByUser($userId)
    {
        return Endpoint::where('user_id', $userId)->get();
    }
}