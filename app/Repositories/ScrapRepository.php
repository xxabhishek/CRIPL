<?php

namespace App\Repositories;

use App\Models\Scrap;

/**
 * Class scrapRepository
 * @package App\Repositories
 */
class ScrapRepository implements RepositoryInterface
{
    /** @var Scrap */
    protected $scrap;

    /**
     * scrapRepository constructor.
     * @param Scrap $scrap
     */
    public function __construct(Scrap $scrap)
    {
        $this->scrap = $scrap;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->scrap->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->scrap->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $scrap = new $this->scrap;
       $scrap->save($data);

        return $scrap->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $scrap = $this->getById($id);
        $scrap->update($data);

        return $scrap;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $scrap = $this->getById($id);
        $scrap->delete();

        return $scrap;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->scrap->where($attributes)->get($fields);       
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->scrap->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return scrap::create($data);
    }
}
