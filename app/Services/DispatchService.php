<?php

namespace App\Services;

use App\Repositories\DispatchRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class DispatchService
 * @package App\Services
 */
class DispatchService implements ServiceInterface
{
    /** @var DispatchRepository */
    protected $dispatchRepository;

    /**
     * DispatchService constructor.
     * @param DispatchRepository $dispatchRepository
     */
    public function __construct(DispatchRepository $dispatchRepository)
    {
        $this->dispatchRepository = $dispatchRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->dispatchRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->dispatchRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->dispatchRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->dispatchRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->dispatchRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->dispatchRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->dispatchRepository->whereBy($attributes, $fields);
    }
}
