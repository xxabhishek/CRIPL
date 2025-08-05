<?php

namespace App\Services;

use App\Repositories\GradeRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class GradeService
 * @package App\Services
 */
class GradeService implements ServiceInterface
{
    /** @var GradeRepository */
    protected $gradeRepository;

    /**
     * GradeService constructor.
     * @param GradeRepository $gradeRepository
     */
    public function __construct(GradeRepository $gradeRepository)
    {
        $this->gradeRepository = $gradeRepository;
    }
   
    public function getAll($fields = ["*"])
    {
        return $this->gradeRepository->getAll($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->gradeRepository->getById($id);
    }

    
    public function save($data)
    {
        return $this->gradeRepository->save($data);
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        return $this->gradeRepository->update($data, $id);
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        return $this->gradeRepository->delete($id);
    }
    
    public function create(array $data)
    {
        return $this->gradeRepository->create($data);
    }
    public function whereBy(array $attributes, $fields = ["*"])
    {
        return $this->gradeRepository->whereBy($attributes, $fields);
    }
}
