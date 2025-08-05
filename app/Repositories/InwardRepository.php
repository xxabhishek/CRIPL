<?php

namespace App\Repositories;

use App\Models\Inward;

/**
 * Class InwardRepository
 * @package App\Repositories
 */
class InwardRepository implements RepositoryInterface
{
    /** @var Inward */
    protected $inward;

    /**
     * InwardRepository constructor.
     * @param Inward $inward
     */
    public function __construct(Inward $inward)
    {
        $this->inward = $inward;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->inward->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->inward->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $inward = new $this->inward;
       $inward->save($data);

        return $inward->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $inward = $this->getById($id);
        $inward->update($data);
        return $inward;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $inward = $this->getById($id);
        $inward->delete();

        return $inward;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->inward->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->inward->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Inward::create($data);
    }
}
