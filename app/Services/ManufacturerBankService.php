<?php

namespace App\Services;

use App\Repositories\ManufacturerBankRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ManufacturerBankService
 * @package App\Services
 */
class ManufacturerBankService implements ServiceInterface
{
    /** @var ManufacturerBankRepository */
    protected $manufacturerBankRepository;

    /**
     * ManufacturerBankService constructor.
     * @param ManufacturerBankRepository $manufacturerBankRepository
     */
    public function __construct(ManufacturerBankRepository $manufacturerBankRepository)
    {
        $this->manufacturerBankRepository = $manufacturerBankRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->manufacturerBankRepository->getAll($fields);
    }

     public function getByUser($fields = ["*"])
    {
        return $this->manufacturerBankRepository->getByUser($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->manufacturerBankRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->manufacturerBankRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->manufacturerBankRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->manufacturerBankRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->manufacturerBankRepository->create($data);
    }
}
