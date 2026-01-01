# ✅ Résumé: Comment Tester le Password Reset

## 🎯 Vous avez 3 Méthodes pour Tester

---

## 📌 Méthode 1: Commande Artisan Interactive (Plus Facile!)

### Command
```bash
php artisan password-reset:test medmed.oundir@gmail.com
```

### Ce que ça fait
```
🔐 Test du Flux Password Reset
================================

📬 ÉTAPE 1: Demander réinitialisation...
✅ Code envoyé avec succès
   Message: Un code de réinitialisation a été envoyé...

📧 Entrez le code OTP reçu par email:
   Code OTP (6 chiffres): [Vous entrez: 652894]

🔍 ÉTAPE 2: Vérifier le code OTP...
✅ Code vérifié avec succès

🔑 ÉTAPE 3: Confirmer nouveau mot de passe...
   Nouveau mot de passe: [Vous entrez: NewPassword123!]
   Confirmer mot de passe: [Vous entrez: NewPassword123!]
✅ Mot de passe changé avec succès

🎉 Flux complet réussi!

✨ Vous pouvez maintenant vous reconnecter avec:
   Email: medmed.oundir@gmail.com
   Password: ********************
```

### Avantages
✅ Interactif et facile  
✅ Valide l'OTP en direct  
✅ Demande le nouveau password  
✅ Pas besoin de Postman  

---

## 📌 Méthode 2: Postman (Professionnel)

### Import
1. Ouvrir Postman
2. **File → Import**
3. Choisir: `Barbero_PasswordReset_Collection.postman_collection.json`
4. ✅ Collection importée!

### Test
1. **Variables**: Éditer avec votre email et OTP
   - `test_email`: medmed.oundir@gmail.com
   - `test_otp`: [Le code reçu par email]
   - `test_new_password`: NewPassword123!

2. **Exécuter les 3 requêtes dans l'ordre:**
   - ✅ ÉTAPE 1: Demander Réinitialisation
   - ✅ ÉTAPE 2: Vérifier Code OTP
   - ✅ ÉTAPE 3: Confirmer Nouveau Mot de Passe

### Avantages
✅ Visual et facile  
✅ Sauvegarde les requêtes  
✅ Tests automatisés  
✅ Envoie les requêtes HTTP  

---

## 📌 Méthode 3: cURL (Terminal)

### Commandes
```bash
# ÉTAPE 1: Demander reset
curl -X POST http://localhost:8000/api/auth/password/reset \
  -H "Content-Type: application/json" \
  -d '{"email": "medmed.oundir@gmail.com"}'

# [Vérifiez votre email pour l'OTP, ex: 652894]

# ÉTAPE 2: Vérifier code
curl -X POST http://localhost:8000/api/auth/password/verify-code \
  -H "Content-Type: application/json" \
  -d '{"email": "medmed.oundir@gmail.com", "code": "652894"}'

# ÉTAPE 3: Confirmer password
curl -X POST http://localhost:8000/api/auth/password/confirm-reset \
  -H "Content-Type: application/json" \
  -d '{
    "email": "medmed.oundir@gmail.com",
    "code": "652894",
    "password": "NewPassword123!",
    "password_confirmation": "NewPassword123!"
  }'
```

### Avantages
✅ Scriptable  
✅ Automatisable  
✅ CLI friendly  
✅ Aucune dépendance  

---

## 🔄 Flux Complet Expliqué

### ✅ ÉTAPE 1: Demander Réinitialisation
```
POST /api/auth/password/reset
{
  "email": "medmed.oundir@gmail.com"
}

Response:
{
  "message": "Un code de réinitialisation a été envoyé à medmed.oundir@gmail.com",
  "expires_in": 60
}

Action: ✉️ Email reçu avec code OTP (ex: 652894)
```

### ✅ ÉTAPE 2: Vérifier Code OTP
```
POST /api/auth/password/verify-code
{
  "email": "medmed.oundir@gmail.com",
  "code": "652894"
}

Response:
{
  "message": "Code vérifié avec succès",
  "verified": true,
  "token_id": 1
}

Action: ✔️ Code validé, prêt pour nouveau password
```

### ✅ ÉTAPE 3: Confirmer Nouveau Mot de Passe
```
POST /api/auth/password/confirm-reset
{
  "email": "medmed.oundir@gmail.com",
  "code": "652894",
  "password": "NewPassword123!",
  "password_confirmation": "NewPassword123!"
}

Response:
{
  "message": "Mot de passe réinitialisé avec succès. Veuillez vous reconnecter.",
  "success": true
}

Action: 🔐 Password changé! Tous les appareils déconnectés.
```

---

## 📋 Checklist: Avant de Commencer

- [ ] Serveur Laravel lancé: `php artisan serve`
- [ ] Configuration email en place dans `.env`
  ```env
  MAIL_HOST=smtp.gmail.com
  MAIL_PORT=587
  MAIL_USERNAME=your-email@gmail.com
  MAIL_PASSWORD=your-app-password
  ```
- [ ] Au moins 1 utilisateur en base de données
- [ ] Accès à votre email pour copier l'OTP

---

## 🧪 Tests Recommandés

### Test 1: Flux Normal (5 min)
```bash
php artisan password-reset:test medmed.oundir@gmail.com
# Résultat attendu: ✅ Succès
```

### Test 2: Code Invalide
```bash
# Via Postman: Vérifier avec code "000000"
# Résultat attendu: ❌ Code invalide
```

### Test 3: Code Expiré
```bash
# Via Postman: Attendre 1h01, puis vérifier
# Résultat attendu: ❌ Code expiré
```

### Test 4: Tentatives Épuisées
```bash
# Via Postman: Essayer 5 fois avec mauvais code
# Résultat attendu: ❌ Max tentatives atteint
```

### Test 5: Vérifier Déconnexion
```bash
# Avant: Se connecter et noter le token
# Après reset: Le token ne marche plus
# Résultat attendu: ❌ Unauthorized (401)
```

---

## 🐛 Dépannage

### Erreur: "Undefined variable $email"
```
❌ ANCIEN CODE
✅ CORRIGÉ - Relancer la commande
```

### Erreur: "SMTP Connect Failed"
```
Vérifiez dans .env:
- MAIL_HOST correct
- MAIL_PORT correct (2525 ou 587)
- Firewall ne bloque pas
```

### Erreur: "Authentication Failed"
```
Vérifiez dans .env:
- MAIL_USERNAME correct
- MAIL_PASSWORD correct
- Pas d'espace en début/fin
```

### Pas d'email reçu
```
Options:
1. Regarder dans Mailtrap Spam
2. Activer les logs: grep "Password Reset" storage/logs/laravel.log
3. Vérifier que email service a démarré: tail -f storage/logs/laravel.log
```

---

## 📊 Points de Vérification

### ✅ Après ÉTAPE 1
- [ ] Email reçu dans inbox
- [ ] Code OTP visible (6 chiffres)
- [ ] Lien réinitialisation présent
- [ ] Log: "Password Reset Email Sent" dans laravel.log

### ✅ Après ÉTAPE 2
- [ ] Réponse "Code vérifié"
- [ ] Token ID retourné
- [ ] Tentatives incrémentées en base
- [ ] Log: "Code verified" dans system_logs

### ✅ Après ÉTAPE 3
- [ ] Réponse "Mot de passe réinitialisé"
- [ ] Ancien token marqué comme utilisé
- [ ] Base de données: password_hash mis à jour
- [ ] Tous les tokens API supprimés (appareils déconnectés)
- [ ] Log: "Password reset confirmed" dans system_logs

---

## 💡 Tips

### Tip 1: Récupérer l'OTP Rapidement
```bash
# Via MySQL
mysql -u root -p barbero -e "SELECT otp_code FROM password_reset_tokens ORDER BY created_at DESC LIMIT 1;"

# Via Mailtrap
# https://mailtrap.io → Inbox → Derniers emails
```

### Tip 2: Tester Plusieurs Fois
```bash
# Chaque test crée un nouveau token
# Les anciens tokens sont révoqués
# Pas de limite sur les reset requests
```

### Tip 3: Logs en Temps Réel
```bash
# Terminal 1: Logs
tail -f storage/logs/laravel.log

# Terminal 2: Votre test
php artisan password-reset:test medmed.oundir@gmail.com
```

---

## 📚 Documentation Complète

Pour plus de détails, consulter:

- 📄 `PASSWORD_RESET_TEST_GUIDE.md` - Guide détaillé avec cURL
- 📄 `PASSWORD_RESET_TOKENS_SCHEMA.md` - Structure base de données
- 📄 `PHPMAILER_INTEGRATION.md` - Configuration email
- 📄 `PASSWORD_RESET_DOCUMENTATION.md` - Documentation API complète

---

## ✨ Résumé Ultra-Rapide

```bash
# 1️⃣ Lancer le test interactif
php artisan password-reset:test medmed.oundir@gmail.com

# 2️⃣ Copier l'OTP de votre email
# Ex: 652894

# 3️⃣ Entrer le code dans le terminal
# Et nouveau password quand demandé

# 4️⃣ Profit! 🎉
```

---

**Status:** ✅ **READY TO TEST**  
**Dernière mise à jour:** 1er janvier 2026  
**Choix recommandé:** Méthode 1 (Artisan Command - Plus facile!)
