<?php

namespace App\Services;

use App\Repositories\LogisticPlantRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LogisticPlantService
 * @package App\Services
 */
class LogisticPlantService implements ServiceInterface
{
    /** @var LogisticPlantRepository */
    protected $logisticPlantRepository;

    /**
     * LogisticPlantService constructor.
     * @param LogisticPlantRepository $logisticPlantRepository
     */
    public function __construct(LogisticPlantRepository $logisticPlantRepository)
    {
        $this->logisticPlantRepository = $logisticPlantRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->logisticPlantRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->logisticPlantRepository->getById($id);
    }

    public function getByUserId($userId)
        {
           return $this->logisticPlantRepository->getByUserId($userId);
    
        }
    
    public function save($data)
    {
        return $this->logisticPlantRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->logisticPlantRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->logisticPlantRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->logisticPlantRepository->create($data);
    }
}
