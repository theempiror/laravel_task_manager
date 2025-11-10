<?php

namespace App\Http\Controllers;

use App\Models\TestPostgres;
use Illuminate\Http\Request;
use PHPUnit\Event\Code\Test;

class TestPostgresController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'PostgreSQL is working!']);
    }

    public function store( Request $request )
    {
        $testPostgres = TestPostgres::create([
            'data' => $request->input('data'),
        ]);

        return response()->json($testPostgres, 201);
    }

    public function get( TestPostgres $testPostgres )
    {
        return response()->json($testPostgres->data->name);
    }
}
