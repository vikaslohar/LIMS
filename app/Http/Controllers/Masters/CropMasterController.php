<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\CropMaster;
use Illuminate\Http\Request;

class CropMasterController extends Controller
{
    public function index()
    {
        $crops = CropMaster::orderBy('crop_common_name')->get();
        return view('masters.crops.index', compact('crops'));
    }

    public function create()
    {
        return view('masters.crops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'crop_common_name' => [
                'required',
                'unique:seed_lims_crop_masters,crop_common_name',
                'max:100',
                'regex:/^[A-Za-z0-9 ]{1,}[A-Za-z0-9)(, ]*$/',
                function ($attribute, $value, $fail) {
                    if (preg_match('/(.)\1{3,}/', $value)) {
                        $fail('Too many repeating characters in ' . $attribute . '.');
                    }
                }
            ],
            'crop_botanical_name' => [
                'required',
                'max:150',
                'regex:/^[A-Za-z ,()]+$/',
                function ($attribute, $value, $fail) {
                    if (preg_match('/(.)\1{3,}/', $value)) {
                        $fail('Too many repeating characters in ' . $attribute . '.');
                    }
                }
            ],
            'crop_family' => [
                'required',
                'max:100',
                'regex:/^[A-Za-z ]+$/',
                function ($attribute, $value, $fail) {
                    if (preg_match('/(.)\1{3,}/', $value)) {
                        $fail('Too many repeating characters in ' . $attribute . '.');
                    }
                }
            ],
            'crop_group' => [
                'required',
                'max:150',
                'regex:/^[A-Za-z ,()]+$/',
                function ($attribute, $value, $fail) {
                    if (preg_match('/(.)\1{3,}/', $value)) {
                        $fail('Too many repeating characters in ' . $attribute . '.');
                    }
                }
            ],
            'crop_type' => ['required', 'in:Vegetable,Field'],
            'nabl_scope' => ['required', 'in:Yes,No'],
            'status' => ['required', 'in:Active,Inactive']
        ]);

        CropMaster::create($request->all());
        return redirect()->route('crop-masters.index')->with('success', 'Crop Master added successfully!');
    }
}
