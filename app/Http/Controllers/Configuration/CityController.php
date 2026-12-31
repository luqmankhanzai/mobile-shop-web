<?php

namespace App\Http\Controllers\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\CityRequest;
use App\Models\Configuration\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class CityController extends Controller
{
    /**
     * Display the city listing page.
     */
    public function index(): View
    {
        return view('admin.configuration.city.index');
    }

    /**
     * Return city records for DataTables.
     */
    public function get_data(): JsonResponse
    {
        $cities = City::query()->select(['id', 'city_name', 'city_status', 'created_at']);

        return DataTables::of($cities)
            ->addColumn('action', function (City $city): string {
                $escapedName = e($city->city_name);

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$city->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$city->id.', \''.$escapedName.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit City"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$city->id.')" class="btn btn-danger" title="Delete City"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Store a newly created city.
     */
    public function store(CityRequest $request): JsonResponse
    {
        City::create([
            'city_name' => $request->validated('city_name'),
            'city_status' => 1,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'City added successfully.',
        ]);
    }

    /**
     * Update the specified city.
     */
    public function update(CityRequest $request, int $id): JsonResponse
    {
        $city = City::findOrFail($id);
        $city->update([
            'city_name' => $request->validated('city_name'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'City updated successfully.',
        ]);
    }

    /**
     * Delete the specified city.
     */
    public function delete(int $id): JsonResponse
    {
        $city = City::findOrFail($id);
        $city->delete();

        return response()->json([
            'status' => 200,
            'msg' => 'City deleted successfully.',
        ]);
    }

    /**
     * Toggle the active status of a city.
     */
    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:cities,id'],
        ]);

        $city = City::findOrFail($validated['id']);
        $city->update([
            'city_status' => $city->city_status === 1 ? 0 : 1,
        ]);

        return response()->json([
            'status' => 200,
            'city_status' => $city->city_status,
        ]);
    }
}
