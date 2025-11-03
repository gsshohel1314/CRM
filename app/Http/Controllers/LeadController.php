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
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LeadController extends Controller
{
    use AuthorizesRequests;
    
    public function index()
    {
        $this->authorize('viewAny', Lead::class);

        $leads = Lead::with('user', 'leadHistories')
            ->where('user_id', Auth::id()) // only show leads of the authenticated user
            ->when(request('search'), function ($q) {
                $search = request('search');
                $q->where(function ($qq) use ($search) {
                    $qq->where('customer_name', 'like', "%{$search}%")
                       ->orWhere('company_name', 'like', "%{$search}%")
                       ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(request('status'), function($q) {
                $q->where('status', request('status'));
            })
            ->when(request('followup_date'), function($q) {
                $q->whereDate('followup_date', request('followup_date'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('leads/Index', [
            'leads' => $leads,
            'filters' => request()->all(['search', 'status', 'followup_date'])
        ]);
    }

    public function store(StoreLeadRequest $request)
    {
        $this->authorize('create', Lead::class);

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
        $this->authorize('update', $lead);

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
        $this->authorize('delete', $lead);

        $lead->delete();

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead deleted successfully!');
    }
}
