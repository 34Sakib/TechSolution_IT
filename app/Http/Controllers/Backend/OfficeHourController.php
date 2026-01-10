<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\OfficeHour;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OfficeHourController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = OfficeHour::orderBy('order')->get();

            return DataTables::of($data)
                ->addColumn('formatted_hours', function ($row) {
                    if ($row->is_closed) {
                        return 'Closed';
                    }
                    return ($row->opening_time ?? '--') . ' - ' . ($row->closing_time ?? '--');
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="d-flex gap-1">
                            <button class="btn btn-info btn-sm viewBtn" data-id="' . $row->id . '">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-warning btn-sm editBtn" data-id="' . $row->id . '">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="' . $row->id . '">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.office-hours.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'day' => 'required|string',
            'time_zone' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $data = $request->only([
            'day', 'opening_time', 'closing_time', 'time_zone'
        ]);

        // Handle order field with default value
        $data['order'] = $request->order ?? 0;

        $data['is_active'] = $request->is_active ? 1 : 0;
        $data['is_closed'] = $request->is_closed ? 1 : 0;

        $office = OfficeHour::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Office hour created successfully',
            'officeHour' => $office
        ]);
    }

    public function show(OfficeHour $officeHour)
    {
        return response()->json([
            'officeHour' => $officeHour,
            'formatted_hours' => $officeHour->is_closed 
                ? 'Closed' 
                : ($officeHour->opening_time . ' - ' . $officeHour->closing_time),
        ]);
    }

    public function edit(OfficeHour $officeHour)
    {
        return response()->json([
            'officeHour' => $officeHour
        ]);
    }

    public function update(Request $request, OfficeHour $officeHour)
    {
        $request->validate([
            'day' => 'required|string',
            'time_zone' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $data = $request->only([
            'day', 'opening_time', 'closing_time', 'time_zone'
        ]);

        // Handle order field with default value
        $data['order'] = $request->order ?? $officeHour->order ?? 0;

        $data['is_active'] = $request->is_active ? 1 : 0;
        $data['is_closed'] = $request->is_closed ? 1 : 0;

        $officeHour->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Office hour updated successfully'
        ]);
    }

    public function destroy(OfficeHour $officeHour)
    {
        $officeHour->delete();

        return response()->json([
            'success' => true,
            'message' => 'Office hour deleted successfully'
        ]);
    }
}
