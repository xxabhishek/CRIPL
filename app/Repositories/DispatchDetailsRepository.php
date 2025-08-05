<?php

namespace App\Repositories;

use App\Models\DispatchDetails;

/**
 * Class DispatchDetailsRepository
 * @package App\Repositories
 */
class DispatchDetailsRepository implements RepositoryInterface
{
    /** @var DispatchDetails */
    protected $dispatchDetails;

    /**
     * DispatchDetailsRepository constructor.
     * @param DispatchDetails $dispatchDetails
     */
    public function __construct(DispatchDetails $dispatchDetails)
    {
        $this->disptach = $dispatchDetails;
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
       $dispatchDetails = new $this->disptach;
       $dispatchDetails->save($data);

        return $dispatchDetails->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $dispatchDetails = $this->getById($id);
        $dispatchDetails->update($data);

        return $dispatchDetails;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $dispatchDetails = $this->getById($id);
        $dispatchDetails->delete();

        return $dispatchDetails;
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
        return DispatchDetails::create($data);
    }
}
