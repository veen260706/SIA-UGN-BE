<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApplicantProfile;
use App\Models\ApplicantDocument;
use App\Models\Guardian;
use App\Models\ApplicantAchievement; // Model Achievement
use App\Models\DocumentType;
use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\StoreGuardianRequest;
use App\Http\Requests\UploadDocumentRequest;
use App\Http\Requests\StoreAchievementRequest; // 🔑 BARU: Asumsi Anda akan membuat request ini
use App\Http\Resources\ApplicantProfileResource;
use App\Http\Resources\GuardianResource;
use App\Http\Resources\ApplicantDocumentResource;
use App\Http\Resources\ApplicantAchievementResource;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use App\Models\Program;
use App\Models\User;
use App\Models\Province;
use App\Models\City;
use Illuminate\Support\Facades\Auth; // 🔑 Import Auth untuk ambil user
use Illuminate\Http\Request; // 🔑 Import Request

class RegistrationController extends Controller
{
    protected $registrationService;

    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    /**
     * @OA\Get(
     * path="/api/programs",
     * tags={"2. Pendaftaran"},
     * summary="Mengambil daftar Program Studi yang aktif",
     * description="Endpoint publik untuk mengambil list prodi yang bisa dipilih saat pendaftaran.",
     * @OA\Response(
     * response=200,
     * description="Data program studi berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Program"))
     * )
     * )
     * )
     */
    public function getActivePrograms(): JsonResponse
    {
        try {
            $programs = Program::where('is_active', true)->get();

            return response()->json([
                'success' => true,
                'data' => $programs,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data program studi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Get(
     * path="/api/registration/document-types",
     * tags={"2. Pendaftaran"},
     * summary="Mengambil daftar Tipe Dokumen",
     * description="Mengambil daftar tipe dokumen yang harus diupload (misal: KTP). Wajib pakai token pendaftar.",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Data tipe dokumen berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/DocumentType"))
     * )
     * ),
     * @OA\Response(
     * response=401,
     * description="Unauthenticated"
     * )
     * )
     */
    public function getDocumentTypes(): JsonResponse
    {
        try {
            $documentTypes = DocumentType::where('is_active', true)->get();

            return response()->json([
                'success' => true,
                'data' => $documentTypes,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dokumen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/registration/profile",
     * tags={"2. Pendaftaran"},
     * summary="Membuat atau Memperbarui Profil Pendaftar",
     * description="Menyimpan data biodata pendaftar. Wajib pakai token pendaftar.",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * description="Data biodata pendaftar",
     * @OA\JsonContent(
     * required={"id_program", "full_name"},
     * @OA\Property(property="id_program", type="integer", example=1, description="ID dari GET /api/programs"),
     * @OA\Property(property="full_name", type="string", example="Nindya Pendaftar"),
     * @OA\Property(property="gender", type="string", example="Perempuan"),
     * @OA\Property(property="nik", type="string", example="3270000000000001")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Profil berhasil disimpan",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/ApplicantProfileResource")
     * )
     * ),
     * @OA\Response(response=422, description="Validasi gagal", @OA\JsonContent(ref="#/components/schemas/ErrorValidation")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    // app/Http/Controllers/Api/RegistrationController.php (Metode storeProfile)

// app/Http/Controllers/Api/RegistrationController.php (Metode storeProfile)

public function storeProfile(StoreProfileRequest $request): JsonResponse
{
    try {
        $user = auth('sanctum')->user();
        $data = $request->validated();
        
        // 1. Terapkan ID USER (Wajib)
        $data['id_user'] = $user->id_user; 
        
        // Cek apakah profil sudah ada
        $isExistingProfile = ApplicantProfile::where('id_user', $user->id_user)->exists();

        // 2. Terapkan Nilai Wajib/Default saat CREATE (Record Baru)
        if (!$isExistingProfile) {
            
            // Kolom 'registration_status' sudah aman karena ada default 'draft'
            
            // Generate registration_number (Wajib NOT NULL)
            if (empty($data['registration_number'])) {
                $data['registration_number'] = $this->registrationService->generateRegistrationNumber(); 
            }

            // 🛑 PERBAIKAN PENTING: Jamin id_program dan full_name ada di data, 
            // jika StoreProfileRequest tidak menjamin keduanya.
            // Jika request datang dari frontend (auto-save), data ini seharusnya ada.
            
            // Jika ada kolom wajib yang tidak diisi, StoreProfileRequest harusnya gagal (status 422) dulu.
            // Namun, untuk menghindari 500, kita asumsikan jika $request valid, maka data ini ada.
        }
        
        // 3. Map field email (jika ada) ke Model User
        if (isset($data['email'])) {
            $user->email = $data['email'];
            $user->save();
            unset($data['email']); 
        }
        
        // 4. Simpan atau Update Profile
        $profile = ApplicantProfile::updateOrCreate(
            ['id_user' => $user->id_user],
            $data
        );

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil disimpan',
            'data' => new ApplicantProfileResource($profile),
        ], 200);

    } catch (\Illuminate\Database\QueryException $e) {
        \Log::error('Store Profile DB Error (NOT NULL): ' . $e->getMessage());
        
        // Pesan yang lebih akurat untuk frontend
        return response()->json([
            'success' => false,
            'message' => 'Gagal menyimpan profil: Ada field wajib database yang kosong.',
            'error_detail' => $e->getMessage(),
        ], 500);
    }
}

    /**
     * @OA\Get(
     * path="/api/registration/profile",
     * tags={"2. Pendaftaran"},
     * summary="Get profil pendaftaran user",
     * description="Mengambil data profil pendaftar yang sedang login. Wajib pakai token pendaftar.",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Profil berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/ApplicantProfileResource")
     * )
     * ),
     * @OA\Response(response=404, description="Profil tidak ditemukan", @OA\JsonContent(ref="#/components/schemas/ErrorNotFound")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function getProfile(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->with('user')->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => new ApplicantProfileResource($profile),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * @OA\Post(
     * path="/api/registration/documents",
     * tags={"2. Pendaftaran"},
     * summary="Upload dokumen pendaftaran",
     * description="Upload file (KTP, Ijazah, dll). Wajib pakai token pendaftar.",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * description="Upload file (WAJIB pakai 'multipart/form-data')",
     * @OA\MediaType(
     * mediaType="multipart/form-data",
     * @OA\Schema(
     * required={"id_document_type", "file"},
     * @OA\Property(property="id_document_type", type="integer", example=1, description="ID dari GET /api/registration/document-types"),
     * @OA\Property(property="file", type="string", format="binary", description="File (PDF, JPG, PNG maks 5MB)")
     * )
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Dokumen berhasil diupload",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/ApplicantDocumentResource")
     * )
     * ),
     * @OA\Response(response=422, description="Validasi gagal", @OA\JsonContent(ref="#/components/schemas/ErrorValidation")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function uploadDocument(UploadDocumentRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            
            // ✅ PERBAIKAN: Gunakan first() BUKAN firstOrFail()
            $profile = ApplicantProfile::where('id_user', $user->id_user)->first();

            // ✅ PERBAIKAN: Cek secara eksplisit, dan kembalikan 422 jika profil belum ada
            if (!$profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupload dokumen. Data identitas (profil) harus diisi dan disimpan terlebih dahulu.',
                    'error' => 'ApplicantProfile not found for this user.'
                ], 422); // Status 422 akan ditangkap oleh frontend sebagai error validasi
            }
            
            // Lanjutkan proses upload dokumen...
            $filePath = $request->file('file')->store('documents/' . $profile->id_profile, 'public');

            $document = ApplicantDocument::updateOrCreate(
                [
                    'id_profile' => $profile->id_profile,
                    'id_document_type' => $request->id_document_type,
                ],
                [
                    'file_path' => $filePath,
                    'verification_status' => 'pending',
                    'upload_date' => now(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload',
                'data' => new ApplicantDocumentResource($document),
            ], 201);
        } catch (\Exception $e) {
            // Ini akan menangani error lain (misal: gagal simpan file, database error)
            \Log::error('Upload Document Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload dokumen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Get(
     * path="/api/registration/documents",
     * tags={"2. Pendaftaran"},
     * summary="Get dokumen user",
     * description="Mengambil daftar semua dokumen yang sudah diupload. Wajib pakai token pendaftar.",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Data dokumen berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/ApplicantDocumentResource"))
     * )
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function getDocuments(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();
            $documents = ApplicantDocument::where('id_profile', $profile->id_profile)->get();

            return response()->json([
                'success' => true,
                'data' => ApplicantDocumentResource::collection($documents),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dokumen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     * path="/api/registration/documents/{id}",
     * tags={"2. Pendaftaran"},
     * summary="Delete dokumen",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * description="ID dokumen yang akan dihapus",
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="Dokumen berhasil dihapus", @OA\JsonContent(ref="#/components/schemas/SuccessMessage")),
     * @OA\Response(response=403, description="Tidak berhak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function deleteDocument($id): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $document = ApplicantDocument::findOrFail($id);
            
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();
            
            if ($document->id_profile !== $profile->id_profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak berhak menghapus dokumen ini',
                ], 403);
            }

            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus dokumen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/registration/guardians",
     * tags={"2. Pendaftaran"},
     * summary="Add data wali/orang tua",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"relationship_type", "full_name"},
     * @OA\Property(property="relationship_type", type="string", example="Father"),
     * @OA\Property(property="full_name", type="string", example="Nama Ayah"),
     * @OA\Property(property="occupation", type="string", example="PNS")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Data wali berhasil ditambahkan",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/GuardianResource")
     * )
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function addGuardian(StoreGuardianRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();

            $guardian = Guardian::create(array_merge(
                $request->validated(),
                ['id_profile' => $profile->id_profile]
            ));

            return response()->json([
                'success' => true,
                'message' => 'Data wali berhasil ditambahkan',
                'data' => new GuardianResource($guardian),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data wali',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Get(
     * path="/api/registration/guardians",
     * tags={"2. Pendaftaran"},
     * summary="Get data wali/orang tua",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Data wali berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/GuardianResource"))
     * )
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function getGuardians(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();
            $guardians = Guardian::where('id_profile', $profile->id_profile)->get();

            return response()->json([
                'success' => true,
                'data' => GuardianResource::collection($guardians),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data wali',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Put(
     * path="/api/registration/guardians/{id}",
     * tags={"2. Pendaftaran"},
     * summary="Update data wali/orang tua",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * description="ID wali yang akan diupdate",
     * @OA\Schema(type="integer")
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="relationship_type", type="string", example="Father"),
     * @OA\Property(property="full_name", type="string", example="Nama Ayah Baru")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Data wali berhasil diubah",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/GuardianResource")
     * )
     * ),
     * @OA\Response(response=403, description="Tidak berhak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function updateGuardian($id, StoreGuardianRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $guardian = Guardian::findOrFail($id);
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();

            if ($guardian->id_profile !== $profile->id_profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak berhak mengubah data wali ini',
                ], 403);
            }

            $guardian->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Data wali berhasil diubah',
                'data' => new GuardianResource($guardian),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah data wali',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     * path="/api/registration/guardians/{id}",
     * tags={"2. Pendaftaran"},
     * summary="Delete data wali/orang tua",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * description="ID wali yang akan dihapus",
     * @OA\Schema(type="integer")
     * ),
     * @OA\Response(response=200, description="Data wali berhasil dihapus", @OA\JsonContent(ref="#/components/schemas/SuccessMessage")),
     * @OA\Response(response=403, description="Tidak berhak", @OA\JsonContent(ref="#/components/schemas/ErrorForbidden")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function deleteGuardian($id): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $guardian = Guardian::findOrFail($id);
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();

            if ($guardian->id_profile !== $profile->id_profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak berhak menghapus data wali ini',
                ], 403);
            }

            $guardian->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data wali berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data wali',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/registration/submit",
     * tags={"2. Pendaftaran"},
     * summary="Submit final pendaftaran",
     * description="Mengunci pendaftaran dan mengubah status menjadi 'submitted'. Wajib pakai token pendaftar.",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Pendaftaran berhasil disubmit",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/ApplicantProfileResource")
     * )
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function submitRegistration(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();

            $profile->registration_status = 'submitted';
            $profile->save();

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran berhasil disubmit',
                'data' => new ApplicantProfileResource($profile),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal submit pendaftaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getProvinces(): JsonResponse
    {
        $provinces = Province::select('id_province', 'name')->get();
        return response()->json(['data' => $provinces]);
    }

    public function getCitiesByProvince($id_province): JsonResponse
    {
        $cities = City::where('id_province', $id_province)
                      ->select('id_city', 'name', 'type')
                      ->get();
        return response()->json(['data' => $cities]);
    }

    /**
     * @OA\Get(
     * path="/api/registration/status",
     * tags={"2. Pendaftaran"},
     * summary="Get status pendaftaran",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Status pendaftaran berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", type="object",
     * @OA\Property(property="registration_number", type="string", example="REG-2025-0001"),
     * @OA\Property(property="status", type="string", example="submitted"),
     * @OA\Property(property="full_name", type="string", example="Nindya Pendaftar")
     * )
     * )
     * ),
     * @OA\Response(response=404, description="Profil tidak ditemukan", @OA\JsonContent(ref="#/components/schemas/ErrorNotFound")),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function getRegistrationStatus(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => [
                    'registration_number' => $profile->registration_number,
                    'status' => $profile->registration_status,
                    'full_name' => $profile->full_name,
                    'email' => $user->email,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status pendaftaran tidak ditemukan',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    public function getAchievements(): JsonResponse
    {
        try {
            $user = Auth::user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();

            // Ambil semua prestasi terkait profil
            $achievements = ApplicantAchievement::where('id_profile', $profile->id_profile)
                                                ->get();

            return response()->json([
                'success' => true,
                'data' => ApplicantAchievementResource::collection($achievements), // Asumsi resource ini sudah dibuat
            ], 200);

        } catch (\Exception $e) {
            // Mengembalikan 404 jika profile tidak ditemukan atau 500 jika error lain
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                 return response()->json([
                    'success' => false,
                    'message' => 'Profil pendaftar belum lengkap.',
                ], 404);
            }
            \Log::error('Get Achievements Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data prestasi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add a new achievement for the applicant.
     * POST /api/registration/achievements
     */
    public function addAchievement(StoreAchievementRequest $request): JsonResponse // Asumsi StoreAchievementRequest digunakan
    {
        try {
            $user = Auth::user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();
            
            $achievement = ApplicantAchievement::create(array_merge(
                $request->validated(),
                ['id_profile' => $profile->id_profile]
            ));

            return response()->json([
                'success' => true,
                'message' => 'Data prestasi berhasil ditambahkan',
                'data' => new ApplicantAchievementResource($achievement),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data prestasi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete an achievement by ID.
     * DELETE /api/registration/achievements/{id}
     */
    public function deleteAchievement($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $profile = ApplicantProfile::where('id_user', $user->id_user)->firstOrFail();
            $achievement = ApplicantAchievement::findOrFail($id);

            // Cek otorisasi
            if ($achievement->id_profile !== $profile->id_profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak berhak menghapus prestasi ini',
                ], 403);
            }

            $achievement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Prestasi berhasil dihapus',
            ], 200);
            
        } catch (\Exception $e) {
             if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                 return response()->json([
                    'success' => false,
                    'message' => 'Prestasi tidak ditemukan.',
                ], 404);
            }
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus prestasi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}