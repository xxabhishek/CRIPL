<?php

namespace App\Repositories;

use App\Models\MaterialType;

/**
 * Class MaterialTypeRepository
 * @package App\Repositories
 */
class MaterialTypeRepository implements RepositoryInterface
{
    /** @var MaterialType */
    protected $materialtype;

    /**
     * PlanRepository constructor.
     * @param MaterialType $materialtype
     */
    public function __construct(MaterialType $materialtype)
    {
        $this->materialtype = $materialtype;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->materialtype->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->materialtype->findOrFail($id);
    }


    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $materialtype = new $this->materialtype;
       $materialtype->save($data);

        return $materialtype->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $materialtype = $this->getById($id);
        $materialtype->update($data);

        return $materialtype;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $materialtype = $this->getById($id);
        $materialtype->delete();

        return $materialtype;
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->materialtype->where($where)->update($attributes);
    }

    public function create(array $data)
    {
        return MaterialType::create($data);
    }

    /**
     * @inheritDoc
     */

     public function whereBy(array $attributes, array $fields = ["*"])
     {
        // return $this->plan->where($attributes)->get($fields);
 
         $query = $this->materialtype->where($attributes);
 
        //  if ( in_array('plan_weight', $fields)) {
        //      return $query->sum('plan_weight');
        //  }
 
         return $query->get($fields);
     }
 
 
}



