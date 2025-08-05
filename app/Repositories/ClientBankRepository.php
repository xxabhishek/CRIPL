<?php

namespace App\Repositories;

use App\Models\ClientBank;

/**
 * Class ClientBankRepository
 * @package App\Repositories
 */
class ClientBankRepository implements RepositoryInterface
{
    /** @var ClientBank */
    protected $clientBank;

    /**
     * ClientBankRepository constructor.
     * @param ClientBank $clientBank
     */
    public function __construct(ClientBank $clientBank)
    {
        $this->clientBank = $clientBank;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->clientBank->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientBank->findOrFail($id);
    }
    
    public function getByUser($foreignKey)
{
    return $this->clientBank->where('Client_id', $foreignKey)->firstOrFail();
}

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $clientBank = new $this->clientBank;
       $clientBank->save($data);

        return $clientBank->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $clientBank = $this->getById($id);
        $clientBank->update($data);

        return $clientBank;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $clientBank = $this->getById($id);
        $clientBank->delete();

        return $clientBank;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->clientBank->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->clientBank->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return ClientBank::create($data);
    }
}
