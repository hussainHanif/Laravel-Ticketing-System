@extends('emails.layouts.base')

@section('title', 'New Support Ticket Created')

@section('content')
    @include('emails.partials.styles')
    
    <p class="greeting">Hello Admin,</p>
    
    <p class="content">
        A new support ticket has been created and is waiting for your review.
    </p>

    <div class="ticket-info">
        <div class="info-row">
            <div class="info-label">Ticket ID</div>
            <div class="info-value">
                <span class="ticket-id">#{{ $ticket->id }}</span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">User</div>
            <div class="info-value">
                <strong>{{ $ticket->user_name }}</strong><br>
                <span style="color: #71717a; font-size: 0.8125rem;">{{ $ticket->user_email }}</span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Related To</div>
            <div class="info-value">
                {{ class_basename($ticket->ticketable_type) }} #{{ $ticket->ticketable_id }}
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Status</div>
            <div class="info-value">
                <span class="status-badge status-{{ $ticket->status->value }}">{{ $ticket->status->label() }}</span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Message</div>
            <div class="info-value">
                <div class="message-box">{{ $ticket->message }}</div>
            </div>
        </div>
    </div>

    <p style="font-size: 0.8125rem; color: #71717a; margin: 1.25rem 0 0; line-height: 1.5;">
        This is an automated notification. Please review the ticket in the admin panel.
    </p>
@endsection
