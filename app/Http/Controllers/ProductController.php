<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Unit;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService 
    ) {}

    /**
     * Display a listing of products.
     */
    public function index(Request ): View
    {
         = ->query('search');
         = ->productService->getAllProducts(15, );

        return view('products.index', compact('products', 'search'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
         = ->productService->getFormData();

        return view('products.create', );
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(StoreProductRequest ): RedirectResponse
    {
        try {
             = ->validated();
             = ->file('product_image');
             = ->input('action', 'save');

             = ->productService->createProduct(, , );

            if ( === 'save_and_add_another') {
                return redirect()
                    ->route('products.create')
                    ->with('success', "Product '{->product_name}' was saved successfully! You can now add another.");
            }

            if ( === 'save_and_opening_stock') {
                 = ->manage_stock
                    ? "Product '{->product_name}' and initial opening stock were recorded successfully."
                    : "Product '{->product_name}' saved (Manage stock was disabled, so no opening stock was recorded).";

                return redirect()
                    ->route('products.index')
                    ->with('success', );
            }

            return redirect()
                ->route('products.index')
                ->with('success', "Product '{->product_name}' created successfully.");
        } catch (Throwable ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error creating product: ' . ->getMessage());
        }
    }

    /**
     * Quick AJAX creation of a Unit.
     */
    public function storeUnit(Request ): JsonResponse
    {
         = ->validate([
            'name' => 'required|string|max:100|unique:units,name',
            'short_name' => 'nullable|string|max:20',
        ]);

         = Unit::create();

        return response()->json([
            'success' => true,
            'unit' => ,
            'message' => 'Unit added successfully',
        ]);
    }

    /**
     * Quick AJAX creation of a Category.
     */
    public function storeCategory(Request ): JsonResponse
    {
         = ->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'parent_id' => 'nullable|integer|exists:categories,id',
        ]);

         = Category::create();

        return response()->json([
            'success' => true,
            'category' => ,
            'message' => 'Category added successfully',
        ]);
    }

    /**
     * Restaurant Modifiers page.
     */
    public function modifiers(): View
    {
        return view('products.modifiers');
    }
}
