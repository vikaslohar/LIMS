<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\YearMaster;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class YearMasterController extends Controller
{
    public function index()
    {
        $years = YearMaster::orderByDesc('year')->get();
        return view('masters.years.index', compact('years'));
    }

    public function create()
    {
        $minYear = 2025;
        $active = YearMaster::where('status', 'Active')->first();
        $existingYears = YearMaster::pluck('year')->all();
        $nowYear = (int) date('Y');
        $maxCandidate = max($nowYear + 1, ($active ? $active->year + 1 : $nowYear + 1));
        $years = [];
        for ($y = $minYear; $y <= $maxCandidate; $y++) {
            $years[] = $y;
        }
        return view('masters.years.create', [
            'years' => $years,
            'active' => $active,
            'existingYears' => $existingYears,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => ['required','integer','min:2025', 'unique:seed_lims_year_masters,year'],
            'status' => ['required', Rule::in(['Active','Closed','Upcoming'])],
        ]);

        $year = (int)$request->input('year');
        $status = $request->input('status');
        $active = YearMaster::where('status','Active')->first();
        $today = Carbon::today();

        if ($status === 'Active') {
            if ($active) {
                return back()->withErrors(['status' => 'There is already an Active year ('.$active->year.'). Close it before activating a new year.'])->withInput();
            }
        }

        if ($status === 'Upcoming') {
            if (!$active) {
                return back()->withErrors(['status' => 'Set an Active year first before creating an Upcoming year.'])->withInput();
            }
            if ($year !== ($active->year + 1)) {
                return back()->withErrors(['year' => 'Upcoming year must be exactly '.($active->year + 1).'.'])->withInput();
            }
        }

        if ($status === 'Closed') {
            if ($active && $year === (int)$active->year) {
                $mustBe = Carbon::create($active->year, 12, 31);
                if (!$today->equalTo($mustBe)) {
                    return back()->withErrors(['status' => 'Active year can be closed only on 31-Dec-'.$active->year.'.'])->withInput();
                }
                $active->update(['status' => 'Closed']);
                return redirect()->route('year-masters.index')->with('success','Year '.$active->year.' closed successfully.');
            }
            if ($active && $year >= $active->year) {
                return back()->withErrors(['year' => 'Closed entries must be for past years only.'])->withInput();
            }
        }

        YearMaster::create([
            'year' => $year,
            'status' => $status,
        ]);

        return redirect()->route('year-masters.index')->with('success', 'Year saved successfully.');
    }
}
