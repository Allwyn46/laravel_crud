<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function create(Request $request){
        try {
            $categoryname = $request->categoryname;

            Category::create([
                'categoryname' => $categoryname,
            ]);

            return response()->json( [
                'status'=>'200',
                'message'=>'Category Added Successfully'
            ] );

        } catch (\Throwable $th) {
            Log::error( $th );
            return response()->json( [
                'status'=>'500',
                'message'=>'Unable add category'
            ] );
        }
    }
}
