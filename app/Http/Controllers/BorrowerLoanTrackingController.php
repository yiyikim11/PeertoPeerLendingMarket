<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanPackage;


class BorrowerLoanTrackingController extends Controller
{
    public function index()
    {
        Log::info("Trying my best here");

        $borrowerProfile = auth()->user()->borrowerProfile;

        if (!$borrowerProfile) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $loan = Loan::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'active')
            ->with(['payments' => function ($query) {
                $query->orderBy('due_date', 'asc');
            }, 'lenderProfile.user'])
            ->latest()
            ->first();

        Log::info("Loan: " . $loan);

        Log::info("Borrower profile: " . $borrowerProfile);

        return view('borrower.tracking', compact('borrowerProfile', 'loan'));
    }

    public function show($id)
    {
        $borrowerProfile = auth()->user()->borrowerProfile;
        $loanPackage = LoanPackage::find($id);

        return view('borrower.loan-detail', compact('borrowerProfile', 'loan'));
    }
}
