<?php

namespace App\Repositories;

use App\Models\PlanProcess;

/**
 * Class PlanProcessRepository
 * @package App\Repositories
 */
class PlanProcessRepository implements RepositoryInterface
{
    /** @var PlanProcess */
    protected $PlanProcess;

    /**
     * PlanProcessRepository constructor.
     * @param PlanProcess $PlanProcess
     */
    public function __construct(PlanProcess $PlanProcess)
    {
        $this->PlanProcess = $PlanProcess;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->PlanProcess->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->PlanProcess->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $PlanProcess = new $this->PlanProcess;
       $PlanProcess->save($data);

        return $PlanProcess->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $PlanProcess = $this->getById($id);
        $PlanProcess->update($data);

        return $PlanProcess;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $PlanProcess = $this->getById($id);
        $PlanProcess->delete();

        return $PlanProcess;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->PlanProcess->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->PlanProcess->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return PlanProcess::create($data);
    }
}
