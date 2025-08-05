<?php

namespace App\Repositories;

use App\Models\ClientType;

/**
 * Class ClientTypeRepository
 * @package App\Repositories
 */
class ClientTypeRepository implements RepositoryInterface
{
    /** @var ClientType */
    protected $clientType;

    /**
     * ClientTypeRepository constructor.
     * @param ClientType $clientType
     */
    public function __construct(ClientType $clientType)
    {
        $this->clientType = $clientType;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->clientType->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientType->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $clientType = new $this->clientType;
       $clientType->save($data);

        return $clientType->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $clientType = $this->getById($id);
        $clientType->update($data);

        return $clientType;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $clientType = $this->getById($id);
        $clientType->delete();

        return $clientType;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->clientType->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->clientType->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return ClientType::create($data);
    }
}
