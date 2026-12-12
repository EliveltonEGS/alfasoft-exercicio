<?php

namespace App\Repository\Shared;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{

    /**
     * Method getAll
     *
     * @param string $orderBy
     *
     * @return Collection
     */
    public function getAll(string $orderBy): Collection;

    /**
     * Method create
     *
     * @param array $data
     *
     * @return Model
     */
    public function create(array $data): Model;

    /**
     * Method update
     *
     * @param array $data
     * @param Model $model
     *
     * @return Model
     */
    public function update(array $data, Model $model): Model;

    /**
     * Method destroy
     *
     * @param Model $model
     *
     * @return bool
     */
    public function destroy(Model $model): bool;
}
