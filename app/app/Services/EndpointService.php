<?php

namespace App\Services;

use App\Repositories\EndpointRepository;

class EndpointService
{
    protected $repo;

    public function __construct(EndpointRepository $repo)
    {
        $this->repo = $repo;
    }

    public function create(array $data, $user)
    {
        $data['user_id'] = $user->id;

        return $this->repo->create($data);
    }

    public function list($user)
    {
        return $this->repo->getByUser($user->id);
    }
}