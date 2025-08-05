<?php

namespace App\Services;

use App\Repositories\LineRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LineService
 * @package App\Services
 */
class LineService implements ServiceInterface
{
    /** @var LineRepository */
    protected $lineRepository;

    /**
     * LineService constructor.
     * @param LineRepository $lineRepository
     */
    public function __construct(LineRepository $lineRepository)
    {
        $this->lineRepository = $lineRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->lineRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->lineRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->lineRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->lineRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->lineRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->lineRepository->create($data);
    }
}
