<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Promo;
use App\Exports\TicketExport;
use Maatwebsite\Excel\Facades\Excel;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticket = Ticket::all();

        return view('ticket.index', compact('ticket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $promos = Promo::all();
        return view('ticket.create', compact('promos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'description' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ], [
            'name.required' => 'Name must be filled',
            'description' => 'Description must be filled',
            'start_date.required' => 'Start date must be filled in',
            'start_date.date' => 'Start date must be filled with date',
            'end_date.required' => 'End date must be filled in',
            'end_date.date' => 'End date must be filled with date',
        ]);
        $createData = Ticket::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'promo_id' => $request->promo_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);
        if ($createData) {
            return redirect()->route('dashboard.ticket.index')->with('success', 'Successfully add ticket!');
        } else {
            return redirect()->back()->with('error', 'Failed! Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $id)
    {
        $promos = Promo::all();
        $data = $id;
        return view('ticket.edit', compact('data', 'promos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ], [
            'name.required' => 'Name must be filled',
            'description' => 'Description must be filled',
            'start_date.required' => 'Start date must be filled in',
            'start_date.date' => 'Start date must be filled with date',
            'end_date.required' => 'End date must be filled in',
            'end_date.date' => 'End date must be filled with date',
        ]);
        $updateData = $id->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'promo_id' => $request->promo_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);
        if ($updateData) {
            return redirect()->route('dashboard.ticket.index')->with('success', 'Successfully update ticket!');
        } else {
            return redirect()->back()->with('error', 'Failed! Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $id)
    {
        $deleteData = $id->delete();
        if ($deleteData) {
            return redirect()->route('dashboard.ticket.index')->with('success', 'Successfully delete ticket!');
        } else {
            return redirect()->back()->with('failed', 'Failed! Please try again.');
        }
    }

    public function export()
    {
        return Excel::download(new TicketExport, 'tickets.xlsx');
    }

    public function listTicket(Request $request)
    {
        $date = $request->input('date');
        if ($date) {
            $ticket = Ticket::query()->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)->get();
        } else {
            $ticket = [];
        }
        return view('listTicket', compact('ticket'));
    }

    public function trash()
    {
        $tickets = Ticket::onlyTrashed()->get();
        return view('ticket.trash', compact('tickets'));
    }

    public function restore($id)
    {
        $tickets = Ticket::onlyTrashed()->find($id);
        $tickets->restore();

        return redirect()->route('dashboard.ticket.index')->with('success', 'Successfully restore data!');
    }

    public function deletePermanent($id)
    {
        $tickets = Ticket::onlyTrashed()->find($id);
        $tickets->forceDelete();

        return redirect()->route('dashboard.ticket.index')->with('success', 'Successfully delete permanent data!');
    }
}
