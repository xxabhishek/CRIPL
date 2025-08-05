<?php

namespace App\Repositories;

use App\Models\Manufacturer;

/**
 * Class ManufacturerRepository
 * @package App\Repositories
 */
class ManufacturerRepository implements RepositoryInterface
{
    /** @var Manufacturer */
    protected $manufacturer;

    /**
     * ManufacturerRepository constructor.
     * @param Manufacturer $manufacturer
     */
    public function __construct(Manufacturer $manufacturer)
    {
        $this->manufacturer = $manufacturer;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->manufacturer->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturer->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $manufacturer = new $this->manufacturer;
       $manufacturer->save($data);

        return $manufacturer->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $manufacturer = $this->getById($id);
        $manufacturer->update($data);

        return $manufacturer;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $manufacturer = $this->getById($id);
        $manufacturer->delete();

        return $manufacturer;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->manufacturer->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->manufacturer->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Manufacturer::create($data);
    }
}
