<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Masters\LabMaster; // Import the model

class LabMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all lab masters from the database
        $labs = LabMaster::latest()->paginate(10); // Paginate for better performance
      
        // Return the view and pass the data to it
        return view('masters.labs.index', compact('labs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Simply return the view for the "add new" form
        return view('masters.labs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming request data
        $validatedData = $request->validate([
            'lab_name' => 'required|string|max:100',
            'lab_id' => 'required|string|max:10|unique:seed_lims_lab_masters',
            'lab_short_name' => 'required|string|max:30|unique:seed_lims_lab_masters',
            'state' => 'required|string',
            'district' => 'required|string',
            'tehsil' => 'required|string',
            'address' => 'required|string',
            'city_town_village' => 'required|string|max:30',
            'pin_code' => 'required|digits:6',
            'gst_number' => 'required|string|size:15',
            'pan_number' => 'required|string|size:10',
            'lab_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
            'nabl_certificate_number' => 'nullable|string',
            'nabl_issue_date' => 'nullable|date',
            'nabl_valid_upto' => 'nullable|date|after_or_equal:nabl_issue_date',
            'nabl_certificate' => 'nullable|file|mimes:pdf|max:2048', // 2MB Max
            'status' => 'required|boolean',
        ]);

        // 2. Handle file uploads
        if ($request->hasFile('lab_logo')) {
            $validatedData['lab_logo_path'] = $request->file('lab_logo')->store('lab_logos', 'public');
        }
        if ($request->hasFile('nabl_certificate')) {
            $validatedData['nabl_certificate_path'] = $request->file('nabl_certificate')->store('nabl_certificates', 'public');
        }

        // 3. Create the new LabMaster record
        LabMaster::create($validatedData);

        // 4. Redirect back to the list with a success message
        return redirect()->route('lab-masters.index')
                         ->with('success', 'Lab Master created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(LabMaster $labMaster)
    {
        // Show a single lab's details
        return view('masters.labs.show', compact('labMaster'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LabMaster $labMaster)
    {
        // Show the edit form with the lab's data
        return view('masters.labs.edit', compact('labMaster'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LabMaster $labMaster)
    {
        // (Implementation for updating will be similar to store)
        // Remember to handle unique constraints properly on update
        // e.g., 'lab_id' => 'required|unique:lab_masters,lab_id,' . $labMaster->id
        
        $labMaster->update($request->all());

        return redirect()->route('lab-masters.index')
                         ->with('success', 'Lab Master updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LabMaster $labMaster)
    {
        $labMaster->delete();

        return redirect()->route('lab-masters.index')
                         ->with('success', 'Lab Master deleted successfully.');
    }
}
