<?php

namespace App\Services;

use App\Repositories\PlanDetailsRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class PlanDetailsService
 * @package App\Services
 */
class PlanDetailsService implements ServiceInterface
{
    /** @var PlanDetailsRepository */
    protected $planDetailsRepository;

    /**
     * PlanDetailsService constructor.
     * @param PlanDetailsRepository $planDetailsRepository
     */
    public function __construct(PlanDetailsRepository $planDetailsRepository)
    {
        $this->planDetailsRepository = $planDetailsRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->planDetailsRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->planDetailsRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->planDetailsRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->planDetailsRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->planDetailsRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->planDetailsRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->planDetailsRepository->whereBy($attributes, $fields);
    }
}
