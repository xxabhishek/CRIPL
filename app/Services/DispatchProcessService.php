<?php

namespace App\Services;

use App\Repositories\DispatchProcessRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class DispatchDetailsService
 * @package App\Services
 */
class DispatchProcessService implements ServiceInterface
{
    /** @var DispatchProcessRepository */
    protected $DispatchProcessRepository;

    /**
     * DispatchDetailsService constructor.
     * @param DispatchProcessRepository $DispatchProcessRepository
     */
    public function __construct(DispatchProcessRepository $DispatchProcessRepository)
    {
        $this->DispatchProcessRepository = $DispatchProcessRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->DispatchProcessRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->DispatchProcessRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->DispatchProcessRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->DispatchProcessRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->DispatchProcessRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->DispatchProcessRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->DispatchProcessRepository->whereBy($attributes, $fields);
    }
}
