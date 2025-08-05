<?php

namespace App\Services;

use App\Repositories\ManufacturerTypeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ManufacturerTypeService
 * @package App\Services
 */
class ManufacturerTypeService implements ServiceInterface
{
    /** @var ManufacturerTypeRepository */
    protected $manufacturerTypeRepository;

    /**
     * ManufacturerTypeService constructor.
     * @param ManufacturerTypeRepository $manufacturerTypeRepository
     */
    public function __construct(ManufacturerTypeRepository $manufacturerTypeRepository)
    {
        $this->manufacturerTypeRepository = $manufacturerTypeRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerTypeRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerTypeRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->manufacturerTypeRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->manufacturerTypeRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->manufacturerTypeRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->manufacturerTypeRepository->create($data);
    }
}
