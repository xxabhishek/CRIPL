<?php

namespace App\Repositories;

use App\Models\Grade;

/**
 * Class GradeRepository
 * @package App\Repositories
 */
class GradeRepository implements RepositoryInterface
{
    /** @var Grade */
    protected $grade;

    /**
     * GradeRepository constructor.
     * @param Grade $grade
     */
    public function __construct(Grade $grade)
    {
        $this->grade = $grade;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->grade->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->grade->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $grade = new $this->grade;
       $grade->save($data);

        return $grade->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
       
        $grade = $this->getById($id);
        $grade->update($data);

        return $grade;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $grade = $this->getById($id);
        $grade->delete();

        return $grade;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->grade->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->grade->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Grade::create($data);
    }
}
