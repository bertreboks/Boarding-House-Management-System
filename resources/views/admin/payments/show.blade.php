@extends('layouts.app')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
    <section class="max-w-3xl rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="grid gap-4 text-sm md:grid-cols-2">
            <div><dt class="text-slate-500">Tenant</dt><dd class="font-medium">{{ $payment->tenant?->full_name }}</dd></div>
            <div><dt class="text-slate-500">Bill</dt><dd class="font-medium">{{ $payment->bill?->billing_month?->format('F Y') }}</dd></div>
            <div><dt class="text-slate-500">Payment Date</dt><dd class="font-medium">{{ $payment->payment_date?->format('Y-m-d') }}</dd></div>
            <div><dt class="text-slate-500">Amount</dt><dd class="font-medium">PHP {{ number_format($payment->amount, 2) }}</dd></div>
            <div><dt class="text-slate-500">Method</dt><dd class="font-medium">{{ $payment->payment_method }}</dd></div>
            <div><dt class="text-slate-500">Reference</dt><dd class="font-medium">{{ $payment->reference_number ?: 'None' }}</dd></div>
            <div class="md:col-span-2"><dt class="text-slate-500">Remarks</dt><dd class="font-medium">{{ $payment->remarks ?: 'None' }}</dd></div>
        </dl>
    </section>
@endsection
