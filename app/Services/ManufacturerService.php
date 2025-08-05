<?php

namespace App\Services;

use App\Repositories\ManufacturerRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ManufacturerService
 * @package App\Services
 */
class ManufacturerService implements ServiceInterface
{
    /** @var ManufacturerRepository */
    protected $manufacturerRepository;

    /**
     * ManufacturerService constructor.
     * @param ManufacturerRepository $manufacturerRepository
     */
    public function __construct(ManufacturerRepository $manufacturerRepository)
    {
        $this->manufacturerRepository = $manufacturerRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->manufacturerRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->manufacturerRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->manufacturerRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->manufacturerRepository->create($data);
    }
}
