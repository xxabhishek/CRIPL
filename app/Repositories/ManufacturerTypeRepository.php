<?php

namespace App\Repositories;

use App\Models\ManufacturerType;

/**
 * Class ManufacturerTypeRepository
 * @package App\Repositories
 */
class ManufacturerTypeRepository implements RepositoryInterface
{
    /** @var ManufacturerType */
    protected $manufacturerType;

    /**
     * ManufacturerTypeRepository constructor.
     * @param ManufacturerType $manufacturerType
     */
    public function __construct(ManufacturerType $manufacturerType)
    {
        $this->manufacturerType = $manufacturerType;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerType->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerType->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $manufacturerType = new $this->manufacturerType;
       $manufacturerType->save($data);

        return $manufacturerType->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $manufacturerType = $this->getById($id);
        $manufacturerType->update($data);

        return $manufacturerType;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $manufacturerType = $this->getById($id);
        $manufacturerType->delete();

        return $manufacturerType;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->manufacturerType->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->manufacturerType->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return ManufacturerType::create($data);
    }
}
