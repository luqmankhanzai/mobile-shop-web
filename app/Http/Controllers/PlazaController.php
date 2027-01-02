<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlazaRequest;
use App\Models\Configuration\City;
use App\Models\Plaza;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class PlazaController extends Controller
{
    public function index(): View
    {
        $cities = City::query()
            ->where('city_status', 1)
            ->orderBy('city_name')
            ->get(['id', 'city_name']);

        return view('admin.plaza.index', compact('cities'));
    }

    public function get_data(): JsonResponse
    {
        $plazas = Plaza::query()
            ->with('city:id,city_name')
            ->select(['id', 'city_id', 'plaza_name', 'address', 'status', 'created_at']);

        return DataTables::of($plazas)
            ->addColumn('city_name', fn (Plaza $plaza): string => $plaza->city?->city_name ?? '-')
            ->editColumn('address', fn (Plaza $plaza): string => $plaza->address ?: '-')
            ->addColumn('action', function (Plaza $plaza): string {
                $escapedName = e($plaza->plaza_name);
                $escapedAddress = e($plaza->address ?? '');

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$plaza->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$plaza->id.', '.$plaza->city_id.', \''.$escapedName.'\', \''.$escapedAddress.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit Plaza"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$plaza->id.')" class="btn btn-danger" title="Delete Plaza"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(PlazaRequest $request): JsonResponse
    {
        Plaza::create([
            'city_id' => $request->validated('city_id'),
            'plaza_name' => $request->validated('plaza_name'),
            'address' => $request->validated('address'),
            'status' => true,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Plaza added successfully.',
        ]);
    }

    public function update(PlazaRequest $request, int $id): JsonResponse
    {
        $plaza = Plaza::findOrFail($id);
        $plaza->update([
            'city_id' => $request->validated('city_id'),
            'plaza_name' => $request->validated('plaza_name'),
            'address' => $request->validated('address'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Plaza updated successfully.',
        ]);
    }

    public function delete(int $id): JsonResponse
    {
        $plaza = Plaza::findOrFail($id);

        try {
            $plaza->delete();
        } catch (QueryException) {
            return response()->json([
                'status' => 403,
                'msg' => 'Cannot delete this plaza because shops or reports are linked to it.',
            ], 403);
        }

        return response()->json([
            'status' => 200,
            'msg' => 'Plaza deleted successfully.',
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:plazas,id'],
        ]);

        $plaza = Plaza::findOrFail($validated['id']);
        $plaza->update([
            'status' => ! $plaza->status,
        ]);

        return response()->json([
            'status' => 200,
            'record_status' => $plaza->status ? 1 : 0,
        ]);
    }
}
