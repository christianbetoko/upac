# ENT UPAC — Cas d'utilisation

Espace numérique de travail, accessible sur `/ent`. Organisation des études selon le système LMD (semestres, UE / ECUE, crédits, sessions, jury).

Légende des priorités : **P1** = indispensable au lancement · **P2** = deuxième lot · **P3** = plus tard.

---

## 0. Acteurs

| Code | Acteur | Rôle dans l'ENT |
|---|---|---|
| ETU | Étudiant | Suit son parcours, ses notes, ses paiements |
| ENS | Enseignant (permanent, visiteur, vacataire) | Enseigne des ECUE, saisit les notes |
| CDP | Chef de département / coordinateur de filière | Pilote une filière, ses maquettes et ses enseignants |
| DOY | Doyen / Directeur de faculté | Valide au niveau de la faculté |
| SAC | Services académiques (scolarité) | Gère les étudiants : inscriptions, dossiers, relevés |
| SGA | Secrétariat Général Académique | Calendrier académique, programmes, jurys, diplômes |
| JUR | Président / secrétaire de jury | Délibère et publie les résultats |
| FIN | Finance (comptabilité, caisse) | Frais, paiements, échéanciers, reçus, rapports |
| SGD | Secrétariat Général Administratif / RH | Personnel, contrats, présences, documents administratifs |
| BIB | Bibliothèque | Ressources numériques, prêts |
| COM | Communication | Annonces, actualités internes |
| DIR | Recteur / Direction (PCA, Rectorat) | Consultation et pilotage (tableaux de bord) |
| ADM | Administrateur technique | Comptes, rôles, paramètres, sécurité |
| SYS | Système (tâches automatiques) | Rappels, calculs, notifications |

---

## 1. Cas communs à tous les acteurs

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-COM-01 | Se connecter (identifiant + mot de passe) | P1 |
| UC-COM-02 | Activer son compte au premier accès (lien reçu par email) | P1 |
| UC-COM-03 | Réinitialiser son mot de passe | P1 |
| UC-COM-04 | Se déconnecter, voir et fermer ses sessions actives | P1 |
| UC-COM-05 | Activer la double authentification (obligatoire pour FIN, SAC, SGA, ADM) | P2 |
| UC-COM-06 | Consulter et modifier son profil (photo, téléphone, adresse) | P1 |
| UC-COM-07 | Voir son tableau de bord personnalisé selon son rôle | P1 |
| UC-COM-08 | Recevoir des notifications (dans l'ENT, par email, plus tard par SMS) | P1 |
| UC-COM-09 | Consulter les annonces qui le concernent (tout le monde, une filière, une promotion, un rôle) | P1 |
| UC-COM-10 | Consulter le calendrier académique | P1 |
| UC-COM-11 | Envoyer et recevoir des messages internes | P3 |
| UC-COM-12 | Ouvrir une demande ou une réclamation (ticket) et suivre son traitement | P2 |
| UC-COM-13 | Changer de rôle actif (ex. un enseignant qui est aussi chef de département) | P2 |
| UC-COM-14 | Télécharger ses documents personnels | P1 |

---

## 2. Étudiant (ETU)

### Inscription et dossier
| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-ETU-01 | Retrouver son compte à partir de son dossier d'admission validé | P1 |
| UC-ETU-02 | Faire sa réinscription annuelle en ligne | P2 |
| UC-ETU-03 | Choisir ses UE optionnelles et son parcours (selon la maquette) | P2 |
| UC-ETU-04 | Compléter ou mettre à jour ses pièces justificatives | P1 |
| UC-ETU-05 | Télécharger sa carte d'étudiant (PDF avec QR code) | P1 |
| UC-ETU-06 | Demander une attestation (inscription, fréquentation, réussite) | P1 |
| UC-ETU-07 | Demander une réorientation interne ou externe (tronc commun L1) | P3 |
| UC-ETU-08 | Demander un transfert, une suspension ou un abandon | P3 |

### Pédagogie
| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-ETU-09 | Consulter sa maquette : UE, ECUE, crédits, volumes horaires | P1 |
| UC-ETU-10 | Consulter son emploi du temps (semaine, semestre) | P1 |
| UC-ETU-11 | Télécharger les supports de cours de ses ECUE | P1 |
| UC-ETU-12 | Rendre un devoir ou un TP en ligne avant la date limite | P2 |
| UC-ETU-13 | Consulter ses absences et justifier une absence | P2 |
| UC-ETU-14 | Consulter le calendrier de ses examens (session 1, rattrapage) | P1 |
| UC-ETU-15 | Évaluer les enseignements de façon anonyme | P3 |
| UC-ETU-16 | Déposer son sujet, son mémoire et son rapport de stage | P2 |

### Résultats
| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-ETU-17 | Consulter ses notes publiées (CC, examen, moyenne de l'UE) | P1 |
| UC-ETU-18 | Voir ses crédits capitalisés et sa progression (sur 60 par an, 180 en Licence) | P1 |
| UC-ETU-19 | Consulter la décision du jury : Admis, Enjambement, Ajourné, Redoublement | P1 |
| UC-ETU-20 | Télécharger son relevé de notes semestriel | P1 |
| UC-ETU-21 | Contester une note dans le délai prévu | P2 |
| UC-ETU-22 | Voir les UE à rattraper et s'inscrire au rattrapage | P2 |
| UC-ETU-23 | Demander son diplôme et son supplément au diplôme | P3 |

### Finances
| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-ETU-24 | Consulter sa situation financière : frais dus, payés, reste à payer | P1 |
| UC-ETU-25 | Payer en ligne (Mobile Money, carte via FlexPay) | P1 |
| UC-ETU-26 | Télécharger ses reçus | P1 |
| UC-ETU-27 | Voir son échéancier et recevoir des rappels | P2 |
| UC-ETU-28 | Demander un échelonnement ou une bourse | P3 |
| UC-ETU-29 | Voir les blocages liés aux impayés (ex. relevé non disponible) | P2 |

### Vie étudiante
| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-ETU-30 | S'inscrire aux événements de l'université | P2 |
| UC-ETU-31 | Consulter les offres de stage et d'emploi | P3 |
| UC-ETU-32 | Accéder à la bibliothèque numérique | P3 |

---

## 3. Enseignant (ENS)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-ENS-01 | Voir ses ECUE attribués par semestre et par promotion | P1 |
| UC-ENS-02 | Consulter son emploi du temps et ses salles | P1 |
| UC-ENS-03 | Consulter la liste des étudiants de chaque cours (exportable) | P1 |
| UC-ENS-04 | Déposer des supports de cours (PDF, liens, vidéos) | P1 |
| UC-ENS-05 | Publier un devoir ou un TP avec une date limite, puis corriger les rendus | P2 |
| UC-ENS-06 | Faire l'appel et enregistrer les présences d'une séance | P2 |
| UC-ENS-07 | Saisir les notes de contrôle continu | P1 |
| UC-ENS-08 | Saisir les notes d'examen (session 1, rattrapage) | P1 |
| UC-ENS-09 | Importer les notes depuis un fichier Excel | P2 |
| UC-ENS-10 | Valider et verrouiller sa grille de notes (plus modifiable ensuite) | P1 |
| UC-ENS-11 | Traiter une contestation de note | P2 |
| UC-ENS-12 | Remplir son cahier de texte (séances, heures effectuées) | P2 |
| UC-ENS-13 | Consulter ses heures dues, effectuées et complémentaires | P2 |
| UC-ENS-14 | Encadrer des mémoires : suivre les dépôts et donner un avis | P3 |
| UC-ENS-15 | Envoyer une annonce à ses étudiants | P2 |
| UC-ENS-16 | Déclarer ses disponibilités (enseignant visiteur ou vacataire) | P3 |
| UC-ENS-17 | Consulter ses paiements de vacations | P3 |

---

## 4. Chef de département / coordinateur (CDP) et Doyen (DOY)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-CDP-01 | Créer et modifier la maquette d'une filière : UE, ECUE, crédits, coefficients, volumes horaires | P1 |
| UC-CDP-02 | Attribuer les ECUE aux enseignants | P1 |
| UC-CDP-03 | Construire l'emploi du temps de la filière (en évitant les conflits de salle et d'enseignant) | P2 |
| UC-CDP-04 | Suivre l'avancement de la saisie des notes par cours | P1 |
| UC-CDP-05 | Relancer un enseignant en retard de saisie | P2 |
| UC-CDP-06 | Suivre les heures effectuées par rapport au programme | P2 |
| UC-CDP-07 | Valider les choix d'options et de parcours des étudiants | P2 |
| UC-CDP-08 | Donner un avis sur les réorientations et les transferts | P3 |
| UC-CDP-09 | Consulter les statistiques de la filière : réussite, absentéisme, effectifs | P2 |
| UC-DOY-01 | Valider les maquettes et les attributions de la faculté | P2 |
| UC-DOY-02 | Proposer la composition des jurys | P1 |
| UC-DOY-03 | Consulter le tableau de bord de la faculté | P2 |

---

## 5. Services académiques — gestion des étudiants (SAC)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-SAC-01 | Recevoir les dossiers d'admission, les vérifier, les valider ou les rejeter | P1 |
| UC-SAC-02 | Transformer un dossier admis en étudiant inscrit, avec création automatique du compte | P1 |
| UC-SAC-03 | Attribuer un matricule et affecter l'étudiant à une promotion, une filière et un niveau | P1 |
| UC-SAC-04 | Gérer les réinscriptions annuelles | P1 |
| UC-SAC-05 | Rechercher un étudiant et consulter son dossier complet | P1 |
| UC-SAC-06 | Modifier les informations d'un étudiant (avec historique des modifications) | P1 |
| UC-SAC-07 | Imprimer les cartes d'étudiant en lot | P1 |
| UC-SAC-08 | Traiter les demandes d'attestation et générer les documents | P1 |
| UC-SAC-09 | Gérer les changements de statut : suspension, abandon, exclusion, transfert | P2 |
| UC-SAC-10 | Traiter les réorientations | P3 |
| UC-SAC-11 | Organiser les examens : calendrier, salles, surveillants | P2 |
| UC-SAC-12 | Générer les listes d'émargement et les PV d'examen | P2 |
| UC-SAC-13 | Éditer les relevés de notes après délibération | P1 |
| UC-SAC-14 | Gérer les équivalences et les dispenses d'UE (transfert, ancien régime) | P3 |
| UC-SAC-15 | Exporter les listes et les statistiques (effectifs par filière, sexe, niveau, pour le ministère) | P1 |
| UC-SAC-16 | Gérer les salles et les capacités | P2 |

---

## 6. Secrétariat Général Académique (SGA)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-SGA-01 | Définir l'année académique, les semestres, les périodes d'examen et les dates limites | P1 |
| UC-SGA-02 | Paramétrer le règlement des études : seuils de validation, note éliminatoire, part CC / examen, seuil d'enjambement | P1 |
| UC-SGA-03 | Valider les maquettes des filières | P1 |
| UC-SGA-04 | Constituer les jurys et nommer leurs membres | P1 |
| UC-SGA-05 | Ouvrir et fermer les périodes de saisie des notes | P1 |
| UC-SGA-06 | Superviser les délibérations et valider les PV | P1 |
| UC-SGA-07 | Gérer la délivrance des diplômes et des suppléments au diplôme (numérotation, registre) | P2 |
| UC-SGA-08 | Vérifier l'authenticité d'un diplôme (QR code, page publique de vérification) | P2 |
| UC-SGA-09 | Gérer les mémoires : sujets, encadreurs, soutenances | P3 |
| UC-SGA-10 | Consulter les tableaux de bord académiques (réussite, rendement) | P2 |
| UC-SGA-11 | Gérer les partenariats académiques et la mobilité | P3 |

### Jury (JUR)
| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-JUR-01 | Consulter la grille de délibération calculée automatiquement : moyennes, compensations, crédits | P1 |
| UC-JUR-02 | Appliquer une décision collective ou individuelle (points de jury, avec justification enregistrée) | P1 |
| UC-JUR-03 | Arrêter les décisions : Admis, Enjambement, Ajourné, Redoublement | P1 |
| UC-JUR-04 | Générer et signer le PV de délibération | P1 |
| UC-JUR-05 | Publier les résultats vers les étudiants | P1 |
| UC-JUR-06 | Rouvrir une délibération (avec double validation et trace) | P2 |

---

## 7. Finance (FIN)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-FIN-01 | Paramétrer les frais par année, filière et niveau (inscription, minerval, frais connexes) | P1 |
| UC-FIN-02 | Définir les échéanciers (tranches et dates) | P1 |
| UC-FIN-03 | Consulter la situation financière de n'importe quel étudiant | P1 |
| UC-FIN-04 | Enregistrer un paiement reçu en caisse ou par banque, et éditer le reçu | P1 |
| UC-FIN-05 | Suivre et rapprocher les paiements en ligne FlexPay | P1 |
| UC-FIN-06 | Annuler ou rembourser un paiement (avec justification et double validation) | P2 |
| UC-FIN-07 | Accorder une réduction, une bourse, une exonération ou un échelonnement | P2 |
| UC-FIN-08 | Définir les blocages pour impayés (accès aux relevés, examens, diplômes) | P2 |
| UC-FIN-09 | Envoyer des relances automatiques ou manuelles | P2 |
| UC-FIN-10 | Consulter les rapports : encaissements par jour et par période, impayés, prévisions | P1 |
| UC-FIN-11 | Faire la clôture de caisse journalière | P2 |
| UC-FIN-12 | Exporter vers la comptabilité (Excel) | P2 |
| UC-FIN-13 | Calculer et payer les vacations des enseignants (selon les heures validées) | P3 |
| UC-FIN-14 | Gérer les comptes bancaires de l'université (déjà présent dans le backoffice) | P2 |

---

## 8. Secrétariat Général Administratif / RH (SGD)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-SGD-01 | Gérer les dossiers du personnel (académique et administratif) | P2 |
| UC-SGD-02 | Créer les comptes ENT du personnel et leur attribuer un rôle | P1 |
| UC-SGD-03 | Gérer les contrats, les grades et les affectations | P3 |
| UC-SGD-04 | Gérer les congés et les absences du personnel | P3 |
| UC-SGD-05 | Produire les documents administratifs (attestations de service, ordres de mission) | P3 |
| UC-SGD-06 | Diffuser des notes de service et des circulaires | P2 |
| UC-SGD-07 | Gérer le courrier entrant et sortant | P3 |
| UC-SGD-08 | Gérer le patrimoine : salles, équipements | P3 |

---

## 9. Autres acteurs

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-BIB-01 | Gérer la bibliothèque numérique (mémoires, revues, ouvrages) | P3 |
| UC-BIB-02 | Gérer les prêts et les retours | P3 |
| UC-COM-15 | Publier des annonces ciblées (rôle, filière, promotion) | P1 |
| UC-DIR-01 | Consulter les tableaux de bord globaux : effectifs, réussite, finances, recouvrement | P2 |
| UC-DIR-02 | Consulter et exporter les rapports institutionnels (ministère, conseil d'administration) | P2 |
| UC-ADM-01 | Créer, désactiver et réactiver des comptes ; importer des comptes en masse | P1 |
| UC-ADM-02 | Gérer les rôles et les permissions | P1 |
| UC-ADM-03 | Consulter le journal d'audit : qui a modifié quoi (notes, paiements, dossiers) | P1 |
| UC-ADM-04 | Paramétrer l'ENT (logo, emails, SMS, FlexPay) | P2 |
| UC-ADM-05 | Gérer les sauvegardes et la maintenance | P2 |

---

## 10. Tâches automatiques (SYS)

| ID | Cas d'utilisation | Prio |
|---|---|---|
| UC-SYS-01 | Calculer les moyennes, compensations et crédits selon le règlement des études | P1 |
| UC-SYS-02 | Envoyer les rappels : échéances, dates limites de devoirs, examens | P2 |
| UC-SYS-03 | Notifier la publication des notes et des résultats | P1 |
| UC-SYS-04 | Synchroniser le statut des paiements FlexPay | P1 |
| UC-SYS-05 | Archiver l'année académique en fin d'année | P2 |
| UC-SYS-06 | Verrouiller les saisies à la date limite | P1 |

---

## 11. Découpage proposé en lots

1. **Lot 1 : socle et scolarité.**
   - Comptes, rôles et connexion (UC-COM-01 à 07, UC-ADM-01 à 03).
   - Passage du dossier d'admission à l'étudiant inscrit (UC-SAC-01 à 05).
   - Profil de l'étudiant, carte d'étudiant et attestations.
   - Annonces.
2. **Lot 2 : finances.**
   - Frais, échéanciers, situation financière et paiements FlexPay, en réutilisant le code existant.
   - Reçus et rapports (UC-FIN-01 à 05, 10 ; UC-ETU-24 à 26).
3. **Lot 3 : pédagogie et notes.**
   - Maquettes LMD et attributions (UC-CDP-01, 02).
   - Supports de cours, emploi du temps, saisie et verrouillage des notes (UC-ENS-01 à 10).
   - Consultation des notes et des crédits par l'étudiant.
4. **Lot 4 : jury et documents officiels.**
   - Paramétrage du règlement des études (UC-SGA-02).
   - Délibération, PV, publication des résultats, relevés (UC-JUR-01 à 05).
5. **Lot 5 : le reste.**
   - Présences, devoirs, mémoires, contestations, RH, bibliothèque, tableaux de bord de direction, diplômes vérifiables.

## Questions à trancher

- **Rôles multiples :** un enseignant peut-il aussi être chef de département ou membre d'un jury ? (je le recommande)
- **Notes :** la Finance bloque-t-elle l'accès aux notes, ou seulement aux relevés officiels, en cas d'impayé ?
- **Règlement des études :** quelle part pour le contrôle continu et l'examen (40/60 ou 30/70), quelle note éliminatoire (07 ou 08), quel seuil d'enjambement (45 crédits) ?
- **Notifications par SMS :** faut-il les prévoir (fournisseur local) ?
- **Données existantes :** faut-il reprendre des étudiants et des notes des années précédentes (import Excel) ?
