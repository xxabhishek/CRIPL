<?php

namespace App\Repositories;

use App\Models\Client;

/**
 * Class ClientRepository
 * @package App\Repositories
 */
class ClientRepository implements RepositoryInterface
{
    /** @var Client */
    protected $client;

    /**
     * ClientRepository constructor.
     * @param Client $client
     */
    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->client->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->client->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $client = new $this->client;
       $client->save($data);

        return $client->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $client = $this->getById($id);
        $client->update($data);

        return $client;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $client = $this->getById($id);
        $client->delete();

        return $client;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->client->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->client->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Client::create($data);
    }
}
