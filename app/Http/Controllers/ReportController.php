<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Traits\GeneralTrait;
use App\Http\Resources\ReportResource;

class ReportController extends Controller
{
    use GeneralTrait;

    /**
     * Display a listing of the resource.
     */
  public function Reports()
    {
        $reports = Report::with('user')->latest()->get();

        return $this->apiResponse(
            ReportResource::collection($reports),true,null,200);
    }

   
    public function storeReport(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:250',
        ]);

        $report = Report::create([
            'uuid'    => Str::uuid(),
            'text'    => $request->text,
            'user_id' => auth()->id(),
        ]);

        return $this->apiResponse(
            new ReportResource($report),
            true,
            'Report created successfully',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        //
    }
}
