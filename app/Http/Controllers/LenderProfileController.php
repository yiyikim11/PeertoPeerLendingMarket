<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LenderProfile;
use Illuminate\Validation\Rule;
use App\Models\Loan;

class LenderProfileController extends Controller
{


    /**
     * Display the lender information form.
     */
    public function create()
    {
        return view('pages.lender-info-form'); // This view should contain the form for lender profile creation
    }

    public function show()
    {
        $lenderProfile = auth()->user()->lenderProfile;

        $loan_packages = Loan::where('lender_profile_id', $lenderProfile->id)->get();

        return view('lender.profile', compact('lenderProfile', 'loan_packages'));
    }

    /**
     * Store a newly created lender profile.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'occupation' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phonenb' => 'required|string|max:20',
            'id_document' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        try {
            // Get the authenticated user
            $user = request()->user();

            if (!$user) {
                return redirect()->back()->with('error', 'You must be logged in to complete this action.');
            }

            // Handle the file upload
            $idPath = null;
            if ($request->hasFile('id_document')) {
                $idPath = $request->file('id_document')->store('id-documents', 'public');
            }

            // Create the lender profile
            $lenderProfile = new LenderProfile([
                'occupation' => $validated['occupation'],
                'salary_range' => $validated['salary'],
                'address' => $validated['address'],
                'phone_number' => $validated['phonenb'],
                'id_card' => $idPath,
            ]);

            // Associate with the registered user
            $user->lenderProfile()->save($lenderProfile);

            return redirect()->route('lender.dashboard')->with('success', 'Lender profile created successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating lender profile: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
