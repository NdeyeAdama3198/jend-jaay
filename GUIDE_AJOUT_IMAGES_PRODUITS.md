# 📸 GUIDE COMPLET - AJOUTER DES IMAGES AUX PRODUITS

## 🎯 OBJECTIF
Ajouter vos propres images aux produits affichés sur Jënd-Jaay.

---

## 📂 CHEMIN DES IMAGES

### **Dossier Principal des Images Produits :**
```
/Applications/MAMP/htdocs/marche local/assets/images/products/
```

### **Structure des Dossiers :**
```
marche local/
├── assets/
│   └── images/
│       ├── hero-background.jpg         ← Image d'arrière-plan accueil
│       ├── products/                   ← 📸 DOSSIER DES IMAGES PRODUITS
│       │   ├── arachides.jpg
│       │   ├── carotte.jpg
│       │   ├── choux.jpg
│       │   ├── haricot.jpg
│       │   ├── mais.jpg
│       │   ├── mil.jpg
│       │   ├── piment.jpg
│       │   └── ...autres images...
│       ├── users/                      ← Photos de profil utilisateurs
│       └── vendors/                    ← Photos de profil vendeurs
```

---

## 🚀 MÉTHODE 1 : Ajouter Images Manuellement (RAPIDE)

### **Étape 1 : Ouvrir le Dossier**

#### **Via Finder :**
1. Ouvrez **Finder**
2. Appuyez sur **Cmd + Shift + G**
3. Collez ce chemin :
```
/Applications/MAMP/htdocs/marche local/assets/images/products
```
4. Appuyez sur **Entrée**

#### **Via Terminal :**
```bash
cd "/Applications/MAMP/htdocs/marche local/assets/images/products"
open .
```

---

### **Étape 2 : Copier Vos Images**

1. **Ouvrez le dossier "agricole" sur votre Bureau**
2. **Sélectionnez vos images** (mil.jpg, arachides.jpg, etc.)
3. **Copiez-les** (Cmd + C)
4. **Collez-les** dans le dossier `/products/` (Cmd + V)

---

### **Étape 3 : Nommer Correctement les Images**

#### **⚠️ IMPORTANT : Noms des Fichiers**

Les noms des images doivent correspondre EXACTEMENT aux produits :

| Produit | Nom du Fichier | Exemple |
|---------|----------------|---------|
| Mil | `mil.jpg` | mil.jpg |
| Arachides | `arachides.jpg` | arachides.jpg |
| Maïs | `mais.jpg` | mais.jpg |
| Choux | `choux.jpg` | choux.jpg |
| Carotte | `carotte.jpg` | carotte.jpg |
| Piment | `piment.jpg` | piment.jpg |
| Haricot | `haricot.jpg` | haricot.jpg |

#### **Règles de Nommage :**
- ✅ **Tout en minuscules** : `mil.jpg` (PAS `Mil.jpg`)
- ✅ **Pas d'espaces** : `arachides.jpg` (PAS `arachides .jpg`)
- ✅ **Pas d'accents dans le nom** : `mais.jpg` (PAS `maïs.jpg`)
- ✅ **Extension .jpg ou .png** : `.jpg` ou `.png`

---

### **Étape 4 : Vérifier les Permissions**

Les images doivent être lisibles par le serveur :

```bash
cd "/Applications/MAMP/htdocs/marche local/assets/images/products"
chmod 644 *.jpg
chmod 644 *.png
```

---

## 🎨 MÉTHODE 2 : Via Interface Vendeur (PROFESSIONNEL)

### **Étape 1 : Se Connecter Comme Vendeur**

1. **Allez sur** : `http://localhost:8888/marche%20local/auth/login.php`
2. **Identifiants vendeur** :
   ```
   Email : vendeur1@marche.local
   Mot de passe : Password123!
   ```

---

### **Étape 2 : Accéder à "Mes Produits"**

1. Cliquez sur **"Mon Espace Vendeur"** (dans le menu)
2. Cliquez sur **"Mes Produits"**
3. Cliquez sur **"Ajouter un Produit"**

---

### **Étape 3 : Remplir le Formulaire**

```
┌─────────────────────────────────────┐
│  AJOUTER UN PRODUIT                 │
├─────────────────────────────────────┤
│  Nom du produit : [Mil]             │
│  Description : [Céréale locale...]  │
│  Catégorie : [Céréales]            │
│  Prix (FCFA) : [5000]              │
│  Stock (kg) : [100]                │
│  Image : [📁 Choisir fichier]      │  ← CLIQUEZ ICI
│                                     │
│  [Ajouter le Produit]              │
└─────────────────────────────────────┘
```

---

### **Étape 4 : Télécharger l'Image**

1. Cliquez sur **"Choisir fichier"**
2. Naviguez vers `Bureau → agricole`
3. Sélectionnez l'image (ex: `mil.jpg`)
4. Cliquez **"Ouvrir"**
5. Cliquez **"Ajouter le Produit"**

✅ **L'image est automatiquement :**
- Téléchargée dans `/assets/images/products/`
- Redimensionnée si nécessaire
- Liée au produit dans la base de données

---

## 🔄 MÉTHODE 3 : Copier Via Terminal (AVANCÉ)

### **Copier Toutes les Images d'un Coup :**

```bash
# Aller dans le dossier products
cd "/Applications/MAMP/htdocs/marche local/assets/images/products"

# Copier les images depuis le Bureau
cp ~/Desktop/agricole/*.jpg .
cp ~/Desktop/agricole/*.png .

# Ajuster les permissions
chmod 644 *.jpg
chmod 644 *.png

# Lister les images copiées
ls -lh
```

---

## 📊 LIER LES IMAGES AUX PRODUITS (BASE DE DONNÉES)

### **Option A : Via Script SQL**

Créez un fichier `update_images.sql` :

```sql
-- Mettre à jour les images des produits existants
UPDATE products SET image = 'mil.jpg' WHERE name LIKE '%Mil%';
UPDATE products SET image = 'arachides.jpg' WHERE name LIKE '%Arachide%';
UPDATE products SET image = 'mais.jpg' WHERE name LIKE '%Maïs%';
UPDATE products SET image = 'choux.jpg' WHERE name LIKE '%Choux%';
UPDATE products SET image = 'carotte.jpg' WHERE name LIKE '%Carotte%';
UPDATE products SET image = 'piment.jpg' WHERE name LIKE '%Piment%';
UPDATE products SET image = 'haricot.jpg' WHERE name LIKE '%Haricot%';
```

**Exécuter :**
```bash
cd "/Applications/MAMP/htdocs/marche local"
/Applications/MAMP/Library/bin/mysql -u root -proot marche_local < update_images.sql
```

---

### **Option B : Via Script PHP**

Je peux créer un script `update_product_images.php` qui :
1. Scanne le dossier `/products/`
2. Trouve les images
3. Les associe automatiquement aux produits
4. Met à jour la base de données

---

## 🎯 FORMAT DES IMAGES RECOMMANDÉ

### **Spécifications Techniques :**
- **Format** : JPG ou PNG
- **Taille recommandée** : 800x800 pixels (carré)
- **Poids maximum** : 2 MB par image
- **Ratio** : 1:1 (carré) ou 4:3 (paysage)
- **Nom** : minuscules, sans espaces, sans accents

### **Exemples de Bonnes Images :**
```
✅ mil.jpg          (800x800, 150 KB)
✅ arachides.jpg    (800x800, 200 KB)
✅ mais.png         (1000x1000, 300 KB)
```

### **Exemples de Mauvaises Images :**
```
❌ Mil.JPG          (Majuscule)
❌ arachides .jpg   (Espace)
❌ maïs.jpg         (Accent)
❌ image1.jpg       (Nom pas descriptif)
```

---

## 🔍 VÉRIFIER QUE LES IMAGES FONCTIONNENT

### **Test 1 : Via Navigateur**
Ouvrez cette URL :
```
http://localhost:8888/marche%20local/assets/images/products/mil.jpg
```

✅ **Si vous voyez l'image** → Tout va bien !
❌ **Si erreur 404** → L'image n'est pas au bon endroit

---

### **Test 2 : Via Terminal**
```bash
cd "/Applications/MAMP/htdocs/marche local/assets/images/products"
ls -lh *.jpg
```

Vous devez voir la liste de vos images avec leurs tailles.

---

### **Test 3 : Sur le Site**
1. Allez sur : `http://localhost:8888/marche%20local/`
2. Descendez à "Derniers Produits"
3. ✅ **Vous devez voir les images des produits**

---

## 🛠️ DÉPANNAGE

### **❌ Problème : Les images ne s'affichent pas**

#### **Solution 1 : Vérifier le Chemin**
```bash
cd "/Applications/MAMP/htdocs/marche local/assets/images/products"
ls -la
```

#### **Solution 2 : Vérifier les Permissions**
```bash
chmod 755 "/Applications/MAMP/htdocs/marche local/assets/images/products"
chmod 644 "/Applications/MAMP/htdocs/marche local/assets/images/products/"*.jpg
```

#### **Solution 3 : Vérifier la Base de Données**
```sql
SELECT id, name, image FROM products;
```

La colonne `image` doit contenir le nom du fichier (ex: `mil.jpg`)

---

### **❌ Problème : Image trop grande**

#### **Redimensionner avec Preview (Mac) :**
1. Ouvrez l'image avec **Preview**
2. Menu **Outils** → **Ajuster la taille**
3. Entrez **800** pour la largeur
4. Cochez "Proportionnel"
5. Sauvegardez

---

## 📋 CHECKLIST COMPLÈTE

### **Avant d'Ajouter les Images :**
- [ ] Les images sont sur mon Mac (Bureau/agricole)
- [ ] Les images sont en .jpg ou .png
- [ ] Les images ont des noms descriptifs
- [ ] MAMP est démarré

### **Pendant :**
- [ ] J'ai ouvert le dossier `/products/`
- [ ] J'ai copié mes images dedans
- [ ] J'ai renommé les images en minuscules
- [ ] J'ai vérifié les permissions (chmod 644)

### **Après :**
- [ ] Je teste une URL d'image dans le navigateur
- [ ] Je vide le cache (force_refresh.php)
- [ ] Je vois les images sur le site
- [ ] Les images se chargent rapidement

---

## 🎨 RÉSUMÉ ULTRA-RAPIDE

### **En 3 étapes :**

1. **Ouvrir le dossier**
   ```
   Cmd + Shift + G dans Finder
   /Applications/MAMP/htdocs/marche local/assets/images/products
   ```

2. **Copier vos images**
   ```
   Depuis Bureau/agricole → Coller dans /products/
   ```

3. **Renommer en minuscules**
   ```
   mil.jpg, arachides.jpg, mais.jpg, etc.
   ```

✅ **C'EST FAIT !** Les images apparaîtront sur le site ! 🎉

---

## 💡 VOULEZ-VOUS QUE JE CRÉE UN SCRIPT ?

Je peux créer un script PHP qui :
- ✅ Copie automatiquement les images depuis Bureau/agricole
- ✅ Les renomme correctement
- ✅ Les associe aux bons produits
- ✅ Met à jour la base de données

**Dites-moi si vous voulez ce script !** 🚀

---

*Guide complet | Janvier 2026 | Jënd-Jaay 🇸🇳*
