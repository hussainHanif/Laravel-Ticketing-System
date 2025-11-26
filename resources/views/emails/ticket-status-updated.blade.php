@extends('emails.layouts.base')

@section('title', 'Ticket Status Updated')

@section('content')
    @include('emails.partials.styles')
    
    <p class="greeting">Hello {{ $ticket->user_name }},</p>
    
    <p class="content">
        Your support ticket status has been updated.
    </p>

    <div class="status-change">
        <div class="status-change-label">Status Change</div>
        <div class="status-transition">
            <span class="status-badge status-{{ $oldStatus->value }}">{{ $oldStatus->label() }}</span>
            <span class="arrow">→</span>
            <span class="status-badge status-{{ $newStatus->value }}">{{ $newStatus->label() }}</span>
        </div>
    </div>

    <div class="ticket-info">
        <div class="info-row">
            <div class="info-label">Ticket ID</div>
            <div class="info-value">
                <span class="ticket-id">#{{ $ticket->id }}</span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Your Message</div>
            <div class="info-value">
                <div class="message-box">{{ $ticket->message }}</div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Current Status</div>
            <div class="info-value">
                <span class="status-badge status-{{ $newStatus->value }}">{{ $newStatus->label() }}</span>
            </div>
        </div>
    </div>

    <p style="font-size: 0.875rem; color: #71717a; margin: 1.25rem 0 0; line-height: 1.5;">
        Thank you for your patience. We'll continue to keep you updated on the progress of your ticket.
    </p>
@endsection
