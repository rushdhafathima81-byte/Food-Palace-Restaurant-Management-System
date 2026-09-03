@extends('qr.layout')

@section('title', 'Payment Successful')
@section('header', 'Thank You!')

@section('content')
    <div class="card" style="text-align:center;">
        <div style="font-size:40px;">✅</div>
        <h2 style="margin:8px 0;">Payment Received</h2>
        <p style="color:#7a6f63;">
            Rs {{ number_format($session->total_amount, 2) }} paid for Table {{ $session->table->table_number }}.
        </p>
        <p style="font-size:13px;color:#a08c76;">We hope you enjoyed your meal — see you again soon!</p>
    </div>
@endsection