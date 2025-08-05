<?php

namespace App\Repositories;

use App\Models\Logistic;

/**
 * Class LogisticRepository
 * @package App\Repositories
 */
class LogisticRepository implements RepositoryInterface
{
    /** @var Logistic */
    protected $logistic;

    /**
     * LogisticRepository constructor.
     * @param Logistic $logistic
     */
    public function __construct(Logistic $logistic)
    {
        $this->logistic = $logistic;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->logistic->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->logistic->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $logistic = new $this->logistic;
       $logistic->save($data);

        return $logistic->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $logistic = $this->getById($id);
        $logistic->update($data);

        return $logistic;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $logistic = $this->getById($id);
        $logistic->delete();

        return $logistic;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->logistic->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->logistic->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Logistic::create($data);
    }
}
