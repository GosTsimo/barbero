#!/bin/bash

# Barber Dashboard Stats API Test Script
# This script tests the getDashboardStats endpoint

# Configuration
API_URL="http://localhost:8000/api/v1"
API_TOKEN="${API_TOKEN:-your_api_token_here}"
ENDPOINT="/barber/dashboard/stats"

echo "======================================"
echo "Barber Dashboard Stats API Test"
echo "======================================"
echo ""

# Test 1: GET Dashboard Stats (Full)
echo "Test 1: GET Dashboard Stats - Full Statistics"
echo "URL: $API_URL$ENDPOINT"
echo "Method: GET"
echo "Authorization: Bearer $API_TOKEN"
echo ""

curl -X GET "$API_URL$ENDPOINT" \
  -H "Authorization: Bearer $API_TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

echo ""
echo "======================================"
echo ""

# Test 2: Test with invalid token (should return 401)
echo "Test 2: GET Dashboard Stats - Invalid Token (Expected 401)"
echo ""

curl -X GET "$API_URL$ENDPOINT" \
  -H "Authorization: Bearer invalid_token" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

echo ""
echo "======================================"
echo ""

# Test 3: Test without authentication (should return 401)
echo "Test 3: GET Dashboard Stats - No Authentication (Expected 401)"
echo ""

curl -X GET "$API_URL$ENDPOINT" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

echo ""
echo "======================================"
echo "Tests completed!"
echo "======================================"
