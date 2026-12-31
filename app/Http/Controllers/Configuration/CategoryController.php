<?php

namespace App\Http\Controllers\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\CategoryRequest;
use App\Models\Configuration\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class CategoryController extends Controller
{
    /**
     * Display the category listing page.
     */
    public function index(): View
    {
        return view('admin.configuration.category.index');
    }

    /**
     * Return category records for DataTables.
     */
    public function get_data(): JsonResponse
    {
        $categories = Category::query()->select(['id', 'category_name', 'category_status', 'created_at']);

        return DataTables::of($categories)
            ->addColumn('action', function (Category $category): string {
                $escapedName = e($category->category_name);

                return '<div class="btn-group btn-group-xs">'
                    .'<a onclick="Status('.$category->id.')" class="btn btn-warning" title="Toggle Status"><i class="fa fa-ban"></i></a>'
                    .'<a onclick="ModelShow('.$category->id.', \''.$escapedName.'\')" data-toggle="modal" data-target="#ModelShow" class="btn btn-success" title="Edit Category"><i class="fa fa-edit"></i></a>'
                    .'<a onclick="Delete('.$category->id.')" class="btn btn-danger" title="Delete Category"><i class="fa fa-trash"></i></a>'
                    .'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Store a newly created category.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        Category::create([
            'category_name' => $request->validated('category_name'),
            'category_status' => 1,
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Category added successfully.',
        ]);
    }

    /**
     * Update the specified category.
     */
    public function update(CategoryRequest $request, int $id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $category->update([
            'category_name' => $request->validated('category_name'),
        ]);

        return response()->json([
            'status' => 200,
            'msg' => 'Category updated successfully.',
        ]);
    }

    /**
     * Delete the specified category.
     */
    public function delete(int $id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'status' => 200,
            'msg' => 'Category deleted successfully.',
        ]);
    }

    /**
     * Toggle the active status of a category.
     */
    public function status(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $category = Category::findOrFail($validated['id']);
        $category->update([
            'category_status' => $category->category_status === 1 ? 0 : 1,
        ]);

        return response()->json([
            'status' => 200,
            'category_status' => $category->category_status,
        ]);
    }
}
