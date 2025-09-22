<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::orderBy('id', 'desc')->get();
        return response()->json(['success' => true, 'data' => $products]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric|min:0.01|regex:/^\d+(\.\d{1,2})?$/',
        ], [
            'name.required' => 'Product name is required and cannot be empty.',
            'name.unique' => 'A product with this name already exists. Please choose a unique name.',
            'price.required' => 'Price is required.',
            'price.min' => 'Price must be a positive number greater than zero.',
            'price.regex' => 'Price must be a valid number with up to two decimal places.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'error' => $validator->errors()->first()], 422);
        }

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        return response()->json(['success' => true, 'message' => 'Product added successfully!']);
    }
}
