#!/bin/bash

# Portfolio Image Upload Testing Script
# This script helps test the portfolio creation endpoint with base64 images

# Configuration
API_BASE_URL="${API_BASE_URL:-http://localhost:8000}"
BARBER_ID="${BARBER_ID:-1}"
AUTH_TOKEN="${AUTH_TOKEN:-}"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_info() {
    echo -e "${BLUE}ℹ ${1}${NC}"
}

print_success() {
    echo -e "${GREEN}✓ ${1}${NC}"
}

print_error() {
    echo -e "${RED}✗ ${1}${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ ${1}${NC}"
}

# Check if required variables are set
if [ -z "$AUTH_TOKEN" ]; then
    print_error "AUTH_TOKEN environment variable is not set"
    echo "Usage: AUTH_TOKEN=your_token BARBER_ID=1 ./test_portfolio_upload.sh"
    exit 1
fi

print_info "Testing Portfolio Image Upload with Base64 Images"
print_info "=================================================="
print_info "API Base URL: $API_BASE_URL"
print_info "Barber ID: $BARBER_ID"
print_info ""

# Test 1: Simple base64 image
print_info "Test 1: Creating portfolio with single base64 image..."

# Using a small 1x1 pixel PNG encoded in base64
BASE64_IMAGE="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg=="

RESPONSE=$(curl -s -X POST "$API_BASE_URL/api/barbers/$BARBER_ID/portfolios" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $AUTH_TOKEN" \
  -d '{
    "title": "Test Portfolio - Base64 Image",
    "description": "Portfolio created with base64 image for testing",
    "category": "color",
    "style": "modern",
    "images": [
      {
        "url": "'"$BASE64_IMAGE"'",
        "is_main": true,
        "order": 0
      }
    ]
  }')

# Check response
if echo "$RESPONSE" | grep -q '"success":true'; then
    print_success "Portfolio created successfully"
    
    # Extract main_image from response
    MAIN_IMAGE=$(echo "$RESPONSE" | grep -o '"main_image":"[^"]*' | sed 's/"main_image":"//')
    PORTFOLIO_ID=$(echo "$RESPONSE" | grep -o '"id":[0-9]*' | head -1 | sed 's/"id"://')
    
    print_success "Portfolio ID: $PORTFOLIO_ID"
    print_success "Main Image URL: $MAIN_IMAGE"
    
    # Verify it's not base64
    if [[ "$MAIN_IMAGE" == data:* ]]; then
        print_error "ERROR: main_image is still base64 encoded!"
        exit 1
    else
        print_success "✓ main_image is properly converted to URL"
    fi
elif echo "$RESPONSE" | grep -q '"success":false'; then
    print_error "Portfolio creation failed"
    echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
    exit 1
else
    print_error "Unexpected response"
    echo "$RESPONSE"
    exit 1
fi

print_info ""

# Test 2: Multiple images
print_info "Test 2: Creating portfolio with multiple base64 images..."

RESPONSE=$(curl -s -X POST "$API_BASE_URL/api/barbers/$BARBER_ID/portfolios" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $AUTH_TOKEN" \
  -d '{
    "title": "Test Portfolio - Multiple Images",
    "description": "Portfolio with multiple base64 images",
    "category": "cut",
    "style": "fade",
    "images": [
      {
        "url": "'"$BASE64_IMAGE"'",
        "is_main": true,
        "order": 0
      },
      {
        "url": "'"$BASE64_IMAGE"'",
        "is_main": false,
        "order": 1
      },
      {
        "url": "'"$BASE64_IMAGE"'",
        "is_main": false,
        "order": 2
      }
    ]
  }')

if echo "$RESPONSE" | grep -q '"success":true'; then
    print_success "Portfolio with multiple images created successfully"
    PORTFOLIO_ID=$(echo "$RESPONSE" | grep -o '"id":[0-9]*' | head -1 | sed 's/"id"://')
    IMAGE_COUNT=$(echo "$RESPONSE" | grep -o '"image_url"' | wc -l)
    print_success "Portfolio ID: $PORTFOLIO_ID"
    print_success "Images created: $IMAGE_COUNT"
else
    print_error "Failed to create portfolio with multiple images"
    echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
    exit 1
fi

print_info ""

# Test 3: Mixed URLs and base64
print_info "Test 3: Creating portfolio with mixed URLs and base64..."

RESPONSE=$(curl -s -X POST "$API_BASE_URL/api/barbers/$BARBER_ID/portfolios" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $AUTH_TOKEN" \
  -d '{
    "title": "Test Portfolio - Mixed Images",
    "description": "Portfolio with mixed URLs and base64",
    "category": "color",
    "images": [
      {
        "url": "'"$BASE64_IMAGE"'",
        "is_main": true,
        "order": 0
      },
      {
        "url": "https://via.placeholder.com/300x300.jpg?text=Test+Image",
        "is_main": false,
        "order": 1
      }
    ]
  }')

if echo "$RESPONSE" | grep -q '"success":true'; then
    print_success "Portfolio with mixed images created successfully"
else
    print_error "Failed to create portfolio with mixed images"
    echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
    exit 1
fi

print_info ""
print_success "All tests completed successfully!"
print_info ""
print_info "Next steps:"
print_info "1. Check the logs: tail -f storage/logs/laravel.log"
print_info "2. Query the database: SELECT id, main_image FROM portfolios ORDER BY id DESC LIMIT 5;"
print_info "3. Verify images are URLs, not base64 data"
