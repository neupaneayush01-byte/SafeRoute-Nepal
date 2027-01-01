<?php

namespace App\Http\Controllers;

use App\Models\HazardReport;
use App\Models\HazardVerification;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HazardVerificationController extends Controller
{
    private const MAX_LOCATION_ACCURACY_METRES = 500.0;

    public function store(
        Request $request,
        HazardReport $hazard
    ): RedirectResponse|JsonResponse {
        if ($hazard->status !== 'approved') {
            abort(404);
        }

        if ((int) $hazard->user_id === (int) Auth::id()) {
            return $this->failure(
                $request,
                'You cannot verify your own hazard report.',
                403
            );
        }

        if ($hazard->latitude === null || $hazard->longitude === null) {
            return $this->failure(
                $request,
                'This hazard does not have usable location coordinates.',
                422
            );
        }

        $request->merge([
            'reason' => is_string($request->input('reason'))
                ? trim($request->input('reason'))
                : $request->input('reason'),
        ]);

        $validated = $request->validate([
            'response' => [
                'required',
                'string',
                Rule::in(['confirm', 'dispute']),
            ],
            'reason' => [
                'nullable',
                'required_if:response,dispute',
                'string',
                'min:5',
                'max:1000',
            ],
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
            'accuracy' => [
                'required',
                'numeric',
                'gt:0',
                'max:' . self::MAX_LOCATION_ACCURACY_METRES,
            ],
        ]);

        $distanceKm = $this->distanceInKilometres(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $hazard->latitude,
            (float) $hazard->longitude
        );

        // Include GPS uncertainty so an imprecise fix cannot be accepted
        // when its possible error extends beyond the role-specific boundary.
        $user = Auth::user();
        $verificationRadiusKm = (
            $user->hasRole('moderator') || $user->isSuperAdmin()
        ) ? 80.0 : 8.0;

        $distanceWithAccuracyKm = $distanceKm
            + ((float) $validated['accuracy'] / 1000);

        if ($distanceWithAccuracyKm > $verificationRadiusKm) {
            return $this->failure(
                $request,
                "You must be within {$verificationRadiusKm} km of this hazard to confirm or dispute it.",
                403
            );
        }

        try {
            DB::transaction(function () use ($hazard, $validated) {
                // Serialize responses for this hazard to prevent concurrent duplicates.
                HazardReport::query()
                    ->whereKey($hazard->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $alreadyResponded = HazardVerification::query()
                    ->where('hazard_report_id', $hazard->id)
                    ->where('user_id', Auth::id())
                    ->exists();

                if ($alreadyResponded) {
                    throw new \DomainException(
                        'You have already responded to this hazard. Your response is final.'
                    );
                }

                HazardVerification::create([
                    'hazard_report_id' => $hazard->id,
                    'user_id' => Auth::id(),
                    'response' => $validated['response'],
                    'reason' => $validated['response'] === 'dispute'
                        ? $validated['reason']
                        : null,
                ]);
            });
        } catch (\DomainException $exception) {
            return $this->failure($request, $exception->getMessage(), 409);
        } catch (QueryException $exception) {
            // The unique (hazard_report_id, user_id) index is the final safeguard.
            $duplicateExists = HazardVerification::query()
                ->where('hazard_report_id', $hazard->id)
                ->where('user_id', Auth::id())
                ->exists();

            if (!$duplicateExists) {
                throw $exception;
            }

            return $this->failure(
                $request,
                'You have already responded to this hazard. Your response is final.',
                409
            );
        }

        $counts = HazardVerification::query()
            ->where('hazard_report_id', $hazard->id)
            ->selectRaw(
                "SUM(CASE WHEN response = 'confirm' THEN 1 ELSE 0 END) AS confirmations_count"
            )
            ->selectRaw(
                "SUM(CASE WHEN response = 'dispute' THEN 1 ELSE 0 END) AS disputes_count"
            )
            ->first();

        $payload = [
            'success' => true,
            'message' => 'Your response has been recorded successfully.',
            'my_response' => $validated['response'],
            'confirmations_count' => (int) $counts->confirmations_count,
            'disputes_count' => (int) $counts->disputes_count,
            'distance_km' => round($distanceKm, 2),
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return back()->with('success', $payload['message']);
    }

    private function distanceInKilometres(
        float $latitudeOne,
        float $longitudeOne,
        float $latitudeTwo,
        float $longitudeTwo
    ): float {
        $earthRadiusKm = 6371.0088;

        $latitudeDifference = deg2rad($latitudeTwo - $latitudeOne);
        $longitudeDifference = deg2rad($longitudeTwo - $longitudeOne);

        $a = sin($latitudeDifference / 2) ** 2
            + cos(deg2rad($latitudeOne))
            * cos(deg2rad($latitudeTwo))
            * sin($longitudeDifference / 2) ** 2;

        $centralAngle = 2 * atan2(
            sqrt($a),
            sqrt(max(0, 1 - $a))
        );

        return $earthRadiusKm * $centralAngle;
    }

    private function failure(
        Request $request,
        string $message,
        int $status
    ): RedirectResponse|JsonResponse {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return back()->withErrors([
            'verification' => $message,
        ]);
    }
}
