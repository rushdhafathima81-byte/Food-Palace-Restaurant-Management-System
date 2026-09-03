@extends('qr.layout')

@section('title', 'Waiting for Staff')
@section('header', 'Almost Done!')

@section('content')
    <div class="card" style="text-align:center;">
        <div style="font-size:40px;">💵</div>
        <h2 style="margin:8px 0;">Please pay at the table</h2>
        <p style="color:#7a6f63;">
            A staff member will come and collect
            <strong>Rs {{ number_format($session->total_amount, 2) }}</strong>
            in cash for Table {{ $session->table->table_number }}.
        </p>
        <p style="font-size:13px;color:#a08c76;">
            This page will be confirmed by our staff once payment is received.
        </p>
    </div>
@endsection