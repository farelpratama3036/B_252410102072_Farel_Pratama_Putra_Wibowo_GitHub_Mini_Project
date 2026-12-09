<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless($request->user()->role === 'developer', 403);

        if ($project->status !== 'open' || $project->deadline->isPast()) {
            return back()->withErrors(['price' => 'Lelang proyek ini sudah ditutup.']);
        }

        if ($project->bids()->where('developer_id', $request->user()->id)->exists()) {
            return back()->withErrors(['price' => 'Anda sudah mengajukan penawaran untuk proyek ini.']);
        }

        $data = $request->validate([
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ]);

        $project->bids()->create($data + ['developer_id' => $request->user()->id]);

        return back()->with('success', 'Penawaran berhasil dikirim.');
    }

    public function accept(Bid $bid)
    {
        $project = $bid->project;

        abort_unless(auth()->id() === $project->client_id, 403);

        if ($project->status !== 'open') {
            return back()->withErrors(['price' => 'Pemenang sudah dipilih untuk proyek ini.']);
        }

        DB::transaction(function () use ($bid, $project) {
            $project->bids()->where('id', '!=', $bid->id)->update(['status' => 'rejected']);
            $bid->update(['status' => 'accepted']);
            $project->update(['status' => 'awarded']);
        });

        return back()->with('success', 'Pemenang berhasil dipilih.');
    }

    public function destroy(Bid $bid)
    {
        abort_unless(auth()->id() === $bid->developer_id, 403);

        if ($bid->project->status !== 'open') {
            return back()->withErrors(['price' => 'Penawaran tidak bisa ditarik setelah pemenang dipilih.']);
        }

        $bid->delete();

        return back()->with('success', 'Penawaran ditarik.');
    }
}