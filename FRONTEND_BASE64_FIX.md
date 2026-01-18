# Frontend Error Fix - "Cannot read property 'Base64' of undefined"

## Problème Frontend

```
ERROR: Cannot read property 'Base64' of undefined
```

Cela vient du frontend qui essaie de convertir les images en base64 mais une libraire ou variable n'est pas disponible.

## Cause Probable

Dans le service `barberPortfolioService`, il y a probablement une ligne comme:

```javascript
// ❌ MAUVAIS
let base64 = await someLibrary.Base64.encode(file);

// OU
let base64 = Base64.encode(file);  // Base64 n'existe pas
```

## Solution

### Option 1: Utiliser FileReader (Natif - Recommandé)

```javascript
// ✅ BON - Pas de dépendance externe
function convertFileToBase64(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result);
    reader.onerror = reject;
    reader.readAsDataURL(file);
  });
}

// Utilisation:
const base64 = await convertFileToBase64(file);
// Retourne: "data:image/jpeg;base64,/9j/4AAQSkZJRg..."
```

### Option 2: Utiliser une libraire (si déjà importée)

```javascript
// Si tu utilises js-base64
import { Base64 } from 'js-base64';

const base64 = Base64.encode(fileContent);
```

### Option 3: Utiliser fetch et Blob

```javascript
// ✅ BON - Moderne
const file = document.querySelector('input[type="file"]').files[0];
const blob = await fetch(URL.createObjectURL(file)).then(r => r.blob());
const buffer = await blob.arrayBuffer();
const base64 = btoa(String.fromCharCode(...new Uint8Array(buffer)));
```

## Flux Frontend Correct

```javascript
// 1. Récupérer le fichier
const fileInput = document.getElementById('imageInput');
const file = fileInput.files[0];

// 2. Convertir en base64 (using FileReader - natif, pas de dépendance)
const base64 = await convertFileToBase64(file);

// 3. Construire le payload
const portfolio = {
  title: form.title,
  description: form.description,
  images: [
    {
      url: base64,  // "data:image/jpeg;base64,/9j/..."
      is_main: true,
      order: 0
    }
  ]
};

// 4. Envoyer au backend
const response = await fetch('/api/barbers/1/portfolio', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify(portfolio)
});

// 5. Le backend fait le reste (upload Cloudinary)
const result = await response.json();
console.log('URL Cloudinary:', result.data.main_image);
```

## Fonction Complete pour le Frontend

```javascript
/**
 * Convertir un fichier en data URI base64
 * @param {File} file - Fichier image
 * @returns {Promise<string>} Data URI: "data:image/jpeg;base64,..."
 */
async function convertFileToBase64(file) {
  return new Promise((resolve, reject) => {
    if (!file) {
      reject(new Error('No file provided'));
      return;
    }

    const reader = new FileReader();
    
    reader.onload = () => {
      // reader.result = "data:image/jpeg;base64,/9j/4AAQSkZJRg..."
      resolve(reader.result);
    };
    
    reader.onerror = (error) => {
      reject(new Error(`Failed to read file: ${error}`));
    };
    
    reader.readAsDataURL(file);
  });
}

/**
 * Créer et envoyer un portfolio avec image
 */
async function createPortfolioWithImage(barberID, imageFile, portfolioData) {
  try {
    // 1. Convertir image en base64
    console.log('📸 Converting image to base64...');
    const base64Image = await convertFileToBase64(imageFile);
    console.log(`✅ Image converted (${base64Image.length} bytes)`);

    // 2. Ajouter image au payload
    const payload = {
      ...portfolioData,
      images: [
        {
          url: base64Image,
          is_main: true,
          order: 0
        }
      ]
    };

    // 3. Envoyer au backend
    console.log('📤 Sending portfolio to backend...');
    const response = await fetch(`/api/barbers/${barberID}/portfolio`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${getAuthToken()}`,
      },
      body: JSON.stringify(payload)
    });

    // 4. Traiter la réponse
    const result = await response.json();

    if (!response.ok) {
      throw new Error(result.message || 'Failed to create portfolio');
    }

    console.log('✅ Portfolio created!', result.data);
    return result.data;

  } catch (error) {
    console.error('❌ Error:', error.message);
    throw error;
  }
}
```

## Utilisation dans un Composant Vue/React

### Vue.js
```vue
<template>
  <div>
    <input type="file" @change="onImageSelected" accept="image/*" />
    <button @click="submitPortfolio">Submit</button>
  </div>
</template>

<script>
export default {
  data() {
    return {
      selectedImage: null
    };
  },
  methods: {
    onImageSelected(event) {
      this.selectedImage = event.target.files[0];
    },
    async submitPortfolio() {
      try {
        const base64 = await this.convertFileToBase64(this.selectedImage);
        const response = await fetch(`/api/barbers/1/portfolio`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            title: this.form.title,
            description: this.form.description,
            images: [{
              url: base64,
              is_main: true,
              order: 0
            }]
          })
        });
        const result = await response.json();
        console.log('Image URL from Cloudinary:', result.data.main_image);
      } catch (error) {
        console.error('Error:', error);
      }
    },
    convertFileToBase64(file) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = reject;
        reader.readAsDataURL(file);
      });
    }
  }
};
</script>
```

### React
```jsx
import { useState } from 'react';

export function PortfolioForm() {
  const [selectedImage, setSelectedImage] = useState(null);

  const convertFileToBase64 = (file) => {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => resolve(reader.result);
      reader.onerror = reject;
      reader.readAsDataURL(file);
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    try {
      const base64 = await convertFileToBase64(selectedImage);
      
      const response = await fetch(`/api/barbers/1/portfolio`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          title: 'My Portfolio',
          description: 'Description',
          images: [{
            url: base64,
            is_main: true,
            order: 0
          }]
        })
      });
      
      const result = await response.json();
      console.log('Image URL:', result.data.main_image);
    } catch (error) {
      console.error('Error:', error);
    }
  };

  return (
    <form onSubmit={handleSubmit}>
      <input 
        type="file" 
        onChange={(e) => setSelectedImage(e.target.files[0])}
        accept="image/*"
      />
      <button type="submit">Submit</button>
    </form>
  );
}
```

## Vérifier que ça fonctionne

### Dans la Console Browser:

```javascript
// Tester la conversion base64
const fileInput = document.querySelector('input[type="file"]');
const file = fileInput.files[0];

const reader = new FileReader();
reader.onload = () => {
  console.log('Base64:', reader.result.substring(0, 50) + '...');
  // Doit afficher: Base64: data:image/jpeg;base64,/9j/4AAQSkZJRg...
};
reader.readAsDataURL(file);
```

## Problèmes Communs

### ❌ "ReferenceError: Base64 is not defined"
**Solution:** Utiliser FileReader natif (voir ci-dessus)

### ❌ "Uncaught TypeError: Cannot read property 'encode' of undefined"
**Solution:** Importer la libraire ou utiliser FileReader

### ❌ "File is undefined"
**Solution:** Vérifier que `input[type="file"]` est correctement bindé

### ❌ "readAsDataURL is not a function"
**Solution:** Vérifier que vous utilisez `FileReader` et non un autre objet

## Résumé

✅ **Utiliser FileReader** (natif, pas de dépendance)
✅ **Appeler `reader.readAsDataURL(file)`**
✅ **Envoyer `reader.result` au backend** (format: `data:image/jpeg;base64,...`)
✅ **Le backend upload à Cloudinary et retourne URL**

Le problème est 100% côté frontend, le backend est prêt! 🚀
