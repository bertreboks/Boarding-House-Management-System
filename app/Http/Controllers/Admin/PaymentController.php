<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with(['bill.room', 'tenant'])
            ->when($request->filled('tenant_id'), fn ($query) => $query->where('tenant_id', $request->tenant_id))
            ->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $selectedBill = request('bill_id') ? Bill::with(['tenant', 'room', 'payments'])->find(request('bill_id')) : null;

        return view('admin.payments.create', [
            'payment' => new Payment(['payment_date' => today()]),
            'bills' => Bill::with(['tenant', 'room', 'payments'])->where('status', '!=', 'paid')->latest('billing_month')->get(),
            'selectedBill' => $selectedBill,
            'methods' => Payment::METHODS,
        ]);
    }

    public function store(StorePaymentRequest $request)
    {
        $payment = DB::transaction(function () use ($request) {
            $payment = Payment::create($request->validated());
            $payment->bill->updatePaymentStatus();

            return $payment;
        });

        return redirect()->route('admin.payments.show', $payment)->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['bill.room', 'tenant']);

        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        //
    }

    public function update(Request $request, Payment $payment)
    {
        //
    }

    public function destroy(Payment $payment)
    {
        //
    }
}
