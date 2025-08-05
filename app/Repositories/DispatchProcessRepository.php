<?php

namespace App\Repositories;

use App\Models\DispatchProcess;

/**
 * Class DispatchProcessRepository
 * @package App\Repositories
 */
class DispatchProcessRepository implements RepositoryInterface
{
    /** @var DispatchProcess */
    protected $DispatchProcess;

    /**
     * DispatchProcessRepository constructor.
     * @param DispatchProcess $DispatchProcess
     */
    public function __construct(DispatchProcess $DispatchProcess)
    {
        $this->disptach = $DispatchProcess;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->disptach->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->disptach->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $DispatchProcess = new $this->disptach;
       $DispatchProcess->save($data);

        return $DispatchProcess->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $DispatchProcess = $this->getById($id);
        $DispatchProcess->update($data);

        return $DispatchProcess;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $DispatchProcess = $this->getById($id);
        $DispatchProcess->delete();

        return $DispatchProcess;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->disptach->where($attributes)->get($fields);       
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->disptach->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return DispatchProcess::create($data);
    }
}
