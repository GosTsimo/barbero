#!/bin/bash

# ============================================================================
# Test Script for Available Slots API
# Usage: ./test_available_slots_api.sh [salon_id] [service_id] [barber_id] [date]
# ============================================================================

# Configuration
BASE_URL="${BASE_URL:-https://barbero-api.herokuapp.com}"
SALON_ID="${1:-12}"
SERVICE_ID="${2:-15}"
BARBER_ID="${3:-6}"
DATE="${4:-2026-02-04}"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}============================================================================${NC}"
echo -e "${BLUE}Available Slots API Test${NC}"
echo -e "${BLUE}============================================================================${NC}"
echo ""

# Display parameters
echo -e "${YELLOW}Test Parameters:${NC}"
echo "  Base URL: $BASE_URL"
echo "  Salon ID: $SALON_ID"
echo "  Service ID: $SERVICE_ID"
echo "  Barber ID: $BARBER_ID"
echo "  Date: $DATE"
echo ""

# Test 1: Valid Request
echo -e "${BLUE}[TEST 1] Valid Request${NC}"
echo "Request: GET $BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=$DATE"
echo ""

RESPONSE=$(curl -s -X GET \
  "$BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=$DATE" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json")

echo -e "${GREEN}Response:${NC}"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
echo ""
echo "---"
echo ""

# Test 2: Missing Date Parameter
echo -e "${BLUE}[TEST 2] Missing Date Parameter (should fail with 422)${NC}"
echo "Request: GET $BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots"
echo ""

RESPONSE=$(curl -s -X GET \
  "$BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json")

echo -e "${GREEN}Response:${NC}"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
echo ""
echo "---"
echo ""

# Test 3: Past Date (should fail with 422)
echo -e "${BLUE}[TEST 3] Past Date (should fail with 422)${NC}"
echo "Request: GET $BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=2020-01-01"
echo ""

RESPONSE=$(curl -s -X GET \
  "$BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=2020-01-01" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json")

echo -e "${GREEN}Response:${NC}"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
echo ""
echo "---"
echo ""

# Test 4: Non-existent Salon (should fail with 404)
echo -e "${BLUE}[TEST 4] Non-existent Salon (should fail with 404)${NC}"
echo "Request: GET $BASE_URL/api/v1/client/salons/99999/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=$DATE"
echo ""

RESPONSE=$(curl -s -X GET \
  "$BASE_URL/api/v1/client/salons/99999/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=$DATE" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json")

echo -e "${GREEN}Response:${NC}"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
echo ""
echo "---"
echo ""

# Test 5: Non-existent Barber (should fail with 404)
echo -e "${BLUE}[TEST 5] Non-existent Barber (should fail with 404)${NC}"
echo "Request: GET $BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/99999/available-slots?date=$DATE"
echo ""

RESPONSE=$(curl -s -X GET \
  "$BASE_URL/api/v1/client/salons/$SALON_ID/services/$SERVICE_ID/barbers/99999/available-slots?date=$DATE" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json")

echo -e "${GREEN}Response:${NC}"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
echo ""
echo "---"
echo ""

# Test 6: Legacy Route
echo -e "${BLUE}[TEST 6] Legacy Route (v1/salons)${NC}"
echo "Request: GET $BASE_URL/api/v1/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=$DATE"
echo ""

RESPONSE=$(curl -s -X GET \
  "$BASE_URL/api/v1/salons/$SALON_ID/services/$SERVICE_ID/barbers/$BARBER_ID/available-slots?date=$DATE" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json")

echo -e "${GREEN}Response:${NC}"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"
echo ""

echo -e "${BLUE}============================================================================${NC}"
echo -e "${BLUE}Tests Completed${NC}"
echo -e "${BLUE}============================================================================${NC}"
