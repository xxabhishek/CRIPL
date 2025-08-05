<?php

namespace App\Services;

use App\Repositories\LogisticBankRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LogisticBankService
 * @package App\Services
 */
class LogisticBankService implements ServiceInterface
{
    /** @var LogisticBankRepository */
    protected $logisticBankRepository;

    /**
     * LogisticBankService constructor.
     * @param LogisticBankRepository $logisticBankRepository
     */
    public function __construct(LogisticBankRepository $logisticBankRepository)
    {
        $this->logisticBankRepository = $logisticBankRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->logisticBankRepository->getAll($fields);
    }

     public function getByUser($fields = ["*"])
    {
        return $this->logisticBankRepository->getByUser($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->logisticBankRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->logisticBankRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->logisticBankRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->logisticBankRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->logisticBankRepository->create($data);
    }
}
