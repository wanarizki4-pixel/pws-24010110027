<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DistrictResource;
use App\Models\District;
use App\Models\City;
use App\Http\Requests\DistrictRequest;

class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return DistrictResource::collection(
            District::orderBy('code')->paginate(10)
        );
    }

    /**
     * Display districts belonging to a city.
     */
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()->orderBy('code')->paginate(10)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(District $district)
    {
        $district->load('city');

        return new DistrictResource($district);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    public function restore($id)
    {
        $district = District::onlyTrashed()->find($id);

        if (!$district) {
            return response()->json([
                'message' => 'Data not found.'
            ], 404);
        }

        if (City::onlyTrashed()->where('id', $district->city_id)->exists()) {
            return response()->json([
                'message' => 'City is deleted.'
            ], 409);
        }

        $district->restore();

        return new DistrictResource($district);
    }
}
