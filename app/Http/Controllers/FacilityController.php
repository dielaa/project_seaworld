<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use App\Exports\FacilityExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class FacilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facilities = Facility::all();
        return view('facility.index', compact('facilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('facility.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'description' => 'required',
            'capacity' => 'required',
            'operational_hours' => 'required',
            'status' => 'required'
        ], [
            'name.required' => 'Name must be filled',
            'location.required' => 'Location must be filled',
            'description.required' => 'Description must be filled',
            'capacity.required' => 'Capacity must be filled',
            'operational_hours.required' => 'Operational must be filled',
            'status.required' => 'Status must be filled'
        ]);
        $createData = Facility::create([
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'operational_hours' => $request->operational_hours,
            'status'=> $request->status
        ]);
        if ($createData) {
            return redirect()->route('dashboard.facility.index')->with('success', 'Successfully add Facility!');
        } else {
            return redirect()->back()->with('error', 'Failed! Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Facility $facility)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $facilities = Facility::find($id);
        return view('facility.edit', compact('facilities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facility $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'description' => 'required',
            'capacity' => 'required',
            'operational_hours' => 'required',
            'status' => 'required'
        ], [
            'name.required' => 'Name must be filled',
            'location.required' => 'Location must be filled',
            'description.required' => 'Description must be filled',
            'capacity.required' => 'Capacity must be filled',
            'operational_hours.required' => 'Operational must be filled',
            'status.required' => 'Status must be filled'
        ]);
        $updateData = $id->update([
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'operational_hours' => $request->operational_hours,
            'status'=> $request->status
        ]);
        if ($updateData) {
            return redirect()->route('dashboard.facility.index')->with('success', 'Successfully edit Facility!');
        } else {
            return redirect()->back()->with('error', 'Failed! Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facility $id)
    {
        $deleteData = $id->delete();
        if($deleteData) {
            return redirect()->route('dashboard.facility.index')->with('success', 'Successfully delete facility!');
        } else {
            return redirect()->back()->with('failed', 'Failed! Please try again.');
        }
    }

    public function export()
    {
        $file_name = 'data-facility.xlsx';
        return Excel::download(new FacilityExport, $file_name);
    }

    public function trash()
    {
        $facilities = Facility::onlyTrashed()->get();
        return view('facility.trash', compact('facilities'));
    }

    public function restore($id)
    {
        $facilities = Facility::onlyTrashed()->find($id);
        $facilities->restore();

        return redirect()->route('dashboard.facility.index')->with('success', 'Successfully restore data!');
    }

    public function deletePermanent($id)
    {
        $facilities = Facility::onlyTrashed()->find($id);
        $facilities->forceDelete();

        return redirect()->route('dashboard.facility.index')->with('success', 'Successfully delete permanent data!');
    }

    // public function dataForDataTables()
    // {
    //     $facilities = Facility::query();
    //     return dataTables::of($facilities)
    //     ->addIndexColumn()
    //     ->addColumn('buttons', function($data){
    //         $btnEdit = '<a href="' . route('admin.facilities.edit', $data['id']) . '" class="btn btn-primary me-2">Edit</a>';
    //         $btnDelete = '<form class="me-2" action="' . route('admin.facilities.delete', $data['id']) . '"method="post">' . 
    //                         csrf_field() . 
    //                         method_field('DELETE') . 
    //                         '<button type="submit" class="btn btn-danger">Hapus</button>
    //                     </form>';
    //         return '<div class="d-flex justify-content-center">'  . $btnEdit . $btnDelete . '</div>' ;
    //     })
    //     ->rawColumns([ 'buttons'])
    //     ->make(true);
    // }
}
