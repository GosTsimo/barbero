<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Barber;
use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PortfolioImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Barber $barber;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test user
        $this->user = User::factory()->create([
            'email' => 'barber@test.com',
            'role' => 'barber',
        ]);

        // Create test barber
        $this->barber = Barber::factory()->create([
            'id_user' => $this->user->id,
        ]);
    }

    /**
     * Test portfolio creation with base64 image
     */
    public function test_portfolio_creation_with_base64_image()
    {
        // Arrange: Create a small valid base64 image (1x1 red pixel PNG)
        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';

        $portfolioData = [
            'title' => 'Test Portfolio',
            'description' => 'Test description',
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
        $response->assertJsonPath('data.title', 'Test Portfolio');

        // Verify main_image is a URL, not base64
        $mainImage = $response->json('data.main_image');
        $this->assertNotStringStartsWith('data:', $mainImage);
        $this->assertTrue(
            filter_var($mainImage, FILTER_VALIDATE_URL) !== false ||
            $mainImage === '',
            "main_image should be a valid URL or empty string, got: {$mainImage}"
        );

        // Verify portfolio was saved to database
        $this->assertDatabaseHas('portfolios', [
            'id_barber' => $this->barber->id,
            'title' => 'Test Portfolio',
        ]);
    }

    /**
     * Test portfolio creation with URL image (should not upload again)
     */
    public function test_portfolio_creation_with_url_image()
    {
        // Arrange: Use a regular URL instead of base64
        $imageUrl = 'https://example.com/image.jpg';

        $portfolioData = [
            'title' => 'Test Portfolio with URL',
            'description' => 'Test with existing URL',
            'category' => 'color',
            'images' => [
                [
                    'url' => $imageUrl,
                    'is_main' => true,
                    'order' => 0,
                ]
            ],
        ];

        // Act: Send portfolio creation request
        $response = $this->actingAs($this->user)
            ->postJson("/api/barbers/{$this->barber->id}/portfolios", $portfolioData);

        // Assert: Should work with URL
        $response->assertStatus(201);
        $response->assertJsonPath('success', true);

        // Verify URL is preserved (not re-uploaded)
        $mainImage = $response->json('data.main_image');
        $this->assertEquals($imageUrl, $mainImage);
    }

    /**
     * Test portfolio creation with multiple base64 images
     */
    public function test_portfolio_creation_with_multiple_base64_images()
    {
        // Arrange: Multiple base64 images
        $base64Image1 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';
        $base64Image2 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';

        $portfolioData = [
            'title' => 'Test Portfolio Multiple Images',
            'description' => 'Test with multiple base64 images',
            'category' => 'color',
            'images' => [
                [
                    'url' => $base64Image1,
                    'is_main' => true,
                    'order' => 0,
                ],
                [
                    'url' => $base64Image2,
                    'is_main' => false,
                    'order' => 1,
                ]
            ],
        ];

        // Act: Send portfolio creation request
        $response = $this->actingAs($this->user)
            ->postJson("/api/barbers/{$this->barber->id}/portfolios", $portfolioData);

        // Assert: Portfolio should be created
        $response->assertStatus(201);
        $response->assertJsonPath('success', true);

        // Verify portfolio exists
        $portfolio = Portfolio::latest()->first();
        $this->assertNotNull($portfolio);
        $this->assertEquals('Test Portfolio Multiple Images', $portfolio->title);

        // Verify portfolio images are created
        $this->assertCount(2, $portfolio->images);

        // Verify all images have valid URLs
        foreach ($portfolio->images as $image) {
            $this->assertNotStringStartsWith('data:', $image->image_url);
            $this->assertTrue(
                filter_var($image->image_url, FILTER_VALIDATE_URL) !== false,
                "image_url should be a valid URL, got: {$image->image_url}"
            );
        }
    }

    /**
     * Test error handling for invalid base64
     */
    public function test_portfolio_creation_with_invalid_base64()
    {
        // Arrange: Invalid base64 data
        $portfolioData = [
            'title' => 'Test Portfolio Invalid Base64',
            'description' => 'Test with invalid base64',
            'category' => 'color',
            'images' => [
                [
                    'url' => 'data:image/png;base64,INVALID!!!BASE64@@@',
                    'is_main' => true,
                    'order' => 0,
                ]
            ],
        ];

        // Act: Send portfolio creation request
        $response = $this->actingAs($this->user)
            ->postJson("/api/barbers/{$this->barber->id}/portfolios", $portfolioData);

        // Assert: Should handle error gracefully
        // Either returns error or creates portfolio with empty main_image
        if ($response->status() === 500) {
            // Server error - Cloudinary upload failed
            $response->assertJsonPath('success', false);
        } else if ($response->status() === 201) {
            // Portfolio created despite error
            $mainImage = $response->json('data.main_image');
            $this->assertEquals('', $mainImage);
        }
    }
}
