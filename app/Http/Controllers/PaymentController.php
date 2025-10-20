<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Exports\PaymentExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::all();
        return view('payment.index', compact('payments'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('payment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type_payment' => 'required'
        ], [
            'type_payment.required' => 'Type must be filled'
        ]);

        $createData = Payment::create([
            'type_payment' => $request->type_payment,
        ]);
        if ($createData) {
            return redirect()->route('dashboard.payment.index')->with('success', 'Successfully add type payment!');
        } else {
            return redirect()->back()->with('error', 'Failed! Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $payments = Payment::find($id);
        return view('payment.edit', compact('payments'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $id)
    {
         $request->validate([
            'type_payment' => 'required'
        ], [
            'type_payment.required' => 'Type must be filled'
        ]);

        $updateData = $id->update([
            'type_payment' => $request->type_payment,
        ]);
        if ($updateData) {
            return redirect()->route('dashboard.payment.index')->with('success', 'Successfully add type payment!');
        } else {
            return redirect()->back()->with('error', 'Failed! Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $id)
    {
        $deleteData = $id->delete();
        if($deleteData) {
            return redirect()->route('dashboard.payment.index')->with('success', 'Successfully delete payment!');
        } else {
            return redirect()->back()->with('failed', 'Failed! Please try again.');
        }
    }

    public function export()
    {
        $file_name = 'data-payment.xlsx';
        return Excel::download(new PaymentExport(), $file_name);
    }

    public function trash()
    {
        $payments = Payment::onlyTrashed()->get();
        return view('payment.trash', compact('payments'));
    }

    public function restore($id)
    {
        $payments = Payment::onlyTrashed()->find($id);
        $payments->restore();

        return redirect()->route('dashboard.payment.index')->with('success', 'Successfully restore data!');
    }

    public function deletePermanent($id)
    {
        $payments = Payment::onlyTrashed()->find($id);
        $payments->forceDelete();

        return redirect()->route('dashboard.payment.index')->with('success', 'Successfully delete permanent data!');
    }

}
