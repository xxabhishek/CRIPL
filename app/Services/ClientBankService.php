<?php

namespace App\Services;

use App\Repositories\ClientBankRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ClientBankService
 * @package App\Services
 */
class ClientBankService implements ServiceInterface
{
    /** @var ClientBankRepository */
    protected $clientBankRepository;

    /**
     * ClientBankService constructor.
     * @param ClientBankRepository $clientBankRepository
     */
    public function __construct(ClientBankRepository $clientBankRepository)
    {
        $this->clientBankRepository = $clientBankRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->clientBankRepository->getAll($fields);
    }

     public function getByUser($fields = ["*"])
    {
        return $this->clientBankRepository->getByUser($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientBankRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->clientBankRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->clientBankRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->clientBankRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->clientBankRepository->create($data);
    }
}
