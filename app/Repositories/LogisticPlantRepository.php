<?php

namespace App\Repositories;

use App\Models\LogisticPlant;

/**
 * Class LogisticPlantRepository
 * @package App\Repositories
 */
class LogisticPlantRepository implements RepositoryInterface
{
    /** @var LogisticPlant */
    protected $logisticPlant;

    /**
     * LogisticPlantRepository constructor.
     * @param LogisticPlant $logisticPlant
     */
    public function __construct(LogisticPlant $logisticPlant)
    {
        $this->logisticPlant = $logisticPlant;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->logisticPlant->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->logisticPlant->findOrFail($id);
    }
    public function getByUserId($foreignKey)
    {
        return $this->logisticPlant
            ->where('logistic_id', $foreignKey)
            ->pluck('plant_id')
            ->toArray();
    }

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $logisticPlant = new $this->logisticPlant;
       $logisticPlant->save($data);

        return $logisticPlant->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $logisticPlant = $this->getById($id);
        $logisticPlant->update($data);

        return $logisticPlant;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $logisticPlant = $this->getById($id);
        $logisticPlant->delete();

        return $logisticPlant;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->logisticPlant->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->logisticPlant->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return LogisticPlant::create($data);
    }
}
