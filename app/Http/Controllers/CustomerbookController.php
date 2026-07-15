<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Gender;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerbookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
        {
            $customers = Customer::with('gender')
            ->latest()
            ->paginate(10);
    
        return view(
            'customerbook.index',
            compact('customers')
        );
    
        }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
        {
            $genders = Gender::orderBy('name')->get();

            return view(
                'customerbook.create',
                compact('genders')
            );
        
        }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:100',
                ],
                'gender_id' => [
                    'required',
                    'integer',
                    'exists:genders,id',
                ],        
                'email' => [
                    'required',
                    'email',
                    'max:150',
                    'unique:customers,email',
                ],
                'phone' => [
                    'required',
                    'string',
                    'max:30',
                ],
            ]);

            Customer::create($validated);

            return redirect()
                ->route('customers.index')
                ->with(
                    'success',
                    'Customer added successfully.'
                );
        }


    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load('gender');

        return view(
            'customerbook.show',
            compact('customer')
        );
    
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $genders = Gender::orderBy('name')->get();

        return view(
            'customerbook.edit',
            compact('customer', 'genders')
        );
    
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Customer $customer
    ) {
        $validated = $request->validate(
    [
        'name' => [
            'required',
            'string',
            'max:100',
        ],
        'gender_id' => [
            'required',
            'integer',
            'exists:genders,id',
        ],
        'email' => [
            'required',
            'email',
            'max:150',
            'unique:customers,email',
        ],
        'phone' => [
            'required',
            'string',
            'max:30',
        ],
    ],
    [
        'gender_id.required' => 'Please select a gender.',
        'gender_id.exists' => 'The selected gender is invalid.',
    ]
);

    
        $customer->update($validated);
    
        return redirect()
            ->route('customers.show', $customer)
            ->with(
                'success',
                'Customer updated successfully.'
            );
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with(
                'success',
                'Customer deleted successfully.'
            );
    }

}
