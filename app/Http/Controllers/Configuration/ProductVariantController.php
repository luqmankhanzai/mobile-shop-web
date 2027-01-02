<?php

namespace App\Http\Controllers\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\ProductVariantRequest;
use App\Models\Configuration\Product;
use App\Models\Configuration\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ProductVariantController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with('company:id,company_name')
            ->where('status', true)
            ->orderBy('product_name')
            ->get(['id', 'company_id', 'product_name']);

        return view('admin.configuration.product_variant.index', compact('products'));
    }

    public function get_data(): JsonResponse
    {
        $variants = ProductVariant::query()
            ->with('product.company:id,company_name')
            ->select(['id', 'product_id', 'ram', 'storage', 'status', 'created_at']);

        return DataTables::of($variants)
            ->addColumn('product_label', function (ProductVariant $variant): string {
                $company = $variant->product?->company?->company_name;
                $product = $variant->product?->product_name ?? '-';

                return $company ? "{$company} - {$product}" : $product;
            })
            ->addColumn('action', function (ProductVariant $variant): string {
                $escapedRam = e($variant->ram);
                $escapedStorage = e($variant->storage);

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$variant->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$variant->id.', '.$variant->product_id.', \''.$escapedRam.'\', \''.$escapedStorage.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit Variant"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$variant->id.')" class="btn btn-danger" title="Delete Variant"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(ProductVariantRequest $request): JsonResponse
    {
        ProductVariant::create([
            'product_id' => $request->validated('product_id'),
            'ram' => $request->validated('ram'),
            'storage' => $request->validated('storage'),
            'status' => true,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Product variant added successfully.',
        ]);
    }

    public function update(ProductVariantRequest $request, int $id): JsonResponse
    {
        $variant = ProductVariant::findOrFail($id);
        $variant->update([
            'product_id' => $request->validated('product_id'),
            'ram' => $request->validated('ram'),
            'storage' => $request->validated('storage'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Product variant updated successfully.',
        ]);
    }

    public function delete(int $id): JsonResponse
    {
        $variant = ProductVariant::findOrFail($id);

        try {
            $variant->delete();
        } catch (QueryException) {
            return response()->json([
                'status' => 403,
                'msg' => 'Cannot delete this variant because colors are linked to it.',
            ], 403);
        }

        return response()->json([
            'status' => 200,
            'msg' => 'Product variant deleted successfully.',
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:product_variants,id'],
        ]);

        $variant = ProductVariant::findOrFail($validated['id']);
        $variant->update([
            'status' => ! $variant->status,
        ]);

        return response()->json([
            'status' => 200,
            'record_status' => $variant->status ? 1 : 0,
        ]);
    }
}
