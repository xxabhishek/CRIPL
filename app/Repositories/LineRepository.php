<?php

namespace App\Repositories;

use App\Models\Line;

/**
 * Class LineRepository
 * @package App\Repositories
 */
class LineRepository implements RepositoryInterface
{
    /** @var Line */
    protected $line;

    /**
     * LineRepository constructor.
     * @param Line $line
     */
    public function __construct(Line $line)
    {
        $this->line = $line;
    }

    /**
     * @inheritDoc
     */
    public function getAll($fields = ["*"])
    {
        return $this->line->all($fields);
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        return $this->line->findOrFail($id);
    }
    

    /**
     * @inheritDoc
     */
    public function save($data)
    {
       $line = new $this->line;
       $line->save($data);

        return $line->fresh();
    }

    /**
     * @inheritDoc
     */
    public function update($data, $id)
    {
        $line = $this->getById($id);
        $line->update($data);

        return $line;
    }

    /**
     * @inheritDoc
     */
    public function delete($id)
    {
        $line = $this->getById($id);
        $line->delete();

        return $line;
    }

    /**
     * @inheritDoc
     */
    public function whereBy(array $attributes, array $fields = ["*"])
    {
        return $this->line->where($attributes)->get($fields);
    }

    /**
     * @inheritDoc
     */
    public function updateBy(array $where, array $attributes)
    {
        return $this->line->where($where)->update($attributes);
    }
    public function create(array $data)
    {
        return Line::create($data);
    }
}
