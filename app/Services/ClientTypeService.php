<?php

namespace App\Services;

use App\Repositories\ClientTypeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ClientTypeService
 * @package App\Services
 */
class ClientTypeService implements ServiceInterface
{
    /** @var ClientTypeRepository */
    protected $clientTypeRepository;

    /**
     * ClientTypeService constructor.
     * @param ClientTypeRepository $clientTypeRepository
     */
    public function __construct(ClientTypeRepository $clientTypeRepository)
    {
        $this->clientTypeRepository = $clientTypeRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->clientTypeRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientTypeRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->clientTypeRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->clientTypeRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->clientTypeRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->clientTypeRepository->create($data);
    }
}
