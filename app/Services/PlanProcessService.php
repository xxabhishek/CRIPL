<?php

namespace App\Services;

use App\Repositories\PlanProcessRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class PlanProcessService
 * @package App\Services
 */
class PlanProcessService implements ServiceInterface
{
    /** @var PlanProcessRepository */
    protected $PlanProcessRepository;

    /**
     * PlanProcessService constructor.
     * @param PlanProcessRepository $PlanProcessRepository
     */
    public function __construct(PlanProcessRepository $PlanProcessRepository)
    {
        $this->PlanProcessRepository = $PlanProcessRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->PlanProcessRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->PlanProcessRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->PlanProcessRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->PlanProcessRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->PlanProcessRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->PlanProcessRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->PlanProcessRepository->whereBy($attributes, $fields);
    }
}
