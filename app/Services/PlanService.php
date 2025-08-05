<?php

namespace App\Services;

use App\Repositories\PlanRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Plan;
/**
 * Class PlanService
 * @package App\Services
 */
class PlanService implements ServiceInterface
{
    /** @var PlanRepository */
    protected $planRepository;

    /**
     * PlanService constructor.
     * @param PlanRepository $planRepository
     */
    public function __construct(PlanRepository $planRepository)
    {
        $this->planRepository = $planRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->planRepository->getAll($fields);
    }
    public function getAllOrderedBy(string $column, string $order = 'asc')
    {
        return Plan::orderBy($column, $order)->get();
    }
    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->planRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->planRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->planRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->planRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->planRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->planRepository->whereBy($attributes, $fields);
    }
}
