<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ApplicantProfile;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Http\Resources\ApplicantProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{



    /**
     * @OA\Post(
     * path="/api/admin/users",
     * tags={"3. Admin"},
     * summary="Create user baru (Admin/Manager)",
     * description="Hanya untuk role 'admin'.",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name", "email", "password", "password_confirmation", "role"},
     * @OA\Property(property="name", type="string", example="Manager Baru"),
     * @OA\Property(property="email", type="string", example="manager@example.com"),
     * @OA\Property(property="password", type="string", format="password", example="password123"),
     * @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
     * @OA\Property(property="role", type="string", example="manager", description="Hanya 'admin' atau 'manager'")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="User berhasil dibuat",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/UserResource")
     * )
     * ),
     * @OA\Response(response=403, description="Akses ditolak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function createUser(StoreUserRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $data = $request->validated();

            // Check authorization: hanya admin
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang bisa membuat user baru',
                ], 403);
            }

            // 📌 PERBAIKAN: Hapus username dari array create agar tidak menyebabkan Error 500
            $newUser = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $data['username'] ?? null, // Simpan jika ada, jika tidak, simpan null
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($request->password),
                'role' => $request->role, // admin, manager
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dibuat',
                'data' => new UserResource($newUser),
            ], 201);
        } catch (\Exception $e) {
            // Error 500 masih bisa terjadi jika ada masalah di request atau database selain kolom username
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Get(
     * path="/api/admin/users",
     * tags={"3. Admin"},
     * summary="Get list users (Admin/Manager)",
     * description="Hanya untuk role 'admin'. Mengambil semua user KECUALI 'pendaftar'.",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Data user berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/UserResource"))
     * )
     * ),
     * @OA\Response(response=403, description="Akses ditolak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function listUsers(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            // Check authorization: hanya admin
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang bisa melihat daftar user',
                ], 403);
            }

            $users = User::where('role', '!=', 'pendaftar')->get();

            return response()->json([
                'success' => true,
                'data' => UserResource::collection($users),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Put(
     * path="/api/admin/users/{id}",
     * tags={"3. Admin"},
     * summary="Update user (Admin/Manager)",
     * description="Hanya untuk role 'admin'.",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * description="ID user yang akan diupdate",
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="name", type="string", example="Manager Update"),
     * @OA\Property(property="email", type="string", example="manager_update@example.com"),
     * @OA\Property(property="role", type="string", example="manager"),
     * @OA\Property(property="is_active", type="boolean", example=true)
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="User berhasil diubah",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/UserResource")
     * )
     * ),
     * @OA\Response(response=403, description="Akses ditolak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function updateUser($id, UpdateUserRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            // Check authorization: hanya admin
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang bisa mengubah user',
                ], 403);
            }

            $updateUser = User::findOrFail($id);

            $data = $request->validated();
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $updateUser->update($data);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diubah',
                'data' => new UserResource($updateUser),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     * path="/api/admin/users/{id}",
     * tags={"3. Admin"},
     * summary="Delete user (Admin/Manager)",
     * description="Hanya untuk role 'admin'.",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * description="ID user yang akan dihapus",
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="User berhasil dihapus", @OA\JsonContent(ref="#/components/schemas/SuccessMessage")),
     * @OA\Response(response=403, description="Akses ditolak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function deleteUser($id): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            // Check authorization: hanya admin
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang bisa menghapus user',
                ], 403);
            }

            $deleteUser = User::findOrFail($id);
            $deleteUser->delete();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    // Tambahkan method ini di AdminController.php

/**
 * @OA\Get(
 * path="/api/admin/applicants",
 * tags={"Admin & Manager"},
 * summary="Get list of applicants (Manager & Admin)",
 * security={{"sanctum":{}}},
 * @OA\Parameter(
 *     name="status",
 *     in="query",
 *     description="Filter by status: draft, submitted, approved, rejected",
 *     required=false,
 *     @OA\Schema(type="string")
 * ),
 * @OA\Parameter(
 *     name="search",
 *     in="query",
 *     description="Search by name, email, or program",
 *     required=false,
 *     @OA\Schema(type="string")
 * ),
 * @OA\Response(
 *     response=200,
 *     description="List of applicants",
 *     @OA\JsonContent(
 *         @OA\Property(property="success", type="boolean", example=true),
 *         @OA\Property(property="data", type="array",
 *             @OA\Items(
 *                 @OA\Property(property="id_profile", type="integer", example=1),
 *                 @OA\Property(property="full_name", type="string", example="John Doe"),
 *                 @OA\Property(property="email", type="string", example="john@email.com"),
 *                 @OA\Property(property="program_name", type="string", example="Teknik Informatika"),
 *                 @OA\Property(property="registration_number", type="string", example="REG-2025-0001"),
 *                 @OA\Property(property="registration_status", type="string", example="submitted"),
 *                 @OA\Property(property="created_at", type="string", example="2025-01-15")
 *             )
 *         )
 *     )
 * ),
 * @OA\Response(response=401, description="Unauthorized"),
 * @OA\Response(response=403, description="Forbidden - Only Manager/Admin")
 * )
 */
    public function getApplicants(Request $request): JsonResponse
    {
        try {
            // Cek role user
            $user = auth()->user();
            if (!in_array($user->role, ['manager', 'admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Hanya Manager dan Admin yang dapat mengakses.',
                ], 403);
            }

            $query = ApplicantProfile::with(['user', 'program'])
                ->where('registration_status', '!=', 'draft'); // Hanya tampilkan yang sudah submit

            // Filter by status
            if ($request->has('status') && $request->status != '') {
                $query->where('registration_status', $request->status);
            }

            // Search by name, email, or program
            if ($request->has('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function($q) use ($search) {
                        $q->where('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('program', function($q) use ($search) {
                        $q->where('name_program', 'like', "%{$search}%");
                    });
                });
            }

            $applicants = $query->orderBy('created_at', 'desc')->get();

            // Transform data
            $data = $applicants->map(function($applicant) {
                return [
                    'id_profile' => $applicant->id_profile,
                    'id_user' => $applicant->id_user,
                    'full_name' => $applicant->full_name,
                    'email' => $applicant->user->email ?? null,
                    'program_name' => $applicant->program->name_program ?? null,
                    'registration_number' => $applicant->registration_number,
                    'registration_status' => $applicant->registration_status,
                    'created_at' => $applicant->created_at->format('d M Y'),
                    'phone_number' => $applicant->phone_number,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pendaftar.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

/**
 * @OA\Get(
 * path="/api/admin/statistics",
 * tags={"Admin & Manager"},
 * summary="Get statistics of applicants",
 * security={{"sanctum":{}}},
 * @OA\Response(
 *     response=200,
 *     description="Statistics data",
 *     @OA\JsonContent(
 *         @OA\Property(property="success", type="boolean", example=true),
 *         @OA\Property(property="data", type="object",
 *             @OA\Property(property="total", type="integer", example=150),
 *             @OA\Property(property="submitted", type="integer", example=80),
 *             @OA\Property(property="approved", type="integer", example=50),
 *             @OA\Property(property="rejected", type="integer", example=20)
 *         )
 *     )
 * )
 * )
 */
public function getStatistics(): JsonResponse
{
    try {
        $user = auth()->user();
        if (!in_array($user->role, ['manager', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $total = ApplicantProfile::where('registration_status', '!=', 'draft')->count();
        $submitted = ApplicantProfile::where('registration_status', 'submitted')->count();
        $approved = ApplicantProfile::where('registration_status', 'approved')->count();
        $rejected = ApplicantProfile::where('registration_status', 'rejected')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'submitted' => $submitted,
                'approved' => $approved,
                'rejected' => $rejected,
            ],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil statistik.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

/**
 * @OA\Put(
 * path="/api/admin/applicants/{id}/status",
 * tags={"Admin & Manager"},
 * summary="Update applicant status (approve/reject)",
 * security={{"sanctum":{}}},
 * @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     description="Applicant Profile ID",
 *     @OA\Schema(type="integer")
 * ),
 * @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *         required={"status"},
 *         @OA\Property(property="status", type="string", enum={"approved", "rejected"}, example="approved"),
 *         @OA\Property(property="notes", type="string", example="Semua dokumen lengkap dan valid")
 *     )
 * ),
 * @OA\Response(
 *     response=200,
 *     description="Status updated successfully"
 * ),
 * @OA\Response(response=403, description="Forbidden"),
 * @OA\Response(response=404, description="Applicant not found")
 * )
 */
public function updateApplicantStatus(Request $request, $id): JsonResponse
{
    try {
        $user = auth()->user();
        if (!in_array($user->role, ['manager', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Manager dan Admin yang dapat mengubah status.',
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:500', // 🔥 Validasi notes
        ]);

        $applicant = ApplicantProfile::find($id);
        
        if (!$applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendaftar tidak ditemukan.',
            ], 404);
        }

        // 🔥 Update status DAN notes
        $applicant->registration_status = $request->status;
        
        // Jika ada field 'notes' atau 'rejection_reason' di tabel applicant_profiles
        if ($request->has('notes')) {
            $applicant->rejection_reason = $request->notes; // atau sesuai nama kolom
        }
        
        $applicant->save();

        $statusText = $request->status === 'approved' ? 'disetujui' : 'ditolak';

        return response()->json([
            'success' => true,
            'message' => "Pendaftar berhasil {$statusText}.",
            'data' => [
                'id_profile' => $applicant->id_profile,
                'registration_status' => $applicant->registration_status,
                'notes' => $request->notes,
            ],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengubah status pendaftar.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

/**
 * @OA\Get(
 * path="/api/admin/applicants/{id}",
 * tags={"Admin & Manager"},
 * summary="Get detailed applicant information",
 * security={{"sanctum":{}}},
 * @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     @OA\Schema(type="integer")
 * ),
 * @OA\Response(
 *     response=200,
 *     description="Applicant detail"
 * )
 * )
 */
public function getApplicantDetail($id): JsonResponse
{
    try {
        $user = auth()->user();
        if (!in_array($user->role, ['manager', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $applicant = ApplicantProfile::with([
            'user', 
            'program', 
            'guardians', 
            'documents.documentType',
            'achievements'
        ])->find($id);

        if (!$applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendaftar tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'profile' => $applicant,
                'user' => $applicant->user,
                'program' => $applicant->program,
                'guardians' => $applicant->guardians,
                'documents' => $applicant->documents,
                'achievements' => $applicant->achievements,
            ],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil detail pendaftar.',
            'error' => $e->getMessage(),
        ], 500);
    }
}
/**
 * @OA\Get(
 * path="/api/admin/applicants/{id}/documents",
 * tags={"Admin & Manager"},
 * summary="Get applicant documents",
 * security={{"sanctum":{}}},
 * @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     @OA\Schema(type="integer")
 * ),
 * @OA\Response(
 *     response=200,
 *     description="Documents list"
 * )
 * )
 */
public function getApplicantDocuments($id): JsonResponse
{
    try {
        $user = auth()->user();
        if (!in_array($user->role, ['manager', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $applicant = ApplicantProfile::find($id);
        
        if (!$applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendaftar tidak ditemukan.',
            ], 404);
        }

        $documents = $applicant->documents()
            ->with('documentType')
            ->get()
            ->map(function($doc) {
                return [
                    'id' => $doc->id_document,
                    'id_document_type' => $doc->id_document_type,
                    'name' => $doc->documentType->name ?? 'Unknown',
                    'filename' => $doc->file_path ? basename($doc->file_path) : null,
                    'file_url' => $doc->file_path ? url('storage/' . $doc->file_path) : null,
                    'status' => $doc->verification_status ?? 'Pending',
                    'uploaded_at' => $doc->created_at->format('d M Y'),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'applicant' => [
                    'id_profile' => $applicant->id_profile,
                    'full_name' => $applicant->full_name,
                    'email' => $applicant->user->email ?? null,
                    'program_name' => $applicant->program->name_program ?? null,
                ],
                'documents' => $documents,
            ],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil dokumen pendaftar.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

/**
 * @OA\Put(
 * path="/api/admin/documents/{id}/verify",
 * tags={"Admin & Manager"},
 * summary="Update document verification status",
 * security={{"sanctum":{}}},
 * @OA\Parameter(
 *     name="id",
 *     in="path",
 *     required=true,
 *     description="Document ID",
 *     @OA\Schema(type="integer")
 * ),
 * @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *         required={"status"},
 *         @OA\Property(property="status", type="string", enum={"Approved", "Rejected", "Pending"}, example="Approved"),
 *         @OA\Property(property="notes", type="string", example="Dokumen valid")
 *     )
 * ),
 * @OA\Response(
 *     response=200,
 *     description="Document status updated"
 * )
 * )
 */
public function updateDocumentStatus(Request $request, $id): JsonResponse
{
    try {
        $user = auth()->user();
        if (!in_array($user->role, ['manager', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:Approved,Rejected,Pending',
            'notes' => 'nullable|string|max:500',
        ]);

        $document = \App\Models\ApplicantDocument::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan.',
            ], 404);
        }

        $document->verification_status = $request->status;
        $document->verification_notes = $request->notes ?? null;
        $document->verified_by = $user->id_user;
        $document->verified_at = now();
        $document->save();

        return response()->json([
            'success' => true,
            'message' => 'Status dokumen berhasil diperbarui.',
            'data' => [
                'id_document' => $document->id_document,
                'verification_status' => $document->verification_status,
            ],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengubah status dokumen.',
            'error' => $e->getMessage(),
        ], 500);
    }
}
}