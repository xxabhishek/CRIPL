<?php

namespace App\Repositories;

use App\Models\ClientPlant;

/**
 * Class ClientPlantRepository
 * @package App\Repositories
 */
class ClientPlantRepository implements RepositoryInterface
{
    /** @var ClientPlant */
    protected $clientPlant;

    /**
     * ClientPlantRepository constructor.
     * @param ClientPlant $clientPlant
     */
    public function __construct(ClientPlant $clientPlant)
    {
        $this->clientPlant = $clientPlant;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->clientPlant->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientPlant->findOrFail($id);
    }
    public function getByUserId($foreignKey)
    {
        return $this->clientPlant
            ->where('Client_id', $foreignKey)
            ->pluck('plant_id')
            ->toArray();
    }

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $clientPlant = new $this->clientPlant;
       $clientPlant->save($data);

        return $clientPlant->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $clientPlant = $this->getById($id);
        $clientPlant->update($data);

        return $clientPlant;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $clientPlant = $this->getById($id);
        $clientPlant->delete();

        return $clientPlant;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->clientPlant->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->clientPlant->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return ClientPlant::create($data);
    }
}
