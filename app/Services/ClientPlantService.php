<?php

namespace App\Services;

use App\Repositories\ClientPlantRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ClientPlantService
 * @package App\Services
 */
class ClientPlantService implements ServiceInterface
{
    /** @var ClientPlantRepository */
    protected $clientPlantRepository;

    /**
     * ClientPlantService constructor.
     * @param ClientPlantRepository $clientPlantRepository
     */
    public function __construct(ClientPlantRepository $clientPlantRepository)
    {
        $this->clientPlantRepository = $clientPlantRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->clientPlantRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->clientPlantRepository->getById($id);
    }

    public function getByUserId($userId)
        {
           return $this->clientPlantRepository->getByUserId($userId);
    
        }
    
    public function save($data)
    {
        return $this->clientPlantRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->clientPlantRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->clientPlantRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->clientPlantRepository->create($data);
    }
}
