<?php

namespace App\Repositories;

use App\Models\LogisticBank;

/**
 * Class LogisticBankRepository
 * @package App\Repositories
 */
class LogisticBankRepository implements RepositoryInterface
{
    /** @var LogisticBank */
    protected $logisticBank;

    /**
     * LogisticBankRepository constructor.
     * @param LogisticBank $logisticBank
     */
    public function __construct(LogisticBank $logisticBank)
    {
        $this->logisticBank = $logisticBank;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->logisticBank->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->logisticBank->findOrFail($id);
    }
    
    public function getByUser($foreignKey)
{
    return $this->logisticBank->where('logistic_id', $foreignKey)->firstOrFail();
}

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $logisticBank = new $this->logisticBank;
       $logisticBank->save($data);

        return $logisticBank->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $logisticBank = $this->getById($id);
        $logisticBank->update($data);

        return $logisticBank;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $logisticBank = $this->getById($id);
        $logisticBank->delete();

        return $logisticBank;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->logisticBank->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->logisticBank->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return LogisticBank::create($data);
    }
}
