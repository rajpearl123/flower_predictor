<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IrisController extends Controller
{
    public function index()
    {
        return view('iris');
    }

    public function predict(Request $request)
    {
        // 1️⃣ Collect and cast inputs
        $input = [
            (float) $request->sepal_length,
            (float) $request->sepal_width,
            (float) $request->petal_length,
            (float) $request->petal_width
        ];

        $inputString = implode(' ', array_map(fn($v) => escapeshellarg($v), $input));

        $scriptPath = base_path('predict.py');

        $output = trim(shell_exec("C:/Python313/python.exe " . escapeshellarg($scriptPath) . " $inputString 2>&1"));

        return back()->with('species', $output);
    }
}
