<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class NotificationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:notification.view',
                only: [
                    'index',
                    'show',
                ]
            ),

            new Middleware(
                'permission:notification.create',
                only: ['store']
            ),

            new Middleware(
                'permission:notification.update',
                only: ['update']
            ),

            new Middleware(
                'permission:notification.delete',
                only: ['destroy']
            ),

        ];
    }
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        return response()->json(
            $this->notificationService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->notificationService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'client_id' => 'required|exists:clients,id',

            'titre' => 'required|string|max:255',

            'message' => 'required|string',

            'type' => 'required|string|max:100',

            'lu' => 'required|boolean',

            'date_notification' => 'required|date',

        ]);

        return response()->json(
            $this->notificationService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'client_id' => 'sometimes|required|exists:clients,id',

            'titre' => 'sometimes|required|string|max:255',

            'message' => 'sometimes|required|string',

            'type' => 'sometimes|required|string|max:100',

            'lu' => 'sometimes|required|boolean',

            'date_notification' => 'sometimes|required|date',

        ]);

        return response()->json(
            $this->notificationService->update($id, $data)
        );
    }

    public function destroy(int $id)
    {
        $this->notificationService->delete($id);

        return response()->json([
            'message' => 'Notification supprimée'
        ]);
    }
}
