# 🔐 ACCÈS ADMINISTRATEUR

## 🎯 **SÉCURITÉ RENFORCÉE**

L'interface administrateur a été **séparée du site public** pour des raisons de sécurité.

---

## 🔑 **COMMENT ACCÉDER À L'ADMINISTRATION**

### **Méthode 1 : URL directe** (Recommandé)
```
http://localhost:8888/marche%20local/admin/
```

### **Méthode 2 : Depuis la connexion**
1. Allez sur la page de connexion : `auth/login.php`
2. Connectez-vous avec un compte admin
3. Vous serez automatiquement redirigé vers le dashboard admin

---

## 👤 **COMPTE ADMINISTRATEUR**

### **Identifiants par défaut**
```
Email    : admin@marche.local
Password : Admin123!
```

---

## 📊 **PAGES ADMINISTRATEUR DISPONIBLES**

### **Dashboard Principal**
```
/admin/index.php
```
Vue d'ensemble des statistiques

### **Gestion des Commandes**
```
/admin/manage_orders.php
```
Voir et gérer toutes les commandes

### **Approbation des Vendeurs**
```
/admin/approve_vendors.php
```
Approuver ou rejeter les demandes vendeurs

### **Voir les Paniers**
```
/admin/view_carts.php
```
Consulter les paniers actifs

---

## 🔒 **SÉCURITÉ**

### **Avantages de cette séparation**
✅ **Invisibilité** : Le menu admin n'est plus visible sur le site public
✅ **Protection** : Réduit les risques d'attaques ciblées
✅ **Confidentialité** : Les utilisateurs normaux ne savent pas où se trouve l'admin
✅ **Accès direct** : Les admins utilisent une URL dédiée

### **Protections en place**
- ✅ Authentification obligatoire
- ✅ Vérification du rôle admin
- ✅ Tokens CSRF
- ✅ Sessions sécurisées

---

## 🚀 **ACCÈS RAPIDE**

Pour accéder rapidement à l'administration, **bookmarkez cette URL** :
```
http://localhost:8888/marche%20local/admin/index.php
```

---

## ⚠️ **IMPORTANT**

- **NE JAMAIS** partager les identifiants admin
- **CHANGER** le mot de passe par défaut en production
- **UTILISER** une URL admin personnalisée en production (ex: /backoffice/)
- **ACTIVER** l'authentification à deux facteurs (2FA) en production

---

## 🔄 **REDIRECTION AUTOMATIQUE**

Si un admin se connecte via `auth/login.php`, il sera **automatiquement redirigé** vers `/admin/index.php`.

Pas besoin de chercher le menu admin, c'est automatique ! 🎯
