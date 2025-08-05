<?php

namespace App\Services;

use App\Repositories\ClientRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ClientService
 * @package App\Services
 */
class ClientService implements ServiceInterface
{
    /** @var ClientRepository */
    protected $clientRepository;

    /**
     * ClientService constructor.
     * @param ClientRepository $clientRepository
     */
    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->clientRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->clientRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->clientRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->clientRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->clientRepository->create($data);
    }
}
