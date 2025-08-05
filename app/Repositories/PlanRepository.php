<?php

namespace App\Repositories;

use App\Models\Plan;

/**
 * Class PlanRepository
 * @package App\Repositories
 */
class PlanRepository implements RepositoryInterface
{
    /** @var Plan */
    protected $plan;

    /**
     * PlanRepository constructor.
     * @param Plan $plan
     */
    public function __construct(Plan $plan)
    {
        $this->plan = $plan;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->plan->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->plan->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $plan = new $this->plan;
       $plan->save($data);

        return $plan->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $plan = $this->getById($id);
        $plan->update($data);

        return $plan;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $plan = $this->getById($id);
        $plan->delete();

        return $plan;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
       // return $this->plan->where($attributes)->get($fields);

        $query = $this->plan->where($attributes);

        if ( in_array('plan_weight', $fields)) {
            return $query->sum('plan_weight');
        }

        return $query->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->plan->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Plan::create($data);
    }
}
