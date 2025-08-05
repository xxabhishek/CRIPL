<?php

namespace App\Services;

use App\Repositories\ManufacturerPlantRepository;
use Illuminate\Database\Eloquent\Collection;

use App\Models\Manufacturer;
/**
 * Class ManufacturerPlantService
 * @package App\Services
 */
class ManufacturerPlantService implements ServiceInterface
{
    /** @var ManufacturerPlantRepository */
    protected $manufacturerPlantRepository;

    /**
     * ManufacturerPlantService constructor.
     * @param ManufacturerPlantRepository $manufacturerPlantRepository
     */
    public function __construct(ManufacturerPlantRepository $manufacturerPlantRepository)
    {
        $this->manufacturerPlantRepository = $manufacturerPlantRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerPlantRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerPlantRepository->getById($id);
    }

        public function getByUserId($userId)
        {
           return $this->manufacturerPlantRepository->getByUserId($userId);
    
        }
    
    public function save($data)
    {
        return $this->manufacturerPlantRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->manufacturerPlantRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->manufacturerPlantRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->manufacturerPlantRepository->create($data);
    }
    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->manufacturerPlantRepository->whereBy($attributes, $fields);
    }
}
