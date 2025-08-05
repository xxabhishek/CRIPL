<?php

namespace App\Repositories;

use App\Models\ManufacturerPlant;

/**
 * Class ManufacturerPlantRepository
 * @package App\Repositories
 */
class ManufacturerPlantRepository implements RepositoryInterface
{
    /** @var ManufacturerPlant */
    protected $manufacturerPlant;

    /**
     * ManufacturerPlantRepository constructor.
     * @param ManufacturerPlant $manufacturerPlant
     */
    public function __construct(ManufacturerPlant $manufacturerPlant)
    {
        $this->manufacturerPlant = $manufacturerPlant;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerPlant->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerPlant->findOrFail($id);
    }
    
 public function getByUserId($foreignKey)
{
    return $this->manufacturerPlant
        ->where('manufacturer_id', $foreignKey)
        ->pluck('plant_id')
        ->toArray();
}
    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $manufacturerPlant = new $this->manufacturerPlant;
       $manufacturerPlant->save($data);

        return $manufacturerPlant->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $manufacturerPlant = $this->getById($id);
        $manufacturerPlant->update($data);

        return $manufacturerPlant;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $manufacturerPlant = $this->getById($id);
        $manufacturerPlant->delete();

        return $manufacturerPlant;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->manufacturerPlant->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->manufacturerPlant->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return ManufacturerPlant::create($data);
    }
}
