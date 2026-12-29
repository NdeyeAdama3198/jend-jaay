# 🚀 SCRIPT AUTOMATIQUE D'IMPORT DES IMAGES

## 📋 DESCRIPTION

Le script `import_images.php` automatise complètement l'importation des images de produits depuis votre Bureau vers le site Jënd-Jaay.

---

## ✨ FONCTIONNALITÉS

### **Ce que fait le script :**

1. ✅ **Détecte automatiquement** les images dans `~/Desktop/agricole`
2. ✅ **Copie** les images vers `/assets/images/products/`
3. ✅ **Renomme** automatiquement en minuscules sans accents
4. ✅ **Associe** les images aux produits dans la base de données
5. ✅ **Ajuste** les permissions (chmod 644)
6. ✅ **Affiche** un rapport détaillé des opérations

---

## 🎯 UTILISATION

### **Étape 1 : Préparer Vos Images**

1. **Créez un dossier** sur votre Bureau nommé **`agricole`**
2. **Placez-y toutes vos images** de produits :
   ```
   Bureau/
   └── agricole/
       ├── Mil.jpg
       ├── Arachides.JPG
       ├── Mais.png
       ├── Choux.jpg
       ├── Carotte.jpeg
       ├── Piment.jpg
       └── Haricot.jpg
   ```

---

### **Étape 2 : Ouvrir le Script**

**Ouvrez cette URL dans votre navigateur :**
```
http://localhost:8888/marche%20local/import_images.php
```

---

### **Étape 3 : Vérification Automatique**

Le script va automatiquement :
- ✅ Vérifier que le dossier `agricole` existe
- ✅ Détecter toutes les images (JPG, PNG, GIF, WEBP)
- ✅ Afficher le nombre d'images trouvées
- ✅ Lister les images détectées

**Exemple d'affichage :**
```
┌─────────────────────────────────────────┐
│ Dossier Source                          │
│ ~/Desktop/agricole                      │
│ ✅ Trouvé - 7 image(s) détectée(s)     │
│                                         │
│ Images détectées :                      │
│ • Mil.jpg                              │
│ • Arachides.JPG                        │
│ • Mais.png                             │
│ • Choux.jpg                            │
│ • Carotte.jpeg                         │
│ • Piment.jpg                           │
│ • Haricot.jpg                          │
└─────────────────────────────────────────┘
```

---

### **Étape 4 : Lancer l'Import**

**Cliquez sur le bouton** :
```
┌──────────────────────────┐
│ ☁️ Lancer l'Import      │
└──────────────────────────┘
```

---

### **Étape 5 : Voir les Résultats**

Le script affiche un **rapport détaillé** :

```
┌─────────────────────────────────────────┐
│          ✅ Import Terminé !            │
├─────────────────────────────────────────┤
│                                         │
│  [7]          [5]         [6]      [0]  │
│ Images      Renommées    BD Mises   Erreurs │
│ Copiées                  à Jour          │
│                                         │
├─────────────────────────────────────────┤
│                                         │
│ ✅ Images Copiées (7)                   │
│ • Mil.jpg                              │
│ • Arachides.JPG                        │
│ • Mais.png                             │
│ ...                                    │
│                                         │
│ ✏️ Fichiers Renommés (5)               │
│ • Mil.jpg → mil.jpg                    │
│ • Arachides.JPG → arachides.jpg        │
│ • Mais.png → mais.png                  │
│ ...                                    │
│                                         │
│ 🔗 Produits Mis à Jour (6)             │
│ • Mil → mil.jpg                        │
│ • Arachide → arachides.jpg             │
│ • Maïs → mais.jpg                      │
│ ...                                    │
│                                         │
│ [Voir le Site]  [Réimporter]           │
└─────────────────────────────────────────┘
```

---

## 🎨 FONCTIONNALITÉS AVANCÉES

### **1. Normalisation Automatique des Noms**

Le script transforme automatiquement :

| Nom Original | Nom Normalisé |
|--------------|---------------|
| `Mil.jpg` | `mil.jpg` |
| `Arachides.JPG` | `arachides.jpg` |
| `MAIS.png` | `mais.png` |
| `Choux Vert.jpg` | `chouxvert.jpg` |
| `Carotte (1).jpeg` | `carotte1.jpeg` |
| `Piment Fort!.jpg` | `pimentfort.jpg` |

**Transformations appliquées :**
- ✅ Tout en minuscules
- ✅ Suppression des accents
- ✅ Suppression des espaces
- ✅ Suppression des caractères spéciaux
- ✅ Conservation de l'extension

---

### **2. Associations Intelligentes**

Le script associe automatiquement les images aux produits :

```php
Mappings prédéfinis :
- mil.jpg       → Produits contenant "Mil"
- arachides.jpg → Produits contenant "Arachide"
- mais.jpg      → Produits contenant "Maïs"
- choux.jpg     → Produits contenant "Choux"
- carotte.jpg   → Produits contenant "Carotte"
- piment.jpg    → Produits contenant "Piment"
- haricot.jpg   → Produits contenant "Haricot"
```

**Si un produit contient le nom dans sa description, il sera automatiquement associé !**

---

### **3. Gestion des Erreurs**

Le script gère intelligemment les erreurs :

❌ **Dossier source introuvable** → Message clair + instructions
❌ **Permissions insuffisantes** → Alerte et solution
❌ **Extension non supportée** → Fichier ignoré (listé dans "Ignorés")
❌ **Erreur de copie** → Détail de l'erreur affiché
❌ **Erreur BD** → Message d'erreur SQL explicite

---

## 📊 STATISTIQUES AFFICHÉES

### **Résumé en Chiffres :**

```
┌──────────────────┬──────────────────┬──────────────────┬──────────────┐
│ Images Copiées   │ Renommées        │ BD Mises à Jour  │ Erreurs      │
├──────────────────┼──────────────────┼──────────────────┼──────────────┤
│       7          │        5         │        6         │      0       │
└──────────────────┴──────────────────┴──────────────────┴──────────────┘
```

### **Détails par Catégorie :**

1. **Images Copiées** : Liste complète des fichiers copiés
2. **Fichiers Renommés** : Ancien nom → Nouveau nom
3. **Produits Mis à Jour** : Produit → Image associée
4. **Fichiers Ignorés** : Fichiers non traités (raison)
5. **Erreurs** : Détails des problèmes rencontrés

---

## 🔧 PERSONNALISATION

### **Ajouter d'Autres Mappings**

Éditez le fichier `import_images.php` ligne ~40 :

```php
$product_mappings = [
    'mil' => ['Mil', 'mil'],
    'arachides' => ['Arachide', 'Arachides'],
    'mais' => ['Maïs', 'Mais'],
    'choux' => ['Choux', 'chou'],
    'carotte' => ['Carotte', 'carottes'],
    'piment' => ['Piment', 'piments'],
    'haricot' => ['Haricot', 'haricots'],
    
    // AJOUTEZ VOS PROPRES MAPPINGS ICI :
    'tomate' => ['Tomate', 'tomates'],
    'oignon' => ['Oignon', 'oignons'],
    'mangue' => ['Mangue', 'mangues'],
];
```

---

### **Changer le Dossier Source**

Ligne ~23 :

```php
// Par défaut : Bureau/agricole
$source_dir = $_SERVER['HOME'] . '/Desktop/agricole';

// Exemple : Dossier Documents
$source_dir = $_SERVER['HOME'] . '/Documents/mes-images-produits';

// Exemple : Téléchargements
$source_dir = $_SERVER['HOME'] . '/Downloads/images-marche';
```

---

### **Extensions Autorisées**

Ligne ~46 :

```php
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Ajouter d'autres extensions :
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
```

---

## ✅ AVANTAGES DU SCRIPT

### **Gain de Temps** ⏱️
- **Sans script** : 15-30 minutes (copie + renommage + BD manuels)
- **Avec script** : 30 secondes (1 clic !)

### **Zéro Erreur** 🎯
- Renommage automatique et cohérent
- Associations intelligentes
- Permissions correctes automatiquement

### **Rapport Détaillé** 📊
- Vous savez exactement ce qui a été fait
- Identification rapide des problèmes
- Historique complet des opérations

### **Réutilisable** ♻️
- Lancez-le autant de fois que nécessaire
- Ajoute de nouvelles images sans toucher aux anciennes
- Met à jour automatiquement la BD

---

## 🔍 DÉPANNAGE

### **❌ "Dossier agricole non trouvé"**

**Solution :**
1. Vérifiez que le dossier existe : `~/Desktop/agricole`
2. Créez-le si nécessaire :
   ```bash
   mkdir ~/Desktop/agricole
   ```
3. Ajoutez-y vos images

---

### **❌ "0 image détectée"**

**Solution :**
1. Vérifiez les extensions : `.jpg`, `.png`, `.gif`, `.webp`
2. Assurez-vous que les fichiers ne sont pas dans un sous-dossier
3. Vérifiez les permissions de lecture

---

### **❌ "Erreur lors de la copie"**

**Solution :**
1. Vérifiez les permissions du dossier cible :
   ```bash
   chmod 755 "/Applications/MAMP/htdocs/marche local/assets/images/products"
   ```
2. Vérifiez l'espace disque disponible

---

### **❌ "Erreur BD"**

**Solution :**
1. Vérifiez que MySQL est démarré dans MAMP
2. Vérifiez les identifiants de connexion dans `config.php`
3. Vérifiez que la table `products` existe

---

## 📱 RESPONSIVE

Le script est **100% responsive** :
- ✅ **Desktop** : Interface complète avec statistiques
- ✅ **Tablet** : Layout adapté
- ✅ **Mobile** : Colonnes empilées

---

## 🎯 WORKFLOW COMPLET

```
1. Préparez vos images dans Bureau/agricole
           ↓
2. Ouvrez import_images.php dans le navigateur
           ↓
3. Vérifiez les images détectées
           ↓
4. Cliquez sur "Lancer l'Import"
           ↓
5. Consultez le rapport détaillé
           ↓
6. Cliquez sur "Voir le Site"
           ↓
7. Admirez vos produits avec images ! ✨
```

---

## 💡 CONSEIL PRO

### **Pour un résultat optimal :**

1. **Nommez vos images avec le nom du produit** :
   - ✅ `mil.jpg`, `arachides.jpg`, `mais.jpg`
   - ❌ `IMG_001.jpg`, `photo1.jpg`, `image.jpg`

2. **Utilisez des images carrées (1:1)** :
   - Recommandé : 800x800 pixels
   - Maximum : 2000x2000 pixels

3. **Optimisez le poids** :
   - Cible : 100-300 KB par image
   - Maximum : 2 MB par image

4. **Lancez le script APRÈS avoir ajouté les produits dans la BD**
   - Sinon les associations ne fonctionneront pas

---

## 🔒 SÉCURITÉ

### **Le script est sécurisé :**

- ✅ Vérifie les extensions de fichiers
- ✅ Normalise les noms (pas de code malveillant)
- ✅ Ajuste automatiquement les permissions
- ✅ Utilise PDO (pas d'injection SQL)
- ✅ Affiche des messages clairs (pas d'info sensible)

---

## 🚀 RÉSUMÉ

### **URL du Script :**
```
http://localhost:8888/marche%20local/import_images.php
```

### **3 Étapes :**
1. **Mettez vos images** dans `Bureau/agricole`
2. **Ouvrez** `import_images.php`
3. **Cliquez** sur "Lancer l'Import"

### **Résultat :**
✅ Toutes vos images sont copiées, renommées et associées automatiquement ! 🎉

---

*Script automatique | Janvier 2026 | Jënd-Jaay 🇸🇳*
