<?php

namespace App\Http\Controllers\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\ProductRequest;
use App\Models\Configuration\Company;
use App\Models\Configuration\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    public function index(): View
    {
        $companies = Company::query()
            ->where('status', true)
            ->orderBy('company_name')
            ->get(['id', 'company_name']);

        return view('admin.configuration.product.index', compact('companies'));
    }

    public function get_data(): JsonResponse
    {
        $products = Product::query()
            ->with('company:id,company_name')
            ->select(['id', 'company_id', 'product_name', 'status', 'created_at']);

        return DataTables::of($products)
            ->addColumn('company_name', fn (Product $product): string => $product->company?->company_name ?? '-')
            ->addColumn('action', function (Product $product): string {
                $escapedName = e($product->product_name);

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$product->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$product->id.', '.$product->company_id.', \''.$escapedName.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit Product"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$product->id.')" class="btn btn-danger" title="Delete Product"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        Product::create([
            'company_id' => $request->validated('company_id'),
            'product_name' => $request->validated('product_name'),
            'status' => true,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Product added successfully.',
        ]);
    }

    public function update(ProductRequest $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->update([
            'company_id' => $request->validated('company_id'),
            'product_name' => $request->validated('product_name'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Product updated successfully.',
        ]);
    }

    public function delete(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        try {
            $product->delete();
        } catch (QueryException) {
            return response()->json([
                'status' => 403,
                'msg' => 'Cannot delete this product because variants are linked to it.',
            ], 403);
        }

        return response()->json([
            'status' => 200,
            'msg' => 'Product deleted successfully.',
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['id']);
        $product->update([
            'status' => ! $product->status,
        ]);

        return response()->json([
            'status' => 200,
            'record_status' => $product->status ? 1 : 0,
        ]);
    }
}
