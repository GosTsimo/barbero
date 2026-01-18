#!/bin/bash

# Script de test simple pour portfolio image upload
# Utilise curl pour tester l'API

set -e

# Configuration
API_URL="${API_URL:-http://localhost:8000}"
BARBER_ID="${BARBER_ID:-1}"
TOKEN="${TOKEN:-}"

# Vérifications préalables
if [ -z "$TOKEN" ]; then
    echo "❌ Token non fourni"
    echo "Usage: TOKEN='votre_token' BARBER_ID=1 ./test_simple.sh"
    exit 1
fi

# Logo
cat << "EOF"
╔══════════════════════════════════════╗
║  BARBERO - TEST PORTFOLIO UPLOAD     ║
╚══════════════════════════════════════╝
EOF

echo ""
echo "🔧 Configuration:"
echo "   API URL: $API_URL"
echo "   Barber ID: $BARBER_ID"
echo "   Token: ${TOKEN:0:20}..."
echo ""

# Créer une petite image base64 (1x1 pixel rouge PNG)
BASE64_IMAGE="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg=="

echo "📤 Envoi du portfolio..."

RESPONSE=$(curl -s -X POST "$API_URL/api/barbers/$BARBER_ID/portfolios" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "title": "Test Portfolio - Automatic Image Upload",
    "description": "Testing automatic image upload and storage",
    "category": "color",
    "style": "modern",
    "hair_type": "straight",
    "is_public": true,
    "images": [
      {
        "url": "'$BASE64_IMAGE'",
        "is_main": true,
        "order": 0
      }
    ]
  }')

echo ""
echo "✅ Réponse reçue:"
echo "$RESPONSE" | jq '.' 2>/dev/null || echo "$RESPONSE"

# Extraire le portfolio ID
PORTFOLIO_ID=$(echo "$RESPONSE" | jq -r '.data.id // empty' 2>/dev/null)
MAIN_IMAGE=$(echo "$RESPONSE" | jq -r '.data.main_image // empty' 2>/dev/null)

if [ -n "$PORTFOLIO_ID" ]; then
    echo ""
    echo "✅ Portfolio créé avec succès!"
    echo "   Portfolio ID: $PORTFOLIO_ID"
    echo "   Main Image URL: $MAIN_IMAGE"
    echo ""
    
    # Vérifier le type d'URL
    if [[ "$MAIN_IMAGE" == "data:"* ]]; then
        echo "⚠️  L'image est en base64 (fallback)"
    elif [[ "$MAIN_IMAGE" == "http"* ]]; then
        echo "✅ L'image a un URL valide"
        echo "   Type: $(echo $MAIN_IMAGE | grep -o 'cloudinary\|storage' || echo 'autre')"
    fi
    
    echo ""
    echo "📊 Vérification en base de données:"
    echo ""
    echo "Exécuter ces commandes SQL:"
    echo ""
    echo "  SELECT id, title, main_image FROM portfolios WHERE id = $PORTFOLIO_ID;"
    echo ""
    echo "  SELECT id, portfolio_id, image_url FROM portfolio_images WHERE portfolio_id = $PORTFOLIO_ID;"
    echo ""
    
else
    echo ""
    echo "❌ Erreur lors de la création du portfolio"
    echo "   Vérifiez le token et le barber ID"
    exit 1
fi

echo "✅ Test terminé!"
