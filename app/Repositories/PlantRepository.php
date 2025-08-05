<?php

namespace App\Repositories;

use App\Models\Plant;

/**
 * Class PlantRepository
 * @package App\Repositories
 */
class PlantRepository implements RepositoryInterface
{
    /** @var Plant */
    protected $plant;

    /**
     * PlantRepository constructor.
     * @param Plant $plant
     */
    public function __construct(Plant $plant)
    {
        $this->plant = $plant;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->plant->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->plant->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $plant = new $this->plant;
       $plant->save($data);

        return $plant->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $plant = $this->getById($id);
        $plant->update($data);

        return $plant;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $plant = $this->getById($id);
        $plant->delete();

        return $plant;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->plant->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->plant->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Plant::create($data);
    }
}
