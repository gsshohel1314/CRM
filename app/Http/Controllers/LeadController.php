<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Inertia\Inertia;
use App\Models\LeadHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::with('user', 'leadHistories')->latest('id')->paginate(5);

        return Inertia::render('leads/Index', [
            'leads' => $leads
        ]);
    }

    public function store(StoreLeadRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $lead = Auth::user()->leads()->create($data);

            LeadHistory::create([
                'lead_id' => $lead->id,
                'followup_date' => $data['followup_date'],
                'note' => $request->note,
                'user_id' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('leads.index')
                ->with('success', 'Lead created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create lead. Please try again.');
        }
    }
  
    public function update(UpdateLeadRequest $request, Lead $lead)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $lead->update($data);

            LeadHistory::create([
                'lead_id' => $lead->id,
                'followup_date' => $data['followup_date'],
                'note' => $data['note'],
                'user_id' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('leads.index')
                ->with('success', 'Lead updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update lead. Please try again.');
        }
    }

    public function destroy(Lead $lead)
    {
        if ($lead->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to delete this lead.');
        }

        $lead->delete();

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead deleted successfully!');
    }
}
