<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanySetting;
use App\Models\CompanyLocation;
use Illuminate\Support\Facades\Storage;

class CompanySettingsController extends Controller
{
    public function saveCompanySettings(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'upfront_commission'  => 'required',
            'default_margin'      => 'required',
        ]);
        
        CompanySetting::updateOrCreate(
                [],
                $validated
            );
            
        return redirect()->back()->with('success', 'Company Settings saved successfully!');
    }
    
    
    // public function uploadLogo(Request $request)
    // {
    //     $request->validate([
    //         'logo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    //     ]);
    
    //     $company = auth()->user()->company; // adjust as needed
    
    //     if ($company->logo && Storage::exists('public/' . $company->logo)) {
    //         Storage::delete('public/' . $company->logo);
    //     }
    
    //     $path = $request->file('logo')->store('company-logos', 'public');
    //     $company->update(['logo' => $path]);
    
    //     return response()->json(['success' => true, 'path' => asset('storage/'.$path)]);
    // }
    
    
    public function saveCompanyLocations(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'email'   => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'country' => 'required|string',
            'state'   => 'required|string',
            'city'    => 'required|string',
        ]);
    
        CompanyLocation::create($validated);
    
        return redirect()->back()->with('success', 'Company location saved successfully!');
    }
    
    public function deleteCompanyLocation($id)
    {
        $deleteCustomerStatus = CompanyLocation::findOrFail($id);
    
        $deleteCustomerStatus->delete();
    
        return redirect()->back()->with( 'success', 'Company location deleted successfully.' );
    }

    
}
