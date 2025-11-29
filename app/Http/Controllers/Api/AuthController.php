<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\ChangeEmailRequest;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Notifications\PasswordResetNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Carbon\Carbon;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="SIA-GLOBAL API Documentation",
 * description="Dokumentasi API untuk Sistem Informasi Akademik (SIA-GLOBAL)"
 * )
 * @OA\SecurityScheme(
 * type="http",
 * scheme="bearer",
 * bearerFormat="JWT",
 * securityScheme="sanctum"
 * )
 *
 * ===================================================================
 * ===================== KAMUS SKEMA (DEFINISI DATA) =====================
 * ===================================================================
 *
 * @OA\Schema(
 * schema="UserResource",
 * title="User Resource",
 * @OA\Property(property="id_user", type="integer", example=1),
 * @OA\Property(property="name", type="string", example="Nindya User"),
 * @OA\Property(property="email", type="string", format="email", example="user@example.com"),
 * @OA\Property(property="role", type="string", example="pendaftar"),
 * @OA\Property(property="is_active", type="boolean", example=true)
 * )
 *
 * @OA\Schema(
 * schema="LoginSuccessResponse",
 * title="Login Success Response",
 * @OA\Property(property="success", type="boolean", example=true),
 * @OA\Property(property="message", type="string", example="Login berhasil"),
 * @OA\Property(property="data", type="object",
 * @OA\Property(property="user", ref="#/components/schemas/UserResource"),
 * @OA\Property(property="token", type="string", example="1|aBcDeFgHiJkLmNoPqRsTuVwXyZ...")
 * )
 * )
 *
 * @OA\Schema(
 * schema="ErrorValidation",
 * title="Error Validation Response",
 * @OA\Property(property="message", type="string", example="Validasi gagal"),
 * @OA\Property(property="errors", type="object",
 * @OA\Property(property="email", type="array", @OA\Items(type="string", example="Email sudah terdaftar."))
 * )
 * )
 *
 * @OA\Schema(
 * schema="ErrorUnauthorized",
 * title="Error Unauthorized",
 * @OA\Property(property="success", type="boolean", example=false),
 * @OA\Property(property="message", type="string", example="Email atau password salah")
 * )
 *
 * @OA\Schema(
 * schema="ErrorForbidden",
 * title="Error Forbidden",
 * @OA\Property(property="success", type="boolean", example=false),
 * @OA\Property(property="message", type="string", example="Akses ditolak")
 * )
 *
 * @OA\Schema(
 * schema="ErrorNotFound",
 * title="Error Not Found",
 * @OA\Property(property="success", type="boolean", example=false),
 * @OA\Property(property="message", type="string", example="Data tidak ditemukan")
 * )
 *
 * @OA\Schema(
 * schema="SuccessMessage",
 * title="Success Message Response",
 * @OA\Property(property="success", type="boolean", example=true),
 * @OA\Property(property="message", type="string", example="Operasi berhasil")
 * )
 *
 * @OA\Schema(
 * schema="Program",
 * title="Program Studi",
 * @OA\Property(property="id_program", type="integer", example=1),
 * @OA\Property(property="name_program", type="string", example="Teknik Informatika"),
 * @OA\Property(property="code_program", type="string", example="TI"),
 * @OA\Property(property="is_active", type="boolean", example=true)
 * )
 *
 * @OA\Schema(
 * schema="ApplicantProfileResource",
 * title="Profil Pendaftar",
 * @OA\Property(property="id_profile", type="integer", example=1),
 * @OA\Property(property="id_user", type="integer", example=1),
 * @OA\Property(property="registration_number", type="string", example="REG-2025-0001"),
 * @OA\Property(property="registration_status", type="string", example="draft"),
 * @OA\Property(property="full_name", type="string", example="Nindya Pendaftar"),
 * @OA\Property(property="nik", type="string", example="3270000000000001")
 * )
 *
 * @OA\Schema(
 * schema="DocumentType",
 * title="Tipe Dokumen",
 * @OA\Property(property="id_document_type", type="integer", example=1),
 * @OA\Property(property="document_name", type="string", example="KTP"),
 * @OA\Property(property="description", type="string", example="Kartu Tanda Penduduk"),
 * @OA\Property(property="is_mandatory", type="boolean", example=true)
 * )
 *
 * @OA\Schema(
 * schema="ApplicantDocumentResource",
 * title="Dokumen Pendaftar",
 * @OA\Property(property="id_document", type="integer", example=1),
 * @OA\Property(property="id_profile", type="integer", example=1),
 * @OA\Property(property="id_document_type", type="integer", example=1),
 * @OA\Property(property="file_url", type="string", example="http://.../storage/documents/1/file.pdf"),
 * @OA\Property(property="verification_status", type="string", example="pending")
 * )
 *
 * @OA\Schema(
 * schema="GuardianResource",
 * title="Wali Pendaftar",
 * @OA\Property(property="id_guardian", type="integer", example=1),
 * @OA\Property(property="id_profile", type="integer", example=1),
 * @OA\Property(property="relationship_type", type="string", example="Father"),
 * @OA\Property(property="full_name", type="string", example="Nama Ayah")
 * )
 *
 * @OA\Schema(
 * schema="StatisticsResponse",
 * title="Respon Statistik",
 * @OA\Property(property="total_pendaftar", type="integer", example=10),
 * @OA\Property(property="pendaftar_by_status", type="object", example={"draft": 5, "submitted": 5}),
 * @OA\Property(property="pendaftar_by_gender", type="object", example={"Laki-laki": 6, "Perempuan": 4})
 * )
 */
class AuthController extends Controller
{
    /**
     * @OA\Post(
     * path="/api/register",
     * tags={"1. Autentikasi"},
     * summary="Register user baru sebagai 'pendaftar'",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name","email","password","password_confirmation","g-recaptcha-response"},
     * @OA\Property(property="name", type="string", example="Nindya Pendaftar"),
     * @OA\Property(property="email", type="string", format="email", example="pendaftar@example.com"),
     * @OA\Property(property="password", type="string", format="password", example="password123"),
     * @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
     * @OA\Property(property="g-recaptcha-response", type="string", example="token-dari-google")
     * )
     * ),
     * @OA\Response(
     * response=201,
     * description="Registrasi Berhasil",
     * @OA\JsonContent(ref="#/components/schemas/LoginSuccessResponse")
     * ),
     * @OA\Response(
     * response=422,
     * description="Validasi gagal (misal: email sudah ada, captcha salah)",
     * @OA\JsonContent(ref="#/components/schemas/ErrorValidation")
     * )
     * )
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pendaftar',
                'is_active' => true,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil',
                'data' => [
                    'user' => new UserResource($user),
                    'token' => $token,
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan registrasi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/login",
     * tags={"1. Autentikasi"},
     * summary="Login user (Pendaftar, Admin, Manager)",
     * description="Mengembalikan data user dan Bearer Token.",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"email","password","g-recaptcha-response"},
     * @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     * @OA\Property(property="password", type="string", format="password", example="password123"),
     * @OA\Property(property="g-recaptcha-response", type="string", example="token-dari-google")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Login Berhasil",
     * @OA\JsonContent(ref="#/components/schemas/LoginSuccessResponse")
     * ),
     * @OA\Response(
     * response=401,
     * description="Email atau password salah",
     * @OA\JsonContent(ref="#/components/schemas/ErrorUnauthorized")
     * ),
     * @OA\Response(
     * response=422,
     * description="Validasi gagal (misal: email kosong, captcha salah)",
     * @OA\JsonContent(ref="#/components/schemas/ErrorValidation")
     * )
     * )
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email atau password salah',
                ], 401);
            }

            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda belum diaktifkan',
                ], 403);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'user' => new UserResource($user),
                    'token' => $token,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan login',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Get(
     * path="/api/user",
     * tags={"1. Autentikasi"},
     * summary="Get data user yang sedang login",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Data user berhasil diambil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="data", ref="#/components/schemas/UserResource")
     * )
     * ),
     * @OA\Response(
     * response=401,
     * description="Unauthenticated"
     * )
     * )
     */
    public function user(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            return response()->json([
                'success' => true,
                'data' => new UserResource($user),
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
     * @OA\Post(
     * path="/api/logout",
     * tags={"1. Autentikasi"},
     * summary="Logout user",
     * security={{"sanctum":{}}},
     * @OA\Response(
     * response=200,
     * description="Logout berhasil",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="message", type="string", example="Logout berhasil")
     * )
     * )
     * )
     */
    public function logout(): JsonResponse
    {
        try {
            auth('sanctum')->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan logout',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/forgot-password",
     * tags={"1. Autentikasi"},
     * summary="Kirim token 6 digit ke email user",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"email"},
     * @OA\Property(property="email", type="string", format="email", example="userlupa@example.com")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Email terkirim",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="message", type="string", example="Email reset password telah dikirim.")
     * )
     * ),
     * @OA\Response(
     * response=422,
     * description="Email tidak terdaftar",
     * @OA\JsonContent(ref="#/components/schemas/ErrorValidation")
     * )
     * )
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $token = str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                [
                    'token' => $token,
                    'created_at' => Carbon::now()
                ]
            );

            $user = User::where('email', $request->email)->first();
            $user->notify(new PasswordResetNotification($token));

            return response()->json([
                'success' => true,
                'message' => 'Email reset password telah dikirim.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email reset password.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/reset-password",
     * tags={"1. Autentikasi"},
     * summary="Reset password dengan token 6 digit",
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"email", "token", "password", "password_confirmation"},
     * @OA\Property(property="email", type="string", format="email", example="userlupa@example.com"),
     * @OA\Property(property="token", type="string", example="123456"),
     * @OA\Property(property="password", type="string", format="password", example="passwordbaru123"),
     * @OA\Property(property="password_confirmation", type="string", format="password", example="passwordbaru123")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Password berhasil direset",
     * @OA\JsonContent(
     * @OA\Property(property="success", type="boolean", example=true),
     * @OA\Property(property="message", type="string", example="Password berhasil direset.")
     * )
     * ),
     * @OA\Response(
     * response=422,
     * description="Token tidak valid atau data tidak sesuai",
     * @OA\JsonContent(ref="#/components/schemas/ErrorValidation")
     * )
     * )
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $resetRecord = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->where('token', $request->token)
                ->first();

            if (!$resetRecord || Carbon::parse($resetRecord->created_at)->addMinutes(60)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid atau sudah kedaluwarsa.',
                ], 422);
            }

            $user = User::where('email', $request->email)->first();
            $user->password = Hash::make($request->password);
            $user->save();

            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mereset password.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    /**
     * @OA\Post(
     * path="/api/change-password",
     * tags={"1. Autentikasi"},
     * summary="Ubah password user yang sedang login",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"current_password","password","password_confirmation"},
     * @OA\Property(property="current_password", type="string", format="password", example="passwordlama123"),
     * @OA\Property(property="password", type="string", format="password", example="passwordbaru123"),
     * @OA\Property(property="password_confirmation", type="string", format="password", example="passwordbaru123")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Password berhasil diubah",
     * @OA\JsonContent(ref="#/components/schemas/SuccessMessage")
     * ),
     * @OA\Response(
     * response=422,
     * description="Password lama salah atau validasi gagal",
     * @OA\JsonContent(ref="#/components/schemas/ErrorValidation")
     * ),
     * @OA\Response(
     * response=401,
     * description="Unauthenticated"
     * )
     * )
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            // Cek password lama
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama tidak sesuai.',
                ], 422);
            }

            // Update password baru
            $user->password = Hash::make($request->password);
            $user->save();

            // Optional: hapus semua token lama (force logout di semua device)
            // $user->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah.',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah password.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * @OA\Post(
     * path="/api/change-email",
     * tags={"1. Autentikasi"},
     * summary="Ubah email user yang sedang login",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"email","password"},
     * @OA\Property(property="email", type="string", format="email", example="emailbaru@example.com"),
     * @OA\Property(property="password", type="string", format="password", example="password123")
     * )
     * ),
     * @OA\Response(
     * response=200,
     * description="Email berhasil diubah",
     * @OA\JsonContent(ref="#/components/schemas/SuccessMessage")
     * ),
     * @OA\Response(
     * response=422,
     * description="Password salah atau email sudah digunakan",
     * @OA\JsonContent(ref="#/components/schemas/ErrorValidation")
     * ),
     * @OA\Response(
     * response=401,
     * description="Unauthenticated"
     * )
     * )
     */
    public function changeEmail(ChangeEmailRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();

            // Cek password untuk verifikasi
            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah.',
                ], 422);
            }

            // Update email
            $user->email = $request->email;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Email berhasil diubah.',
                'data' => [
                    'user' => new UserResource($user),
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah email.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}