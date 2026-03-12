<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LoanRequest;
use App\Models\Loan;

class LenderDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $lenderProfile = $user->lenderProfile;

        Log::info("This is the lender profile: " . $lenderProfile);

        if (!$lenderProfile) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Login to access your dashboard');
        }

        // Get active loan packages
        $activeLoanPackages = $lenderProfile->loanPackages()
            ->where(function ($query) {
                // Condition 1: Loan package status is available or requested
                $query->whereIn('status', ['available', 'requested'])
                    // Condition 2: OR has loans with status active or requested
                    ->orWhereHas('loans', function ($subQuery) {
                        $subQuery->whereIn('status', ['active']);
                    });
            })
            ->get();

        Log::info("This is active loan packages to show: " . json_encode($activeLoanPackages));

        // Get requested loan
        $requestedLoans = LoanRequest::where('status', 'pending')
            ->whereHas('loanPackage', function ($query) use ($lenderProfile) {
                $query->where('lender_id', $lenderProfile->id);
            })
            ->with('borrowerProfile')
            ->get();

        Log::info("This is requested loan: " . $requestedLoans);

        // Get completed loans
        $completedLoans = Loan::where('status', 'completed')
            ->with('borrowerProfile')
            ->get();

        Log::info("This is completed loans: " . $completedLoans);

        // Get latest borrower
        $latestBorrower = Loan::where('lender_profile_id', $lenderProfile->id)
            ->where('status', 'completed')
            ->with('borrowerProfile')
            ->latest()
            ->first();

        Log::info("This is latest borrower: " . $latestBorrower);

        $loans = Loan::where('lender_profile_id', $lenderProfile->id)
            ->where('status', 'active')
            ->get();


        return view('lender.dashboard', compact(
            'lenderProfile',
            'activeLoanPackages',
            'requestedLoans',
            'completedLoans',
            'latestBorrower',
            'loans'
        ));
    }
}
