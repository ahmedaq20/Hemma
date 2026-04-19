<?php

namespace App\Repositories\Eloquent;

use App\Models\Person;
use App\Repositories\Contracts\PersonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PersonRepository extends BaseRepository implements PersonRepositoryInterface
{
    /**
     * PersonRepository constructor
     */
    public function __construct(Person $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritDoc
     */
    public function getByArea(int $areaId, array $columns = ['*']): Collection
    {
        return $this->model->where('area_id', $areaId)->get($columns);
    }

    /**
     * @inheritDoc
     */
    public function getByStatus(string $status, ?int $areaId = null): Collection
    {
        $query = $this->model->where('status', $status);

        if ($areaId !== null) {
            $query->where('area_id', $areaId);
        }

        return $query->get();
    }

    /**
     * @inheritDoc
     */
    public function getByHealthStatus(string $healthStatus, ?int $areaId = null): Collection
    {
        $query = $this->model->where('health_status', '!=', $healthStatus);

        if ($areaId !== null) {
            $query->where('area_id', $areaId);
        }

        return $query->get();
    }

    /**
     * @inheritDoc
     */
    public function getIncompleteData(?int $areaId = null): Collection
    {
        $query = $this->model->query()
            ->where('social_status', 'married')
            ->whereNull('wife_id_number');

        if ($areaId !== null) {
            $query->where('area_id', $areaId);
        }

        return $query->get();
    }

    /**
     * @inheritDoc
     */
    public function idNumberExists(string $idNumber): bool
    {
        return $this->model->where('id_number', $idNumber)->exists();
    }

    /**
     * @inheritDoc
     */
    public function phoneExists(string $phone): bool
    {
        return $this->model->where('phone', $phone)->exists();
    }

    /**
     * @inheritDoc
     */
    public function isRegisteredAsWife(string $idNumber): bool
    {
        return $this->model->where(function ($query) use ($idNumber) {
            $query->where('wife_id_number', $idNumber)
                ->orWhere('wife_id_number2', $idNumber)
                ->orWhere('wife_id_number3', $idNumber)
                ->orWhere('wife_id_number4', $idNumber);
        })->exists();
    }

    /**
     * @inheritDoc
     */
    public function getAllWithArea(?int $areaId = null): Collection
    {
        $query = $this->model->with(['area:id,name', 'creator:id,name']);

        if ($areaId !== null) {
            $query->where('area_id', $areaId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * @inheritDoc
     */
    public function searchByIdNumber(string $idNumber): ?Person
    {
        return $this->model->where('id_number', $idNumber)->first();
    }
}
