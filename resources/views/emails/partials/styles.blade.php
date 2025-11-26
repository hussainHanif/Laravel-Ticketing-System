@push('styles')
<style>
    .greeting {
        font-size: 0.9375rem;
        color: #09090b;
        margin-bottom: 1rem;
        font-weight: 500;
    }
    .content {
        font-size: 0.875rem;
        color: #71717a;
        line-height: 1.5;
        margin-bottom: 1.25rem;
    }
    .ticket-info {
        background-color: #fafafa;
        border: 1px solid #e4e4e7;
        border-radius: 0.5rem;
        padding: 1.25rem;
        margin: 1.25rem 0;
    }
    .info-row {
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e4e4e7;
    }
    .info-row:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    .info-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #71717a;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.375rem;
    }
    .info-value {
        font-size: 0.875rem;
        color: #09090b;
        line-height: 1.5;
    }
    .ticket-id {
        font-weight: 600;
        color: #09090b;
    }
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.8125rem;
        font-weight: 500;
        border: 1px solid #09090b;
        background-color: #ffffff;
        color: #09090b;
    }
    .status-pending {
        background-color: #ffffff;
        border-color: #09090b;
        color: #09090b;
    }
    .status-in_progress {
        background-color: #ffffff;
        border-color: #09090b;
        color: #09090b;
    }
    .status-closed {
        background-color: #09090b;
        border-color: #09090b;
        color: #ffffff;
    }
    .message-box {
        background-color: #ffffff;
        border-left: 2px solid #09090b;
        padding: 0.75rem 1rem;
        margin-top: 0.5rem;
        font-size: 0.875rem;
        color: #09090b;
        line-height: 1.5;
    }
    .button {
        display: inline-block;
        padding: 0.5rem 1rem;
        background-color: #09090b;
        color: #ffffff;
        text-decoration: none;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        border: 1px solid #09090b;
        transition: all 0.15s ease;
    }
    .button-container {
        text-align: center;
        margin: 1.5rem 0;
    }
    .status-change {
        background-color: #fafafa;
        border: 1px solid #e4e4e7;
        border-radius: 0.5rem;
        padding: 1.25rem;
        margin: 1.25rem 0;
        text-align: center;
    }
    .status-change-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #71717a;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 1rem;
    }
    .status-transition {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin: 1rem 0;
    }
    .arrow {
        color: #09090b;
        font-size: 1rem;
        font-weight: 500;
    }
    @media only screen and (max-width: 600px) {
        .status-transition {
            flex-direction: column;
            gap: 0.5rem;
        }
        .arrow {
            transform: rotate(90deg);
        }
    }
</style>
@endpush

