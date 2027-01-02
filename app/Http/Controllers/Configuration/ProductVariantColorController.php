<?php

namespace App\Http\Controllers\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\ProductVariantColorRequest;
use App\Models\Configuration\ProductVariant;
use App\Models\Configuration\ProductVariantColor;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ProductVariantColorController extends Controller
{
    public function index(): View
    {
        $variants = ProductVariant::query()
            ->with('product.company:id,company_name')
            ->where('status', true)
            ->orderBy('product_id')
            ->get(['id', 'product_id', 'ram', 'storage']);

        return view('admin.configuration.product_variant_color.index', compact('variants'));
    }

    public function get_data(): JsonResponse
    {
        $colors = ProductVariantColor::query()
            ->with('variant.product.company:id,company_name')
            ->select(['id', 'product_variant_id', 'color_name', 'status', 'created_at']);

        return DataTables::of($colors)
            ->addColumn('variant_label', function (ProductVariantColor $color): string {
                $variant = $color->variant;
                if (! $variant) {
                    return '-';
                }
                $company = $variant->product?->company?->company_name;
                $product = $variant->product?->product_name ?? '-';
                $prefix = $company ? "{$company} - {$product}" : $product;

                return "{$prefix} ({$variant->ram} / {$variant->storage})";
            })
            ->addColumn('action', function (ProductVariantColor $color): string {
                $escapedColor = e($color->color_name);

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$color->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$color->id.', '.$color->product_variant_id.', \''.$escapedColor.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit Color"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$color->id.')" class="btn btn-danger" title="Delete Color"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(ProductVariantColorRequest $request): JsonResponse
    {
        ProductVariantColor::create([
            'product_variant_id' => $request->validated('product_variant_id'),
            'color_name' => $request->validated('color_name'),
            'status' => true,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Variant color added successfully.',
        ]);
    }

    public function update(ProductVariantColorRequest $request, int $id): JsonResponse
    {
        $color = ProductVariantColor::findOrFail($id);
        $color->update([
            'product_variant_id' => $request->validated('product_variant_id'),
            'color_name' => $request->validated('color_name'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Variant color updated successfully.',
        ]);
    }

    public function delete(int $id): JsonResponse
    {
        $color = ProductVariantColor::findOrFail($id);

        try {
            $color->delete();
        } catch (QueryException) {
            return response()->json([
                'status' => 403,
                'msg' => 'Cannot delete this variant color because it is in use.',
            ], 403);
        }

        return response()->json([
            'status' => 200,
            'msg' => 'Variant color deleted successfully.',
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:product_variant_colors,id'],
        ]);

        $color = ProductVariantColor::findOrFail($validated['id']);
        $color->update([
            'status' => ! $color->status,
        ]);

        return response()->json([
            'status' => 200,
            'record_status' => $color->status ? 1 : 0,
        ]);
    }
}
