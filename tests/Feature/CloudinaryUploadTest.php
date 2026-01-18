<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Barber;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CloudinaryUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Barber $barber;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'barber@test.com',
            'role' => 'barber',
        ]);

        $this->barber = Barber::factory()->create([
            'id_user' => $this->user->id,
        ]);
    }

    /**
     * Test: Portfolio creation with Cloudinary image upload
     * MUST use Cloudinary - no fallback allowed
     */
    public function test_portfolio_creation_requires_cloudinary()
    {
        // Arrange: Small base64 image
        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';

        $portfolioData = [
            'title' => 'Cloudinary Test Portfolio',
            'description' => 'Testing Cloudinary upload requirement',
            'category' => 'color',
            'style' => 'modern',
            'images' => [
                [
                    'url' => $base64Image,
                    'is_main' => true,
                    'order' => 0,
                ]
            ],
        ];

        // Act: Send portfolio creation request
        $response = $this->actingAs($this->user)
            ->postJson("/api/barbers/{$this->barber->id}/portfolios", $portfolioData);

        // Assert: Portfolio should be created successfully
        $response->assertStatus(201);
        $response->assertJsonPath('success', true);

        // Verify main_image is a Cloudinary URL (NOT base64, NOT local)
        $mainImage = $response->json('data.main_image');
        
        // Must be a valid URL
        $this->assertNotEmpty($mainImage, 'main_image must not be empty');
        $this->assertTrue(
            filter_var($mainImage, FILTER_VALIDATE_URL) !== false,
            "main_image must be a valid URL, got: $mainImage"
        );

        // Must NOT be base64
        $this->assertStringNotStartsWith(
            'data:',
            $mainImage,
            'main_image must NOT be base64 encoded'
        );

        // Must NOT be local storage
        $this->assertStringNotContainsEqual(
            '/storage/',
            $mainImage,
            'main_image must NOT be local storage'
        );

        // Should be Cloudinary
        $this->assertStringContainsEqual(
            'cloudinary.com',
            $mainImage,
            'main_image MUST be from Cloudinary'
        );

        \Log::info('✅ Portfolio creation test PASSED - Image is on Cloudinary', [
            'main_image' => $mainImage,
        ]);
    }

    /**
     * Test: Portfolio with multiple Cloudinary images
     */
    public function test_portfolio_with_multiple_cloudinary_images()
    {
        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';

        $portfolioData = [
            'title' => 'Multiple Images Test',
            'description' => 'Testing multiple Cloudinary images',
            'category' => 'cut',
            'images' => [
                ['url' => $base64Image, 'is_main' => true, 'order' => 0],
                ['url' => $base64Image, 'is_main' => false, 'order' => 1],
                ['url' => $base64Image, 'is_main' => false, 'order' => 2],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->postJson("/api/barbers/{$this->barber->id}/portfolios", $portfolioData);

        $response->assertStatus(201);

        // Verify all images are on Cloudinary
        $portfolio = $response->json('data');
        $this->assertStringContainsEqual('cloudinary.com', $portfolio['main_image']);

        // Verify images in DB
        $images = \DB::table('portfolio_images')
            ->where('portfolio_id', $portfolio['id'])
            ->get();

        $this->assertCount(3, $images);

        foreach ($images as $image) {
            // Each image must be on Cloudinary
            $this->assertStringContainsEqual(
                'cloudinary.com',
                $image->image_url,
                "Image $image->id must be on Cloudinary"
            );

            // Must NOT be base64
            $this->assertStringNotStartsWith(
                'data:',
                $image->image_url,
                "Image $image->id must NOT be base64"
            );
        }

        \Log::info('✅ Multiple images test PASSED - All images on Cloudinary', [
            'count' => count($images),
        ]);
    }

    /**
     * Test: Portfolio creation fails if Cloudinary is down
     * (This test will only work if Cloudinary is actually down)
     */
    public function test_portfolio_creation_fails_without_cloudinary()
    {
        // Skip this test if Cloudinary is available
        if ($this->isCloudinaryAvailable()) {
            $this->markTestSkipped('Cloudinary is available - test skipped');
        }

        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';

        $portfolioData = [
            'title' => 'Test Portfolio',
            'description' => 'Test',
            'category' => 'color',
            'images' => [
                [
                    'url' => $base64Image,
                    'is_main' => true,
                    'order' => 0,
                ]
            ],
        ];

        // Act: Should fail
        $response = $this->actingAs($this->user)
            ->postJson("/api/barbers/{$this->barber->id}/portfolios", $portfolioData);

        // Assert: Should return error
        $this->assertFalse($response->json('success'));
        $this->assertStringContainsEqual('cloudinary', strtolower($response->json('error') ?? ''));
    }

    /**
     * Helper: Check if Cloudinary is available
     */
    private function isCloudinaryAvailable(): bool
    {
        try {
            $cloudinaryUrl = config('cloudinary.cloud_name');
            return !empty($cloudinaryUrl);
        } catch (\Exception $e) {
            return false;
        }
    }
}
