<?php

namespace App\Services;

use App\Repositories\InwardRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class InwardService
 * @package App\Services
 */
class InwardService implements ServiceInterface
{
    /** @var InwardRepository */
    protected $inwardRepository;

    /**
     * InwardService constructor.
     * @param InwardRepository $inwardRepository
     */
    public function __construct(InwardRepository $inwardRepository)
    {
        $this->inwardRepository = $inwardRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->inwardRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->inwardRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->inwardRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->inwardRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->inwardRepository->delete($id);
    }
    
    public function create(array $data)
    {
        // dd($data);
        return $this->inwardRepository->create($data);
    }

     public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->inwardRepository->whereBy($attributes, $fields);
    }
}
