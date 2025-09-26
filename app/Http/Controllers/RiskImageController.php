<?php

namespace App\Http\Controllers;

use App\Models\RiskImage;
use App\Http\Requests\StoreRiskImageRequest;
use App\Http\Requests\UpdateRiskImageRequest;

class RiskImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $images = RiskImage::where('risk_id' , $id)->get();
        return view('admin.risks.images' , compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRiskImageRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(RiskImage $riskImage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RiskImage $riskImage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRiskImageRequest $request, RiskImage $riskImage)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $riskImage = RiskImage::findOrFail($id);
        $riskImage->delete();
        // return 'ooook';
        return redirect()->route('admin.risk.images' , $riskImage->risk_id)->with('success' , 'Image deleted successfully');
    }
}
