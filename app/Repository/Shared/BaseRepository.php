<?php

namespace App\Repository\Shared;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements BaseRepositoryInterface
{
    public function __construct(
        protected Model $model
    ) {}


    /**
     * Method getAll
     *
     * @param string $orderBy
     *
     * @return Collection
     */
    public function getAll(string $orderBy): Collection
    {
        return $this->model->query()->orderBy($orderBy)->get();
    }

    /**
     * Method create
     *
     * @param array $data
     *
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->model->query()->create($data);
    }

    /**
     * Method update
     *
     * @param array $data
     * @param Model $model
     *
     * @return Model
     */
    public function update(array $data, Model $model): Model
    {
        $model->update($data);

        return $model;
    }

    /**
     * Method destroy
     *
     * @param Model $model
     *
     * @return bool
     */
    public function destroy(Model $model): bool
    {
        return $model->delete();
    }
}
