<?php

namespace App\Services;

use App\Repositories\CoilRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class PlanDetailsService
 * @package App\Services
 */
class CoilService implements ServiceInterface
{
    /** @var CoilRepository */
    protected $CoilRepository;

    /**
     * PlanDetailsService constructor.
     * @param CoilRepository $CoilRepository
     */
    public function __construct(CoilRepository $CoilRepository)
    {
        $this->CoilRepository = $CoilRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->CoilRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->CoilRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->CoilRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->CoilRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->CoilRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->CoilRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->CoilRepository->whereBy($attributes, $fields);
    }
}
