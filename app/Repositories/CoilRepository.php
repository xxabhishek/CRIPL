<?php

namespace App\Repositories;

use App\Models\Coil;

/**
 * Class CoilRepository
 * @package App\Repositories
 */
class CoilRepository implements RepositoryInterface
{
    /** @var Coil */
    protected $Coil;

    /**
     * CoilRepository constructor.
     * @param Coil $Coil
     */
    public function __construct(Coil $Coil)
    {
        $this->Coil = $Coil;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->Coil->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->Coil->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $Coil = new $this->Coil;
       $Coil->save($data);

        return $Coil->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $Coil = $this->getById($id);
        $Coil->update($data);

        return $Coil;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $Coil = $this->getById($id);
        $Coil->delete();

        return $Coil;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->Coil->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->Coil->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Coil::create($data);
    }
}
