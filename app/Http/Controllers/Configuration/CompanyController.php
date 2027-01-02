<?php

namespace App\Http\Controllers\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\CompanyRequest;
use App\Models\Configuration\Company;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class CompanyController extends Controller
{
    public function index(): View
    {
        return view('admin.configuration.company.index');
    }

    public function get_data(): JsonResponse
    {
        $companies = Company::query()->select(['id', 'company_name', 'status', 'created_at']);

        return DataTables::of($companies)
            ->addColumn('action', function (Company $company): string {
                $escapedName = e($company->company_name);

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$company->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$company->id.', \''.$escapedName.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit Company"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$company->id.')" class="btn btn-danger" title="Delete Company"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(CompanyRequest $request): JsonResponse
    {
        Company::create([
            'company_name' => $request->validated('company_name'),
            'status' => true,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Company added successfully.',
        ]);
    }

    public function update(CompanyRequest $request, int $id): JsonResponse
    {
        $company = Company::findOrFail($id);
        $company->update([
            'company_name' => $request->validated('company_name'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Company updated successfully.',
        ]);
    }

    public function delete(int $id): JsonResponse
    {
        $company = Company::findOrFail($id);

        try {
            $company->delete();
        } catch (QueryException) {
            return response()->json([
                'status' => 403,
                'msg' => 'Cannot delete this company because products are linked to it.',
            ], 403);
        }

        return response()->json([
            'status' => 200,
            'msg' => 'Company deleted successfully.',
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:companies,id'],
        ]);

        $company = Company::findOrFail($validated['id']);
        $company->update([
            'status' => ! $company->status,
        ]);

        return response()->json([
            'status' => 200,
            'record_status' => $company->status ? 1 : 0,
        ]);
    }
}
