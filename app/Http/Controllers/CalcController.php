<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class CalcController extends Controller
{
    public function index(Request $request)
    {
        $operation = $request->segment(1);

$input1=$request->input1;
$input2=$request->input2;

    if (!is_numeric($input1) || !is_numeric($input2)) {
        return "Invalid input. Please enter numbers only.";
    }


$result=0; 

switch ($operation) {
  case "add":
    $result=$input1+$input2;
    break;
  case "subtract":
    $result=$input1-$input2;
    break;
  case "multiply":
    $result=$input1*$input2;
    break;
  case "divide":
    $result=$input1/$input2;
    break;


}

    return view("calcresult", [
        "operation" => $operation,
        "input1" => $request->input1,
        "input2" => $request->input2,
        "result" => $result,
    ]);
   }
}

