<?php

namespace App\Services;

use App\Repositories\PlantRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class PlantService
 * @package App\Services
 */
class PlantService implements ServiceInterface
{
    /** @var PlantRepository */
    protected $plantRepository;

    /**
     * PlantService constructor.
     * @param PlantRepository $plantRepository
     */
    public function __construct(PlantRepository $plantRepository)
    {
        $this->plantRepository = $plantRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->plantRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->plantRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->plantRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->plantRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->plantRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->plantRepository->create($data);
    }
}
