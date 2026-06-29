<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AjaxController extends Controller
{
    public function handle(Request $request, string $action): JsonResponse|StreamedResponse
    {
        return match ($action) {
            'export' => $this->export($request),
            'login', 'signup', 'forgot-password', 'save-resource', 'trash-resource',
            'restore-resource', 'delete-resource', 'bulk-delete', 'ban-resource',
            'save-legal', 'save-settings' => response()->json([
                'ok' => true,
                'message' => 'Ajax request accepted for '.$action.'. Persistence will be attached to the database layer next.',
                'payload' => $request->except(['_token']),
            ]),
            default => response()->json(['ok' => false, 'message' => 'Unknown ajax action.'], 404),
        };
    }

    private function export(Request $request): StreamedResponse
    {
        $filename = ($request->string('resource')->toString() ?: 'eshopper').'-export.csv';

        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['id', 'name', 'status']);
            fputcsv($output, [1001, 'Sample record', 'Active']);
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
