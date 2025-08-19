<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\CustomerMaster;
use Illuminate\Http\Request;

class CustomerMasterController extends Controller
{
    public function index()
    {
        $customers = CustomerMaster::orderBy('customer_name')->get();
        return view('masters.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('masters.customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => [
                'required', 'max:100', 'unique:seed_lims_customer_masters,customer_name',
                'regex:/^[A-Za-z ]+$/',
                function ($attribute, $value, $fail) {
                    if (preg_match('/(.)\1{2,}/', $value)) {
                        $fail("Too many repeating characters.");
                    }
                }
            ],
            'customer_short_name' => [
                'required', 'max:50', 'unique:seed_lims_customer_masters,customer_short_name',
                'regex:/^[A-Za-z ]+$/',
            ],
            'customer_classification' => 'required|in:Company (Business Commercial),NGO,Government,Private,Individual,Educational Institute',
            'state' => 'required|max:100',
            'district' => 'required|max:100',
            'tehsil' => 'required|max:100',
            'city_town_village' => [
                'required','max:50','regex:/^[A-Za-z ]+$/'
            ],
            'address' => 'required|max:300',
            'pin_code' => [
                'required','digits:6','not_in:000000,111111,222222,333333,444444,555555,666666,777777,888888,999999'
            ],
            'gst_number' => [
                'nullable','size:15','regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'
            ],
            'pan' => [
                'nullable','size:10','regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'
            ],
            'email_id' => [
                'nullable','max:100','email'
            ],
            'landline' => [
                'nullable','regex:/^[0-9-]{6,15}$/'
            ],
            'authorized_person' => [
                'nullable','max:100','regex:/^[A-Za-z ]+$/'
            ],
            'mobile_number' => [
                'nullable','digits:10','regex:/^[6-9][0-9]{9}$/'
            ],
            'transaction_type' => 'required|in:Billable,Non-Billable',
            'status' => 'required|in:Active,Inactive'
        ]);

        CustomerMaster::create($request->all());
        return redirect()->route('customer-masters.index')->with('success', 'Customer added successfully!');
    }
}
