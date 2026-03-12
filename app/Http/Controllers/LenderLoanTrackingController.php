<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\BorrowerProfile;
use Illuminate\Support\Facades\Log;

class LenderLoanTrackingController extends Controller
{
    public function index()
    {
        $loan = Loan::where('lender_profile_id', auth()->user()->lenderProfile->id)
            ->where('status', 'active')
            ->latest()
            ->first();

        $borrowerProfile = BorrowerProfile::where('id', $loan->borrower_profile_id)->first();

        Log::info("This is the borrower profile: " . $borrowerProfile);

        Log::info("This is the loan: " . $loan);


        return view('lender.payment-tracking', compact(['loan', 'borrowerProfile']));
    }

    public function makePayment($loanId, $paymentId)
    {
        Log::info("Making payment for loan: " . $loanId . " and payment: " . $paymentId);

        $lenderProfile = auth()->user()->lenderProfile;

        Log::info("Lender profile: " . $lenderProfile);

        $loan = Loan::where('id', $loanId)
            ->where('lender_profile_id', $lenderProfile->id)
            ->firstOrFail();

        $payment = $loan->payments()->where('id', $paymentId)->firstOrFail();

        // Update payment status
        $payment->status = 'paid';
        $payment->payment_date = now();
        $payment->save();

        // Check if all payments are completed
        $pendingPayments = $loan->payments()->where('status', 'pending')->count();

        if ($pendingPayments === 0) {
            $loan->status = 'completed';
            $loan->save();
        }

        Log::info("Payment marked as complete!");

        return redirect()->back()->with('success', 'Payment marked as complete!');
    }
}
