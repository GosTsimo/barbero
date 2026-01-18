<?php

namespace App\Http\Controllers;

use App\Services\CloudinaryService;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PortfolioImageController extends Controller
{
    protected CloudinaryService $cloudinaryService;

    public function __construct(CloudinaryService $cloudinaryService)
    {
        $this->cloudinaryService = $cloudinaryService;
    }

    /**
     * Upload images to Cloudinary for a portfolio
     * POST /api/portfolio/{portfolioId}/images
     *
     * @param int $portfolioId
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadImages(int $portfolioId, Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Find portfolio
            $portfolio = Portfolio::find($portfolioId);

            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error_code' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check authorization - user must be the barber who owns the portfolio
            if ($user->id_barber !== $portfolio->barber_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non autorisé à modifier ce portfolio',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            // Validate request
            $validator = Validator::make($request->all(), [
                'images' => 'required|array|min:1|max:10',
                'images.*' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:10240', // 10MB max
            ], [
                'images.required' => 'Au moins une image est requise',
                'images.array' => 'Le format des images est invalide',
                'images.min' => 'Au moins une image est requise',
                'images.max' => 'Maximum 10 images par upload',
                'images.*.image' => 'Le fichier doit être une image',
                'images.*.mimes' => 'Format accepté: jpeg, jpg, png, webp, gif',
                'images.*.max' => 'Taille maximum: 10MB par image',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'error_code' => 'VALIDATION_ERROR',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $uploadedImages = [];
            $errors = [];

            // Get current max sort order
            $maxOrder = PortfolioImage::where('portfolio_id', $portfolioId)->max('sort_order') ?? 0;

            foreach ($request->file('images') as $index => $file) {
                $result = $this->cloudinaryService->uploadImage($file, 'portfolio', [
                    'public_id' => "portfolio_{$portfolioId}_" . time() . "_{$index}",
                ]);

                if ($result['success']) {
                    // Save to database
                    $portfolioImage = PortfolioImage::create([
                        'portfolio_id' => $portfolioId,
                        'image_url' => $result['url'],
                        'public_id' => $result['public_id'],
                        'thumbnail_url' => $result['thumbnail_url'] ?? null,
                        'medium_url' => $result['medium_url'] ?? null,
                        'width' => $result['width'] ?? null,
                        'height' => $result['height'] ?? null,
                        'size' => $result['size'] ?? null,
                        'format' => $result['format'] ?? null,
                        'sort_order' => $maxOrder + $index + 1,
                    ]);

                    $uploadedImages[] = [
                        'id' => $portfolioImage->id,
                        'url' => $result['url'],
                        'thumbnail_url' => $result['thumbnail_url'],
                        'medium_url' => $result['medium_url'],
                        'public_id' => $result['public_id'],
                        'order' => $portfolioImage->sort_order,
                    ];
                } else {
                    $errors[] = [
                        'index' => $index,
                        'error' => $result['error'],
                    ];
                }
            }

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_images_uploaded',
                'table_name' => 'portfolio_images',
                'record_id' => $portfolioId,
                'changes' => json_encode([
                    'uploaded_count' => count($uploadedImages),
                    'errors_count' => count($errors),
                ]),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => count($uploadedImages) . ' image(s) uploadée(s) avec succès',
                'data' => [
                    'images' => $uploadedImages,
                    'errors' => $errors,
                ],
            ], 201);

        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_images_upload_error',
                'table_name' => 'portfolio_images',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload des images',
                'error_code' => 'UPLOAD_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload a single image via base64
     * POST /api/portfolio/{portfolioId}/images/base64
     *
     * @param int $portfolioId
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadBase64(int $portfolioId, Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Find portfolio
            $portfolio = Portfolio::find($portfolioId);

            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error_code' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check authorization
            if ($user->id_barber !== $portfolio->barber_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non autorisé à modifier ce portfolio',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            // Validate request
            $validator = Validator::make($request->all(), [
                'image' => 'required|string',
                'order' => 'nullable|integer|min:1',
            ], [
                'image.required' => 'L\'image base64 est requise',
                'image.string' => 'Le format de l\'image est invalide',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'error_code' => 'VALIDATION_ERROR',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Upload to Cloudinary
            $result = $this->cloudinaryService->uploadBase64(
                $request->input('image'),
                'portfolio',
                [
                    'public_id' => "portfolio_{$portfolioId}_" . time(),
                ]
            );

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'upload de l\'image',
                    'error_code' => 'CLOUDINARY_ERROR',
                    'error' => $result['error'],
                ], 500);
            }

            // Get order
            $maxOrder = PortfolioImage::where('portfolio_id', $portfolioId)->max('sort_order') ?? 0;
            $order = $request->input('order', $maxOrder + 1);

            // Save to database
            $portfolioImage = PortfolioImage::create([
                'portfolio_id' => $portfolioId,
                'image_url' => $result['url'],
                'public_id' => $result['public_id'],
                'thumbnail_url' => $result['thumbnail_url'] ?? null,
                'medium_url' => $result['medium_url'] ?? null,
                'width' => $result['width'] ?? null,
                'height' => $result['height'] ?? null,
                'size' => $result['size'] ?? null,
                'format' => $result['format'] ?? null,
                'sort_order' => $order,
            ]);

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_image_uploaded',
                'table_name' => 'portfolio_images',
                'record_id' => $portfolioImage->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image uploadée avec succès',
                'data' => [
                    'id' => $portfolioImage->id,
                    'url' => $result['url'],
                    'thumbnail_url' => $result['thumbnail_url'],
                    'medium_url' => $result['medium_url'],
                    'public_id' => $result['public_id'],
                    'order' => $portfolioImage->sort_order,
                ],
            ], 201);

        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'portfolio_image_upload_error',
                'table_name' => 'portfolio_images',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload de l\'image',
                'error_code' => 'UPLOAD_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete an image from portfolio
     * DELETE /api/portfolio/{portfolioId}/images/{imageId}
     *
     * @param int $portfolioId
     * @param int $imageId
     * @return JsonResponse
     */
    public function deleteImage(int $portfolioId, int $imageId): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Find portfolio
            $portfolio = Portfolio::find($portfolioId);

            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error_code' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check authorization
            if ($user->id_barber !== $portfolio->barber_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non autorisé à modifier ce portfolio',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            // Find image
            $image = PortfolioImage::where('portfolio_id', $portfolioId)
                ->where('id', $imageId)
                ->first();

            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image non trouvée',
                    'error_code' => 'IMAGE_NOT_FOUND',
                ], 404);
            }

            // Delete from Cloudinary if public_id exists
            if ($image->public_id) {
                $this->cloudinaryService->deleteImage($image->public_id);
            }

            // Delete from database
            $image->delete();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_image_deleted',
                'table_name' => 'portfolio_images',
                'record_id' => $imageId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image supprimée avec succès',
                'data' => null,
            ], 200);

        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'portfolio_image_delete_error',
                'table_name' => 'portfolio_images',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'image',
                'error_code' => 'DELETE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reorder images in a portfolio
     * PUT /api/portfolio/{portfolioId}/images/reorder
     *
     * @param int $portfolioId
     * @param Request $request
     * @return JsonResponse
     */
    public function reorderImages(int $portfolioId, Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Find portfolio
            $portfolio = Portfolio::find($portfolioId);

            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error_code' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check authorization
            if ($user->id_barber !== $portfolio->barber_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non autorisé à modifier ce portfolio',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            // Validate request
            $validator = Validator::make($request->all(), [
                'order' => 'required|array',
                'order.*.id' => 'required|integer|exists:portfolio_images,id',
                'order.*.position' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'error_code' => 'VALIDATION_ERROR',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Update order
            foreach ($request->input('order') as $item) {
                PortfolioImage::where('id', $item['id'])
                    ->where('portfolio_id', $portfolioId)
                    ->update(['sort_order' => $item['position']]);
            }

            // Get updated images
            $images = PortfolioImage::where('portfolio_id', $portfolioId)
                ->orderBy('sort_order')
                ->get(['id', 'image_url', 'thumbnail_url', 'medium_url', 'sort_order']);

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_images_reordered',
                'table_name' => 'portfolio_images',
                'record_id' => $portfolioId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ordre des images mis à jour',
                'data' => [
                    'images' => $images,
                ],
            ], 200);

        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'portfolio_images_reorder_error',
                'table_name' => 'portfolio_images',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réorganisation des images',
                'error_code' => 'REORDER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload images via barber endpoint (alternative route)
     * POST /api/barbers/{barberId}/portfolio/upload-images
     *
     * @param int $barberId
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadImagesFromBarber(int $barberId, Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Verify user is the barber
            if ($user->id_barber !== $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non autorisé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            // Get portfolio ID from request
            $validator = Validator::make($request->all(), [
                'portfolio_id' => 'required|integer|exists:portfolios,id',
                'images' => 'required|array|min:1|max:10',
                'images.*' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
            ], [
                'portfolio_id.required' => 'L\'ID du portfolio est requis',
                'portfolio_id.exists' => 'Portfolio non trouvé',
                'images.required' => 'Au moins une image est requise',
                'images.array' => 'Le format des images est invalide',
                'images.min' => 'Au moins une image est requise',
                'images.max' => 'Maximum 10 images par upload',
                'images.*.image' => 'Le fichier doit être une image',
                'images.*.mimes' => 'Format accepté: jpeg, jpg, png, webp, gif',
                'images.*.max' => 'Taille maximum: 10MB par image',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'error_code' => 'VALIDATION_ERROR',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $portfolioId = $request->input('portfolio_id');
            $portfolio = Portfolio::find($portfolioId);

            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error_code' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Verify portfolio belongs to barber
            if ($portfolio->barber_id !== $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce portfolio ne vous appartient pas',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $uploadedImages = [];
            $errors = [];

            // Get current max sort order
            $maxOrder = PortfolioImage::where('portfolio_id', $portfolioId)->max('sort_order') ?? 0;

            foreach ($request->file('images') as $index => $file) {
                $result = $this->cloudinaryService->uploadImage($file, 'portfolio', [
                    'public_id' => "portfolio_{$portfolioId}_" . time() . "_{$index}",
                ]);

                if ($result['success']) {
                    // Save to database
                    $portfolioImage = PortfolioImage::create([
                        'portfolio_id' => $portfolioId,
                        'image_url' => $result['url'],
                        'public_id' => $result['public_id'],
                        'thumbnail_url' => $result['thumbnail_url'] ?? null,
                        'medium_url' => $result['medium_url'] ?? null,
                        'width' => $result['width'] ?? null,
                        'height' => $result['height'] ?? null,
                        'size' => $result['size'] ?? null,
                        'format' => $result['format'] ?? null,
                        'sort_order' => $maxOrder + $index + 1,
                    ]);

                    $uploadedImages[] = [
                        'id' => $portfolioImage->id,
                        'url' => $result['url'],
                        'thumbnail_url' => $result['thumbnail_url'],
                        'medium_url' => $result['medium_url'],
                        'public_id' => $result['public_id'],
                        'order' => $portfolioImage->sort_order,
                    ];
                } else {
                    $errors[] = [
                        'index' => $index,
                        'error' => $result['error'],
                    ];
                }
            }

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_images_uploaded',
                'table_name' => 'portfolio_images',
                'record_id' => $portfolioId,
                'changes' => json_encode([
                    'uploaded_count' => count($uploadedImages),
                    'errors_count' => count($errors),
                ]),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => count($uploadedImages) . ' image(s) uploadée(s) avec succès',
                'data' => [
                    'images' => $uploadedImages,
                    'errors' => $errors,
                ],
            ], 201);

        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'portfolio_images_upload_error',
                'table_name' => 'portfolio_images',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload des images',
                'error_code' => 'UPLOAD_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
