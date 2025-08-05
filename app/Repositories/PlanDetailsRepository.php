<?php

namespace App\Repositories;

use App\Models\PlanDetails;

/**
 * Class PlanDetailsRepository
 * @package App\Repositories
 */
class PlanDetailsRepository implements RepositoryInterface
{
    /** @var PlanDetails */
    protected $planDetails;

    /**
     * PlanDetailsRepository constructor.
     * @param PlanDetails $planDetails
     */
    public function __construct(PlanDetails $planDetails)
    {
        $this->planDetails = $planDetails;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->planDetails->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->planDetails->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $planDetails = new $this->planDetails;
       $planDetails->save($data);

        return $planDetails->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $planDetails = $this->getById($id);
        $planDetails->update($data);

        return $planDetails;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $planDetails = $this->getById($id);
        $planDetails->delete();

        return $planDetails;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->planDetails->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->planDetails->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return PlanDetails::create($data);
    }
}
