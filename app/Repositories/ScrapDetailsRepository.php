<?php

namespace App\Repositories;

use App\Models\ScrapDetails;

/**
 * Class ScrapDetailsRepository
 * @package App\Repositories
 */
class ScrapDetailsRepository implements RepositoryInterface
{
    /** @var ScrapDetails */
    protected $ScrapDetails;

    /**
     * ScrapDetailsRepository constructor.
     * @param ScrapDetails $ScrapDetails
     */
    public function __construct(ScrapDetails $ScrapDetails)
    {
        $this->scrap = $ScrapDetails;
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
       $ScrapDetails = new $this->scrap;
       $ScrapDetails->save($data);

        return $ScrapDetails->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $ScrapDetails = $this->getById($id);
        $ScrapDetails->update($data);

        return $ScrapDetails;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $ScrapDetails = $this->getById($id);
        $ScrapDetails->delete();

        return $ScrapDetails;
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
        return ScrapDetails::create($data);
    }
}
