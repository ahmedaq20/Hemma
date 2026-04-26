<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\ApprovePersonRequest;
use App\Http\Requests\Relief\StorePersonRequest;
use App\Http\Requests\Relief\UpdatePersonRequest;
use App\Http\Resources\PersonResource;
use App\Models\Person;
use App\Services\PersonService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PersonController extends Controller
{
    public function __construct(private readonly PersonService $personService) {}

    public function index(): AnonymousResourceCollection
    {
        $people = Person::query()
            ->with(['area', 'zone', 'health'])
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->when(request('area'), fn ($query, $area) => $query->where('area_id', $area))
            ->when(request('zone'), fn ($query, $zone) => $query->where('zone_id', $zone))
            ->paginate();

        return PersonResource::collection($people);
    }

    public function store(StorePersonRequest $request): PersonResource
    {
        return new PersonResource($this->personService->store($request->validated()));
    }

    public function show(Person $person): PersonResource
    {
        return new PersonResource($person->load(['area', 'zone', 'health']));
    }

    public function update(UpdatePersonRequest $request, Person $person): PersonResource
    {
        return new PersonResource($this->personService->update($person, $request->validated()));
    }

    public function approve(ApprovePersonRequest $request, Person $person): PersonResource
    {
        return new PersonResource($this->personService->approve($person, $request->boolean('approved')));
    }
}
