<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Validator;

class ProductController extends Controller
{
  
    public function index()
    {
        $product=Product::all();
        if($product){
            return response()->json([
                'status'=>true,
                'message'=>'data shown ',
                'data'=> $product,
            ],200);
        }else{
            return response()->json([
                'status'=>false,
                'message'=>'you dont have any data',
               'data' => [],

            ],404);
        }
    }

    
  
 public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:10',
            'description' => 'required|string',
            'price' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product Created Successfully',
            'data' => $product,
        ], 201);
    }

   
    public function show(string $id)
    {
       $products=Product::find($id);
       if(!$products){
        return response()->json([
            'status'=>false,
            'message'=>'no data',
            
        ],404);
       }
       return response()->json([
        'status'=>true,
        'message'=>'data is fetch successfully',
        'data'=> $products,
       ],200);
    }

    
    public function update(Request $request, string $id)
    {
        $products=Product::find($id);
         if(!$products){
            return response()->json([
                'status'=>false,
                'message'=>'No data',
            ]);
         }

          $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:10',
            'description' => 'required|string',
            'price' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $products->update($request->only(['name','description','price']));
        return response()->json([
            'status'=>true,
            'message'=>'data updated successfully',
            'data'=>$products,

        ],200);

    }

    
    public function destroy(string $id)
    {
         $products=Product::find($id);
         if(!$products){
            return response()->json([
                'status'=>false,
                'message'=>'No data',
            ]);
         }
         $products->delete();
         return response()->json([
            'status'=>true,
            'message'=>'data deleted successfully',

         ],200);
    }
}
