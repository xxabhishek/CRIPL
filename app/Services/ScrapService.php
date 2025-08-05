<?php

namespace App\Services;

use App\Repositories\ScrapRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class DispatchDetailsService
 * @package App\Services
 */
class ScrapService implements ServiceInterface
{
    /** @var ScrapRepository */
    protected $ScrapRepository;

    /**
     * DispatchDetailsService constructor.
     * @param ScrapRepository $ScrapRepository
     */
    public function __construct(ScrapRepository $ScrapRepository)
    {
        $this->ScrapRepository = $ScrapRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->ScrapRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->ScrapRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->ScrapRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->ScrapRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->ScrapRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->ScrapRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->ScrapRepository->whereBy($attributes, $fields);
    }
}
