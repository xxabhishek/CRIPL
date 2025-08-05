<?php

namespace App\Services;

use App\Repositories\MaterialTypeRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Models\MaterialType;
/**
 * Class PlanService
 * @package App\Services
 */
class MaterialTypeService implements ServiceInterface
{
    /** @var MaterialTypeRepository */
    protected $materialtypeRepository;

    /**
     * MaterialTypeService constructor.
     * @param materialtypeRepository $materialtypeRepository
     */
    public function __construct(MaterialTypeRepository $materialtypeRepository)
    {
        $this->materialtypeRepository = $materialtypeRepository;
    }

   
    public function getAll($fields = ["*"])
    {
        return $this->materialtypeRepository->getAll($fields);
    }
    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->materialtypeRepository->getById($id);
    }

    /**
     * @inheritDoc
     */
    public function save($data)
    {
        return $this->materialtypeRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->materialtypeRepository->update($data, $id);
    }

    public function delete($id)
    {
        return $this->materialtypeRepository->delete($id);
    }


}
