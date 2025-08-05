<?php

namespace App\Services;

use App\Repositories\LogisticRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LogisticService
 * @package App\Services
 */
class LogisticService implements ServiceInterface
{
    /** @var LogisticRepository */
    protected $logisticRepository;

    /**
     * LogisticService constructor.
     * @param LogisticRepository $logisticRepository
     */
    public function __construct(LogisticRepository $logisticRepository)
    {
        $this->logisticRepository = $logisticRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->logisticRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->logisticRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->logisticRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->logisticRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->logisticRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->logisticRepository->create($data);
    }
}
