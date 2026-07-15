

<?php




use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/add/{input1}/{input2}', function ($input1,$input2) {
    //return 'add'.$input1.$input2;


   
            //return $input1 + $input2; //add

            //using view

            $num3 = $input1 + $input2;
            //return view('calculator'); 

            return view('calculator', [
                     'input1' => $input1,
                     'input2' => $input2,
                    'num3' => $num3]);
               
                    
        
     
});

Route::get('/subtract/{input1}/{input2}', function ($input1,$input2) {
    //return 'subtract'.$input1.$input2;

    return $input1 - $input2; //subtract
});


Route::get('/multiply/{input1}/{input2}', function ($input1,$input2) {
    //return 'multiply'.$input1.$input2;

    return $input1 * $input2; //multiply
});


Route::get('/divide/{input1}/{input2}', function ($input1,$input2) {
    //return 'divide'.$input1.$input2;


    if (!is_numeric($input1) || !is_numeric($input2)) {
        return "Invalid input. Please enter numbers only.";
    }


    if ($input2==0) {
        return 'can not divide by 0';
;
    }

    else{
    return $input1 / $input2; //divide
    }
});

//using view to handle all add,subtract,multiply,divide in one page

Route::get('/add2/{input1}/{input2}', function ($input1,$input2) {
    if (!is_numeric($input1) || !is_numeric($input2)) {
        return "Invalid input. Please enter numbers only.";
    }

    
    return view("calcresult", [
        "operation" => "add",
        "input1" => $input1,
        "input2" => $input2,
        "result" => $result=$input1+$input2,
    ]);

});


Route::get('/subtract2/{input1}/{input2}', function ($input1,$input2) {
    if (!is_numeric($input1) || !is_numeric($input2)) {
        return "Invalid input. Please enter numbers only.";
    }
    return view("calcresult", [
        "operation" => "subtract",
        "input1" => $input1,
        "input2" => $input2,
        "result" =>  $result=$input1-$input2,
    ]);

});


Route::get('/multiply2/{input1}/{input2}', function ($input1,$input2) {
    if (!is_numeric($input1) || !is_numeric($input2)) {
        return "Invalid input. Please enter numbers only.";
    }
    return view("calcresult", [
        "operation" => "multiply",
        "input1" => $input1,
        "input2" => $input2,
        "result" => $result=$input1*$input2,
    ]);

});

Route::get('/divide2/{input1}/{input2}', function ($input1,$input2) {
    if (!is_numeric($input1) || !is_numeric($input2)) {
        return "Invalid input. Please enter numbers only.";
    }
    return view("calcresult", [
        "operation" => "divide",
        "input1" => $input1,
        "input2" => $input2,
        "result" => $result=$input1/$input2,
    ]);

});

//using controller to do operation
Route::get('/add/{input1}/{input2}', 'App\Http\Controllers\CalcController@index'); 
Route::get('/subtract/{input1}/{input2}', 'App\Http\Controllers\CalcController@index'); 
Route::get('/multiply/{input1}/{input2}', 'App\Http\Controllers\CalcController@index'); 
Route::get('/divide/{input1}/{input2}', 'App\Http\Controllers\CalcController@index'); 

use App\Http\Controllers\GuestbookController;

Route::get('/', function () {
    return redirect()->route('guestbook.index');
});

Route::resource('guestbook', GuestbookController::class)
    ->only(['index', 'create', 'store']);


use App\Http\Controllers\CustomerbookController;
Route::resource('customers', CustomerbookController::class);



use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get(
    '/categories/{category}/subcategories',
    [SubcategoryController::class, 'byCategory']
)->name('categories.subcategories');

Route::resource(
    'products',
    ProductController::class
);



// Route::get('/hello', function()
// {
//     return 'hello'; // only return value
// });


// // using view
// // Route::get('/hello_world', function()
// // {
// //     return view('hello_world'); 
// // });


// Route::get('/helloworld/{name}', 
// 'App\Http\Controllers\HelloWorldController@index')->name('hello_world');


// //route using variable
// // Route::get('/hi', function()
// // {
// //     $name="ali";
// //     return '<h1>hi,'.$name.'</h1>';
// // });


// // //sent input
// Route::get('/hi/{name}', function($name)
// {
//     return '<h1>hi,'.$name.'</h1>';
// });


// //Optional variable
// Route::get('/hey/{name?}', function($name=null)
// {
//     return '<h1>hey,'.$name.'</h1>';
// });


// //Variable with default value
// Route::get('/hola/{name?}', function($name="ali")
// {
//     return '<h1>hola,'.$name.'</h1>';
// });


// //Conditional processing for variable
// Route::get('/multiply/{num1}', function($num1)
// {
//     if (is_numeric($num1))
//    {
//        return "is numeric";
//    }else{
//        return "is not numeric";
// }

// });

// //Conditional processing for variable multiply
// Route::get('/multiply2/{num1}', function($num1)
// {
//      if (is_numeric($num1))
//    {
//        return $num1*100;
//    }else{
//        return "is not numeric";
// }

// });


// //Returning html string
// Route::get('/greet', function()
// {
// return 
// "<html>
// <head><title>Laravel</title>
// <style>
// html, body {
// height: 100%;
// }
// body {
// margin: 0;
// padding: 0;
// width: 100%;
// display: table;Chapter 4 ■ routing, a StatiC Method
// 23
// font-weight: 100;
// font-size: 20px;
// font-family: 'Lato';
// }
// .container {
// text-align: center;
// display: table-cell;
// vertical-align: middle;
// }
// .content {
// text-align: center;
// display: inline-block;
// }
// .title {
// font-size: 110px;
// }
// </style>
// </head>
// <body>
// <div class='container'>
// <div class='content'>
// <div class='title'>Hello, Dear Reader</div>
// <div class='container'>
// <div class='content'>How are you? I hope you would
// love this book!
// </div>
// </div>
// </div>
// </div>
// </body>
// </html>";
// });

// //any()
// Route::any('/divide/{num1}', function($num1)
// {
//      if (is_numeric($num1))
//    {
//        return $num1/100;
//    }else{
//        return "is not numeric";
// }
// });

// //using view
// Route::get('/add/{num1}/{num2}', function($num1,$num2)
// {

//     if ((is_numeric($num1)) && (is_numeric($num2) ))
//     {
//         $num3 = $num1+$num2;
//         return view('add', [
//     'num1' => $num1,
//     'num2' => $num2,
//     'num3' => $num3
//   ]);

//     }else{
//         return "is not numeric";
//     }

//});






















require __DIR__.'/auth.php';
