<?php

namespace App\Services;

use App\Repositories\ScrapDetailsRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class DispatchDetailsService
 * @package App\Services
 */
class ScrapDetailsService implements ServiceInterface
{
    /** @var ScrapDetailsRepository */
    protected $ScrapDetailsRepository;

    /**
     * DispatchDetailsService constructor.
     * @param ScrapDetailsRepository $ScrapDetailsRepository
     */
    public function __construct(ScrapDetailsRepository $ScrapDetailsRepository)
    {
        $this->ScrapDetailsRepository = $ScrapDetailsRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->ScrapDetailsRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->ScrapDetailsRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->ScrapDetailsRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->ScrapDetailsRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->ScrapDetailsRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->ScrapDetailsRepository->create($data);
    }

    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->ScrapDetailsRepository->whereBy($attributes, $fields);
    }
}
