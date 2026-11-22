<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// The page asks this every few seconds. Passing the StudentAccess middleware is the whole answer;
// a session that was replaced gets a 401 from the middleware instead.
class PingController extends Controller
{
    public function __invoke(Request $request)
    {
        return response()->json(['ok' => true]);
    }
}