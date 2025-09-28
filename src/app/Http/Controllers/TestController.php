<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;

class TestController extends Controller
{
    public function index(){
    $histories = History::orderBy('created_at', 'desc')->paginate(10);
    return view('form', compact('histories'));
}

    }

    public function calculate(Request $request) {
        $num1 = $request->input('num1');
        $num2 = $request->input('num2');
        $result = $num1 * $num2;

        History::create([
            'num1' => $num1,
            'num2' => $num2,
            'result' => $result,
        ]);

        return view('result', ['result' => $result]);
    }
}
