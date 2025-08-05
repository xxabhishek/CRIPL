<?php

namespace App\Repositories;

use App\Models\Dispatch;

/**
 * Class DispatchRepository
 * @package App\Repositories
 */
class DispatchRepository implements RepositoryInterface
{
    /** @var Dispatch */
    protected $dispatch;

    /**
     * DispatchRepository constructor.
     * @param Dispatch $dispatch
     */
    public function __construct(Dispatch $dispatch)
    {
        $this->disptach = $dispatch;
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
       $dispatch = new $this->disptach;
       $dispatch->save($data);

        return $dispatch->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $dispatch = $this->getById($id);
        $dispatch->update($data);

        return $dispatch;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $dispatch = $this->getById($id);
        $dispatch->delete();

        return $dispatch;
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
        return Dispatch::create($data);
    }
}
