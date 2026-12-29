# 📸 GUIDE AJOUT IMAGES PRODUITS - 2026

## ⚠️ Statut Actuel

Le dossier `~/Desktop/agricole/` existe mais **ne contient pas d'images** pour le moment.

---

## 📋 ÉTAPE PAR ÉTAPE

### Étape 1 : **Préparer Vos Images** 🖼️

#### **Noms des Fichiers Requis** :

Renommez vos images exactement comme ceci :

```
haricot.jpg        → Pour le produit Haricot
arachides.jpg      → Pour le produit Arachides
mais.jpg           → Pour le produit Maïs frais
choux.jpg          → Pour le produit Choux verts
carottes.jpg       → Pour le produit Carottes
piment.jpg         → Pour le produit Piment rouge
```

**Extensions acceptées** : `.jpg`, `.jpeg`, `.png`, `.gif`, `.webp`

---

### Étape 2 : **Placer les Images dans le Dossier** 📁

**Méthode A - Via Finder** :
1. Ouvrir Finder
2. Aller dans `Bureau` (Desktop)
3. Ouvrir le dossier `agricole`
4. Copier vos 6 images dans ce dossier
5. Vérifier que les noms sont corrects

**Méthode B - Via Terminal** :
```bash
# Si vos images sont ailleurs, copiez-les :
cp /chemin/vers/vos/images/*.jpg ~/Desktop/agricole/
```

---

### Étape 3 : **Lancer le Script d'Import** 🚀

Une fois vos images dans le dossier `agricole`, je créerai un script qui :

1. ✅ Copie les images vers `/assets/images/products/`
2. ✅ Met à jour la base de données
3. ✅ Associe chaque image au bon produit

---

## 📊 Correspondance Produits ↔ Images

| ID | Produit | Image Attendue | Catégorie |
|----|---------|----------------|-----------|
| 1 | Haricot | `haricot.jpg` | Céréales |
| 2 | Arachides | `arachides.jpg` | Céréales |
| 3 | Maïs frais | `mais.jpg` | Céréales |
| 4 | Choux verts | `choux.jpg` | Légumes |
| 5 | Carottes | `carottes.jpg` | Légumes |
| 6 | Piment rouge | `piment.jpg` | Épices |

---

## 🎨 Recommandations pour les Images

### **Format** :
- ✅ JPG ou PNG
- ✅ Carré (ratio 1:1) ou paysage (4:3)
- ✅ Poids : < 1 MB par image
- ✅ Résolution : 800x800px minimum

### **Qualité** :
- ✅ Bonne luminosité
- ✅ Fond blanc ou neutre
- ✅ Produit bien visible
- ✅ Photo nette

### **Exemple Bon** :
```
╔═══════════════════════╗
║                       ║
║    [🥕 Carottes]     ║
║   Fond blanc propre   ║
║   Bien éclairée       ║
║                       ║
╚═══════════════════════╝
```

### **Exemple Mauvais** :
```
╔═══════════════════════╗
║ [Fond sombre]         ║
║ [Image floue]         ║
║ [Produit petit]       ║
╚═══════════════════════╝
```

---

## 🔧 SCRIPT D'IMPORT AUTOMATIQUE

Voici le script que je vais créer pour importer vos images :

```bash
#!/bin/bash
# import_images.sh

SOURCE="~/Desktop/agricole"
DEST="/Applications/MAMP/htdocs/marche local/assets/images/products"

# Copier les images
cp $SOURCE/haricot.jpg $DEST/
cp $SOURCE/arachides.jpg $DEST/
cp $SOURCE/mais.jpg $DEST/
cp $SOURCE/choux.jpg $DEST/
cp $SOURCE/carottes.jpg $DEST/
cp $SOURCE/piment.jpg $DEST/

# Mettre à jour la base de données
mysql -u root -proot marche_local << EOF
UPDATE products SET image = 'haricot.jpg' WHERE id = 1;
UPDATE products SET image = 'arachides.jpg' WHERE id = 2;
UPDATE products SET image = 'mais.jpg' WHERE id = 3;
UPDATE products SET image = 'choux.jpg' WHERE id = 4;
UPDATE products SET image = 'carottes.jpg' WHERE id = 5;
UPDATE products SET image = 'piment.jpg' WHERE id = 6;
EOF

echo "✅ Images importées avec succès !"
```

---

## ✅ CHECKLIST

Avant de lancer l'import :

- [ ] Toutes les images sont renommées correctement
- [ ] Les images sont dans `~/Desktop/agricole/`
- [ ] Les images sont au format JPG ou PNG
- [ ] Les images ont une bonne qualité
- [ ] Il y a 6 images (une par produit)

---

## 🎯 QUE FAIRE MAINTENANT ?

### **Option 1 : Vous avez les images** ✅

1. **Mettez vos 6 images** dans `~/Desktop/agricole/`
2. **Renommez-les** exactement comme indiqué ci-dessus
3. **Dites-moi "c'est prêt"** et je lancerai l'import automatique

### **Option 2 : Vous n'avez pas les images** 📸

1. **Téléchargez** ou créez vos images
2. **Placez-les** dans `~/Desktop/agricole/`
3. **Renommez-les** correctement
4. **Revenez** me dire quand c'est fait

### **Option 3 : Utiliser des images par défaut** 🎨

Je peux garder les images existantes (mil.jpg devient haricot.jpg automatiquement)

---

## 📁 Structure des Fichiers

```
~/Desktop/agricole/           ← Vos images sources
  ├── haricot.jpg
  ├── arachides.jpg
  ├── mais.jpg
  ├── choux.jpg
  ├── carottes.jpg
  └── piment.jpg

↓ COPIE AUTOMATIQUE ↓

/Applications/MAMP/htdocs/marche local/assets/images/products/
  ├── haricot.jpg      ← Affiché sur le site
  ├── arachides.jpg
  ├── mais.jpg
  ├── choux.jpg
  ├── carottes.jpg
  └── piment.jpg
```

---

## 🔍 Vérification Après Import

Après l'import, vous pourrez vérifier :

1. **Dans le dossier** :
```bash
ls -la /Applications/MAMP/htdocs/marche\ local/assets/images/products/
```

2. **Dans la base de données** :
```sql
SELECT id, name, image FROM products;
```

3. **Sur le site** :
- Aller sur la page d'accueil
- Vérifier que chaque produit affiche sa bonne image

---

## ❓ QUESTIONS FRÉQUENTES

### **Q : Mes images ont d'autres noms ?**
**R :** Renommez-les avant de les mettre dans `agricole/`

### **Q : J'ai des PNG au lieu de JPG ?**
**R :** Pas de problème ! Renommez juste avec `.png` :
- `haricot.png` au lieu de `haricot.jpg`

### **Q : Mes images sont trop grandes ?**
**R :** Réduisez-les à 800x800px avec :
- Preview (Mac)
- Photoshop
- Sites en ligne (tinypng.com)

### **Q : Et si je n'ai qu'une partie des images ?**
**R :** Pas grave ! Mettez celles que vous avez, les autres garderont leurs images actuelles.

---

## 🚀 COMMANDE RAPIDE

Une fois vos images dans `agricole/`, dites-moi simplement :

```
"Lance l'import des images"
```

Et je ferai tout automatiquement ! ✨

---

**Préparez vos images et revenez me voir !** 📸✨🇸🇳

---

*Dernière mise à jour : Janvier 2026*
*Guide d'import d'images produits*


