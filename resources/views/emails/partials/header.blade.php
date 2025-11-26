@props(['title' => '', 'subtitle' => ''])

<div class="email-header">
    <h1>{{ $title }}</h1>
    @if($subtitle)
        <p>{{ $subtitle }}</p>
    @endif
</div>

<style>
    .email-header {
        padding: 1.5rem 1.5rem 1rem;
        border-bottom: 1px solid #e4e4e7;
    }
    .email-header h1 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #09090b;
        margin: 0 0 0.5rem 0;
        line-height: 1.5rem;
    }
    .email-header p {
        font-size: 0.875rem;
        color: #71717a;
        margin: 0;
        line-height: 1.25rem;
    }
    @media only screen and (max-width: 600px) {
        .email-header {
            padding: 1rem;
        }
    }
</style>

