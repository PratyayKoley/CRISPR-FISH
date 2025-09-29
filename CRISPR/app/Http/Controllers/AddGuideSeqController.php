<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Http;

// class AddGuideSeqController extends Controller
// {
//     public function proxy(Request $request)
//     {
//         try {
//             $response = Http::post("http://localhost:8001/rust-endpoint", $request->all());

//             // Check if the Rust backend responded properly
//             if ($response->successful()) {
//                 return response()->json($response->json(), 200);
//             } else {
//                 return response()->json([
//                     'error' => 'Rust backend error',
//                     'details' => $response->body()
//                 ], $response->status());
//             }
//         } catch (\Exception $e) {
//             return response()->json([
//                 'error' => 'Unable to connect to Rust backend',
//                 'message' => $e->getMessage()
//             ], 500);
//         }
//     }
// }

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AddGuideSeqController extends Controller
{
    public function proxy(Request $request)
    {
        return response()->json([
            'status' => 'queued',
            'req_id' => Str::uuid()->toString()
        ], 200);
    }
}
