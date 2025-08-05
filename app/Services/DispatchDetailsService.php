<?php

namespace App\Services;

use App\Repositories\DispatchDetailsRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class DispatchDetailsService
 * @package App\Services
 */
class DispatchDetailsService implements ServiceInterface
{
    /** @var DispatchDetailsRepository */
    protected $dispatchDetailsRepository;

    /**
     * DispatchDetailsService constructor.
     * @param DispatchDetailsRepository $dispatchDetailsRepository
     */
    public function __construct(DispatchDetailsRepository $dispatchDetailsRepository)
    {
        $this->dispatchDetailsRepository = $dispatchDetailsRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->dispatchDetailsRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->dispatchDetailsRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->dispatchDetailsRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->dispatchDetailsRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->dispatchDetailsRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->dispatchDetailsRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->dispatchDetailsRepository->whereBy($attributes, $fields);
    }
}
