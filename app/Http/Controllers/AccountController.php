<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Handles self-service permanent account deletion (Apple App Store
 * Review Guideline 5.1.1(v)).
 */
class AccountController extends Controller
{
    /**
     * Permanently delete the authenticated user's own account.
     *
     * Route: DELETE /api/account/delete (auth:sanctum)
     *
     * Deletion scope (all user-owned personal data):
     *  - users row (name, email, mobile, hashed password, etc.)
     *  - students profile (extended personal information)
     *  - attempts + user_answers (practice history and answers)
     *  - submissions (writing content and AI feedback; speaking audio
     *    files are also removed from the public storage disk)
     *  - mock_test_attempts (+ question_usage_tracking via cascade)
     *  - ai_question_generation_logs
     *  - notification_devices (push tokens)
     *  - login_activities (login history with IP/device details)
     *  - user_vocabulary_interactions
     *  - personal_access_tokens (revoked explicitly; the table has no
     *    FK cascade so tokens must be deleted before removing the user)
     *
     * Shared content (reading passages, writing tasks, speaking prompts,
     * listening exercises, questions, mock tests, vocabulary words,
     * gemini usage stats) is NOT deleted, so other students' data and
     * the shared content library remain intact. Because shared content
     * rows reference admins via created_by with onDelete cascade, admin
     * accounts cannot be deleted from the app; they are managed from
     * the admin panel.
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // Protect shared authored content (created_by cascades) and admin records.
        if ($user->role === 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Admin accounts cannot be deleted from the app. Please contact support.',
            ], 403);
        }

        try {
            DB::transaction(function () use ($user) {
                // Remove personal audio files (speaking recordings) before row deletion.
                Submission::where('user_id', $user->id)
                    ->whereNotNull('file_path')
                    ->pluck('file_path')
                    ->filter()
                    ->each(function ($path) {
                        try {
                            Storage::disk('public')->delete($path);
                        } catch (\Throwable $e) {
                            Log::warning('Could not delete stored submission file during account deletion: ' . $e->getMessage());
                        }
                    });

                // Revoke all authentication tokens (no FK cascade on personal_access_tokens).
                $user->tokens()->delete();

                // Deleting the user cascades all remaining user-owned rows.
                $user->delete();
            });
        } catch (\Throwable $e) {
            Log::error('Account deletion failed for user ID ' . $user->id . ': ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Account deletion failed. Please try again later.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Your account and all associated personal data have been permanently deleted.',
        ]);
    }
}
