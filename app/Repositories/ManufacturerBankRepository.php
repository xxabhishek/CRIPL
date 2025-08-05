<?php

namespace App\Repositories;

use App\Models\ManufacturerBank;

/**
 * Class ManufacturerBankRepository
 * @package App\Repositories
 */
class ManufacturerBankRepository implements RepositoryInterface
{
    /** @var ManufacturerBank */
    protected $manufacturerBank;

    /**
     * ManufacturerBankRepository constructor.
     * @param ManufacturerBank $manufacturerBank
     */
    public function __construct(ManufacturerBank $manufacturerBank)
    {
        $this->manufacturerBank = $manufacturerBank;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerBank->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerBank->findOrFail($id);
    }
    
    public function getByUser($foreignKey)
{
    return $this->manufacturerBank->where('manufracturer_id', $foreignKey)->firstOrFail();
}

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $manufacturerBank = new $this->manufacturerBank;
       $manufacturerBank->save($data);

        return $manufacturerBank->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $manufacturerBank = $this->getById($id);
        $manufacturerBank->update($data);

        return $manufacturerBank;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $manufacturerBank = $this->getById($id);
        $manufacturerBank->delete();

        return $manufacturerBank;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->manufacturerBank->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->manufacturerBank->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return ManufacturerBank::create($data);
    }
}
