# Cloudinary - Configuration Obligatoire

## ⚠️ IMPORTANT

**À partir de maintenant, Cloudinary est OBLIGATOIRE pour l'upload d'images.**

- ✅ Cloudinary est le SEUL stockage autorisé
- ✅ Pas de fallback local
- ✅ Pas de base64 stocké en BD
- ✅ Les images doivent être sur Cloudinary ou l'upload échoue

## 1. Obtenir les Identifiants Cloudinary

### Étape 1: Créer un compte Cloudinary
1. Aller sur: https://cloudinary.com/users/register/free
2. S'inscrire avec un email
3. Vérifier l'email
4. Accéder au dashboard

### Étape 2: Récupérer les identifiants
Dans le Cloudinary Dashboard:
1. Cliquer sur "Settings" (gear icon)
2. Aller à l'onglet "API Keys"
3. Copier:
   - **Cloud Name** (en haut du dashboard)
   - **API Key**
   - **API Secret**

## 2. Configuration du Backend

### Fichier: `.env`

```env
# ===== CLOUDINARY (OBLIGATOIRE) =====
CLOUDINARY_URL=cloudinary://API_KEY:API_SECRET@CLOUD_NAME
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret
CLOUDINARY_SECURE=true
CLOUDINARY_UPLOAD_PRESET=
CLOUDINARY_MAX_FILE_SIZE=10485760
```

**Exemple:**
```env
CLOUDINARY_URL=cloudinary://123456789:abc123def456@my-cloud
CLOUDINARY_CLOUD_NAME=my-cloud
CLOUDINARY_API_KEY=123456789
CLOUDINARY_API_SECRET=abc123def456
```

### Fichier: `config/cloudinary.php`

Vérifier que le fichier de configuration Laravel Cloudinary existe:

```php
<?php

return [
    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key' => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
];
```

## 3. Configuration du Frontend

Le frontend DOIT:
1. Lire l'image en base64
2. Envoyer au backend
3. Attendre que le backend upload sur Cloudinary
4. Recevoir l'URL Cloudinary
5. Sauvegarder l'URL en BD

**Format du payload:**
```json
{
  "title": "Mon Portfolio",
  "description": "Description",
  "category": "coupe",
  "images": [
    {
      "url": "data:image/jpeg;base64,/9j/4AAQSkZJRg...",
      "is_main": true,
      "order": 0
    }
  ]
}
```

## 4. Flux d'Upload

```
Frontend
  │ 
  ├─ Sélectionne image
  ├─ Convertit en base64
  ├─ Envoie POST /barbers/{id}/portfolio
  │   └─ Payload: { images: [{ url: "data:...", ... }] }
  │
Backend (BarberController)
  │
  ├─ Reçoit base64
  ├─ Appelle uploadImageToCloudinary()
  │   ├─ Décode base64
  │   ├─ Crée temp file
  │   ├─ Upload sur Cloudinary
  │   ├─ Reçoit URL Cloudinary
  │   └─ Retourne URL
  │
  ├─ Crée Portfolio record avec main_image = URL
  ├─ Crée PortfolioImage records avec image_url = URL
  │
  └─ Retourne response avec URL Cloudinary
     │
     └─ Frontend affiche image depuis Cloudinary
```

## 5. Logs & Debugging

### Voir les logs
```bash
tail -f storage/logs/laravel.log | grep -E "Portfolio|Cloudinary|Image"
```

### Logs en cas de succès
```
[2026-01-18 10:30:00] local.INFO: ✓ Image uploaded to Cloudinary {"url":"https://res.cloudinary.com/..."}
[2026-01-18 10:30:01] local.INFO: ✓ [Portfolio] Portfolio record created {"portfolio_id":123}
[2026-01-18 10:30:02] local.INFO: ✓ [Portfolio] Portfolio image record saved to DB
```

### Logs en cas d'erreur
```
[2026-01-18 10:30:00] local.ERROR: ✗ Cloudinary upload FAILED - IMAGE NOT SAVED {
  "error_message": "...",
  "error_code": "...",
  "base64_size": 45234
}
```

## 6. Vérification de la Configuration

### Test 1: Vérifier les variables d'environnement
```bash
grep CLOUDINARY .env
```

Doit afficher:
```
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret
```

### Test 2: Tester via Tinker
```bash
php artisan tinker
```

Dans Tinker:
```php
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

// Vérifier que la Facade est chargée
dd(Cloudinary::class);

// Essayer un upload test
$url = Cloudinary::upload('/path/to/test.jpg')->getSecureUrl();
echo $url;
```

### Test 3: Vérifier en BD
```sql
SELECT 
  id,
  title,
  main_image,
  LENGTH(main_image) as url_length
FROM portfolios 
WHERE main_image IS NOT NULL
ORDER BY id DESC 
LIMIT 5;
```

Les URLs doivent ressembler à:
```
https://res.cloudinary.com/{CLOUD_NAME}/image/upload/v{VERSION}/barbero/portfolios/{PUBLIC_ID}.jpg
```

**PAS** du base64 comme:
```
data:image/jpeg;base64,/9j/4AAQSkZJRg...
```

## 7. Erreurs Courantes

### Erreur: "Class not found: CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary"

**Solution:**
```bash
composer update
php artisan cache:clear
php artisan config:clear
```

### Erreur: "CLOUDINARY_CLOUD_NAME not configured"

**Solution:**
```bash
# Vérifier .env
grep CLOUDINARY_CLOUD_NAME .env

# Regénérer cache de config
php artisan config:cache
php artisan config:clear
```

### Erreur: "Cloudinary upload failed: Authorization failed"

**Causes:**
- API Key incorrect
- API Secret incorrect
- Cloud Name incorrect

**Solution:**
1. Vérifier les credentials dans .env
2. Copier à nouveau depuis Cloudinary Dashboard
3. Redémarrer l'application

### Erreur: "Base64 decode failed"

**Causes:**
- Frontend n'envoie pas du base64 valide
- Image corrompue
- Format incorrect du data URI

**Solution:**
- Vérifier le format: `data:image/jpeg;base64,{base64_data}`
- Valider le base64 côté frontend avant d'envoyer

## 8. Production Checklist

- [ ] Credentials Cloudinary configurées dans `.env`
- [ ] CLOUDINARY_API_SECRET est sécurisé (pas committé en git)
- [ ] Application testée avec une vraie image
- [ ] Logs vérifiés après premier upload
- [ ] BD contient URL Cloudinary (pas base64)
- [ ] Images affichées correctement dans le frontend
- [ ] Cache Laravel vide: `php artisan cache:clear`

## 9. Support

Si les images n'upload pas:

```bash
# 1. Vérifier logs
tail -100 storage/logs/laravel.log | grep -i "cloudinary\|error\|portfolio"

# 2. Vérifier .env
cat .env | grep CLOUDINARY

# 3. Vérifier BD
SELECT COUNT(*) FROM portfolio_images;
SELECT image_url FROM portfolio_images LIMIT 1;

# 4. Vérifier permissions
ls -la storage/logs/
chmod 755 storage/logs/

# 5. Nettoyer cache
php artisan cache:clear
php artisan config:clear
```

## ✅ Résumé

| Aspect | Avant | Après (Obligatoire) |
|--------|-------|---------------------|
| Stockage | Fallback multiple | **Cloudinary uniquement** |
| Erreur | Continue | **Lance exception** |
| Base64 | Accepté en BD | **Rejeté** |
| Logs | Warnings | **Errors + Trace complète** |
| Validation | Souple | **Stricte** |
