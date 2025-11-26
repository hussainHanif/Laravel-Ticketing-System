<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

/**
 * TicketController
 * 
 * Thin controller that handles HTTP requests and delegates business logic to services.
 * Follows the Single Responsibility Principle by keeping controllers focused on HTTP concerns.
 * 
 * @package App\Http\Controllers\Api
 */
class TicketController extends Controller
{
    /**
     * Create a new instance of the controller.
     *
     * @param TicketService $ticketService The ticket service instance
     */
    public function __construct(
        protected TicketService $ticketService
    ) {
    }

    /**
     * Store a newly created ticket.
     * 
     * This method handles the HTTP request and delegates to the TicketService
     * for business logic processing.
     *
     * @param CreateTicketRequest $request The validated request
     * @return JsonResponse JSON response with created ticket data
     */
    public function store(CreateTicketRequest $request): JsonResponse
    {
        try {
            $ticket = $this->ticketService->createTicket(
                $request->validated(),
                $request->file('images')
            );
            
            return response()->json([
                'message' => 'Ticket created successfully',
                'ticket' => $ticket->load('images', 'ticketable'),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create ticket',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

