<?php

namespace controllers;

/**
 * Description of Emplois Controller
 *
 * @author a621267
 */
class Emplois extends \controllers\Application
{
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app)
    {
        try {
            $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);

            // Vérifier l'ID de l'employeur
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
                $app->addLogs('Session démarrée', \constantes\Constantes::LOG_INFO, __FILE__);
            }

            $employer_id = $app->getRoute()->getService()->getSessionMemberId();
            $app->addLogs('Valeur de employer_id: ' . ($employer_id ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);

            if (!$employer_id) {
                $app->addLogs('Utilisateur non connecté, redirection vers login.php', \constantes\Constantes::LOG_INFO, __FILE__);
                try {
                    $app->setAppMessage('danger', 'Vous devez être connecté pour accéder à cette page.');
                    $route = $app->getRoute();
                    if ($route && method_exists($route, 'redirect')) {
                        $app->addLogs('Tentative de redirection vers login.php', \constantes\Constantes::LOG_INFO, __FILE__);
                        $app->getRoute()->redirect('login.php');
                    } else {
                        $app->addLogs('Erreur: getRoute() ou redirect() invalide', \constantes\Constantes::LOG_ERROR, __FILE__);
                        $app->setAppMessage('danger', 'Erreur interne lors de la redirection.');
                    }
                } catch (\Throwable $e) {
                    $app->addLogs('Erreur lors de la redirection: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                    $app->setAppMessage('danger', 'Erreur lors de la vérification de connexion: ' . $e->getMessage());
                }
            }

            // Gestion de l'affichage du formulaire "Ajouter une nouvelle offre"
            try {
                $route = $app->getRoute();
                if ($route && method_exists($route, 'getCurrentPath')) {
                    $currentPath = $route->getCurrentPath();
                    $app->addLogs('Chemin actuel: ' . ($currentPath ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                } else {
                    $app->addLogs('Erreur: getRoute() ou getCurrentPath() invalide', \constantes\Constantes::LOG_ERROR, __FILE__);
                    $currentPath = null;
                }

                $postData = null;
                if (isset($this->inputPost) && method_exists($this->inputPost, 'get')) {
                    $postData = $this->inputPost->get();
                    $app->addLogs('Données POST: ' . json_encode($postData ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                } else {
                    $app->addLogs('Erreur: inputPost ou get() invalide', \constantes\Constantes::LOG_ERROR, __FILE__);
                }

                if ($currentPath === '/emplois/ajouter-une-offre' && empty($postData)) {
                    $app->addLogs('Affichage de la page ajouter-une-offre', \constantes\Constantes::LOG_INFO, __FILE__);
                    $app->setViewData('contract_types', ['CDI', 'CDD', 'Freelance', 'Stage']);
                    $app->setView('ajouter-une-offre.xhtml');
                    return;
                }
            } catch (\Throwable $e) {
                $app->addLogs('Erreur dans l\'affichage de la page: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                $app->setAppMessage('danger', 'Une erreur est survenue lors du chargement de la page: ' . $e->getMessage());
            }

            // Gestion de la suppression d'une offre
            if (!is_null($this->inputPost->get('delete_job'))) {
                $job_id = (int)$this->inputPost->get('job_id');
                $app->addLogs('Tentative de suppression de l\'offre ID: ' . $job_id, \constantes\Constantes::LOG_INFO, __FILE__);
                $job = $app->getRoute()->db_get()->getRecordById('jobs', 'employer_id', $employer_id);
                if (sizeof($job) > 0) {
                    $rs = $app->getRoute()->db_get()->deleteRecordById('applications', 'job_id', $job_id);
                    if ($rs >= 0) {
                        $rs2 = $app->getRoute()->db_get()->deleteRecordById('payments', 'job_id', $job_id);
                        if ($rs2 >= 0) {
                            $rs3 = $app->getRoute()->db_get()->deleteRecordById('jobs', 'id', $job_id);
                            if ($rs3 > 0) {
                                $app->setAppMessage('success', 'Offre supprimée avec succès.');
                            } else {
                                $app->setAppMessage('warning', 'Erreur lors de la suppression de l\'offre.');
                            }
                        } else {
                            $app->setAppMessage('warning', 'Erreur lors de la suppression des paiements associés.');
                        }
                    } else {
                        $app->setAppMessage('danger', 'Erreur lors de la suppression des candidatures associées.');
                    }
                } else {
                    $app->setAppMessage('danger', 'Offre introuvable ou non autorisée.');
                }
            }

            // Gestion du formulaire "Publier une nouvelle offre"
            if (!is_null($this->inputPost->get('post_job'))) {
                $app->addLogs('Soumission du formulaire pour ajouter une offre', \constantes\Constantes::LOG_INFO, __FILE__);
                $app->getRoute()->getService()->setSessionData('pending_job', [
                    'employer_id' => $employer_id,
                    'title' => $this->sanitizeInput($this->inputPost->get('title')),
                    'description' => $this->sanitizeInput($this->inputPost->get('description')),
                    'location' => $this->sanitizeInput($this->inputPost->get('location')),
                    'company' => $this->sanitizeInput($this->inputPost->get('company')),
                    'contract_type' => $this->sanitizeInput($this->inputPost->get('contract_type')),
                    'salary' => !empty($this->inputPost->get('salary')) ? (float)$this->inputPost->get('salary') : null
                ]);
                $app->getRoute()->redirect('payment.php');
            }

            // Filtres pour les offres
            $job_status_filter = $this->inputGet->get('job_status') ?? '';
            $sql = "SELECT * FROM jobs WHERE employer_id = :employer_id";
            $params = ['employer_id' => $employer_id];
            $app->addLogs('Params pour la requête des offres: ' . json_encode($params), \constantes\Constantes::LOG_INFO, __FILE__);

            if ($job_status_filter) {
                $sql .= " AND status = :status";
                $params['status'] = $job_status_filter;
            }
            $sql .= " ORDER BY created_at DESC";
            $app->addLogs('Requête SQL pour les offres: ' . $sql, \constantes\Constantes::LOG_INFO, __FILE__);

            // Vérifier si db_get() retourne un objet valide
            $db = $app->getRoute()->db_get();
            if (!$db) {
                $app->addLogs('Erreur: db_get() a retourné null', \constantes\Constantes::LOG_ERROR, __FILE__);
                $app->setAppMessage('danger', 'Erreur de connexion à la base de données.');
                $jobs = [];
            } else {
                if (!method_exists($db, 'query')) {
                    $app->addLogs('Erreur: db->query() n\'est pas une méthode valide', \constantes\Constantes::LOG_ERROR, __FILE__);
                    $app->setAppMessage('danger', 'Erreur interne dans l\'accès à la base de données.');
                    $jobs = [];
                } else {
                    $app->addLogs('Requête SQL: ' . $sql, \constantes\Constantes::LOG_INFO, __FILE__);
                    $app->addLogs('Paramètres: ' . json_encode($params), \constantes\Constantes::LOG_INFO, __FILE__);
                    try {
                        $result = $db->query($sql, $params);
                        $jobs = $result ? $result->fetchAll() : [];
                        $app->addLogs('Nombre d\'offres récupérées: ' . count($jobs), \constantes\Constantes::LOG_INFO, __FILE__);
                    } catch (\Throwable $e) {
                        $app->addLogs('Erreur lors de l\'exécution de la requête: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                        $app->setAppMessage('danger', 'Erreur lors de la récupération des offres: ' . $e->getMessage());
                        $jobs = [];
                    }
                }
            }

            // Récupérer toutes les offres pour le menu déroulant des candidatures
            $sql = "SELECT id, title FROM jobs WHERE employer_id = :employer_id AND status = 'published'";
            $app->addLogs('Requête SQL pour toutes les offres: ' . $sql, \constantes\Constantes::LOG_INFO, __FILE__);
            $params = ['employer_id' => $employer_id];
            $app->addLogs('Paramètres: ' . json_encode($params), \constantes\Constantes::LOG_INFO, __FILE__);
            try {
                $db = $app->getRoute()->db_get();
                if (!$db || !method_exists($db, 'query')) {
                    $app->addLogs('Erreur: db_get() a retourné null ou query() n\'est pas une méthode valide', \constantes\Constantes::LOG_ERROR, __FILE__);
                    $app->setAppMessage('danger', 'Erreur de connexion à la base de données.');
                    $all_jobs = [];
                } else {
                    $result = $db->query($sql, $params);
                    $all_jobs = $result ? $result->fetchAll() : [];
                    $app->addLogs('Nombre d\'offres récupérées pour le menu: ' . count($all_jobs), \constantes\Constantes::LOG_INFO, __FILE__);
                }
            } catch (\Throwable $e) {
                $app->addLogs('Erreur lors de la récupération des offres pour le menu: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                $app->setAppMessage('danger', 'Erreur lors de la récupération des offres pour le menu: ' . $e->getMessage());
                $all_jobs = [];
            }

            // Filtres pour les candidatures
            $job_id_filter = $this->inputGet->get('job_id') ? (int)$this->inputGet->get('job_id') : 0;
            $application_sort_by = $this->inputGet->get('application_sort_by') ?? 'created_at DESC';

            $sql = "SELECT a.*, j.title, u.username, u.email 
                    FROM applications a 
                    JOIN jobs j ON a.job_id = j.id 
                    JOIN users u ON a.candidate_id = u.id 
                    WHERE j.employer_id = :employer_id AND j.status = 'published'";
            $params = ['employer_id' => $employer_id];

            if ($job_id_filter) {
                $sql .= " AND a.job_id = :job_id";
                $params['job_id'] = $job_id_filter;
            }

            $sql .= " ORDER BY a." . ($application_sort_by === 'created_at ASC' ? 'created_at ASC' : 'created_at DESC');
            $app->addLogs('Requête SQL pour les candidatures: ' . $sql, \constantes\Constantes::LOG_INFO, __FILE__);
            $app->addLogs('Paramètres: ' . json_encode($params), \constantes\Constantes::LOG_INFO, __FILE__);
            try {
                $db = $app->getRoute()->db_get();
                if (!$db || !method_exists($db, 'query')) {
                    $app->addLogs('Erreur: db_get() a retourné null ou query() n\'est pas une méthode valide', \constantes\Constantes::LOG_ERROR, __FILE__);
                    $app->setAppMessage('danger', 'Erreur de connexion à la base de données.');
                    $applications = [];
                } else {
                    $result = $db->query($sql, $params);
                    $applications = $result ? $result->fetchAll() : [];
                    $app->addLogs('Nombre de candidatures récupérées: ' . count($applications), \constantes\Constantes::LOG_INFO, __FILE__);
                }
            } catch (\Throwable $e) {
                $app->addLogs('Erreur lors de la récupération des candidatures: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                $app->setAppMessage('danger', 'Erreur lors de la récupération des candidatures: ' . $e->getMessage());
                $applications = [];
            }

            // Récupérer les messages de succès ou d'erreur
            try {
                $success = null;
                $route = $app->getRoute();
                $app->addLogs('Résultat de getRoute(): ' . ($route ? 'valide' : 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                if ($route && method_exists($route, 'getService')) {
                    $service = $route->getService();
                    $app->addLogs('Résultat de getService(): ' . ($service ? 'valide' : 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                    if ($service && method_exists($service, 'getSessionData')) {
                        $success = $service->getSessionData('success');
                        $app->addLogs('Données de session "success": ' . ($success ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                    } else {
                        $app->addLogs('Erreur: getSessionData() non disponible ou service invalide', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                } else {
                    $app->addLogs('Erreur: getService() non disponible ou route invalide', \constantes\Constantes::LOG_ERROR, __FILE__);
                }

                if ($success) {
                    $app->setAppMessage('success', $success);
                    if ($route && $service && method_exists($service, 'unsetSessionData')) {
                        $service->unsetSessionData('success');
                    } else {
                        $app->addLogs('Erreur: impossible de unsetSessionData pour "success"', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                }

                $error = null;
                if ($route && method_exists($route, 'getService')) {
                    $service = $route->getService();
                    if ($service && method_exists($service, 'getSessionData')) {
                        $error = $service->getSessionData('error');
                        $app->addLogs('Données de session "error": ' . ($error ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                    }
                }

                if ($error) {
                    $app->setAppMessage('danger', $error);
                    if ($route && $service && method_exists($service, 'unsetSessionData')) {
                        $service->unsetSessionData('error');
                    } else {
                        $app->addLogs('Erreur: impossible de unsetSessionData pour "error"', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                }

                $payment_success = null;
                if ($route && method_exists($route, 'getService')) {
                    $service = $route->getService();
                    if ($service && method_exists($service, 'getSessionData')) {
                        $payment_success = $service->getSessionData('payment_success');
                        $app->addLogs('Données de session "payment_success": ' . ($payment_success ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                    }
                }

                if ($payment_success) {
                    $app->setAppMessage('success', $payment_success);
                    if ($route && $service && method_exists($service, 'unsetSessionData')) {
                        $service->unsetSessionData('payment_success');
                    } else {
                        $app->addLogs('Erreur: impossible de unsetSessionData pour "payment_success"', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                }

                $payment_error = null;
                if ($route && method_exists($route, 'getService')) {
                    $service = $route->getService();
                    if ($service && method_exists($service, 'getSessionData')) {
                        $payment_error = $service->getSessionData('payment_error');
                        $app->addLogs('Données de session "payment_error": ' . ($payment_error ?? 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                    }
                }

                if ($payment_error) {
                    $app->setAppMessage('danger', $payment_error);
                    if ($route && $service && method_exists($service, 'unsetSessionData')) {
                        $service->unsetSessionData('payment_error');
                    } else {
                        $app->addLogs('Erreur: impossible de unsetSessionData pour "payment_error"', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                }
            } catch (\Throwable $e) {
                $app->addLogs('Erreur lors de la récupération des données de session: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                $app->setAppMessage('danger', 'Une erreur est survenue lors du traitement des messages: ' . $e->getMessage());
            }

            // Variables à passer à la vue
            try {
                $app->addLogs('Vérification des données avant setViewData - Pays: ' . json_encode(isset($this->Pays) ? $this->Pays : 'non défini'), \constantes\Constantes::LOG_INFO, __FILE__);
                $app->addLogs('Vérification des données avant setViewData - EtudesFormBillet: ' . json_encode(isset($this->EtudesFormBillet) ? get_class($this->EtudesFormBillet) : 'non défini'), \constantes\Constantes::LOG_INFO, __FILE__);
                $app->addLogs('État de EtudesFormBillet avant setViewData: ' . json_encode(isset($this->EtudesFormBillet) ? get_object_vars($this->EtudesFormBillet) : 'null'), \constantes\Constantes::LOG_INFO, __FILE__);
                $app->addLogs('Valeur de $jobs avant setViewData: ' . json_encode($jobs), \constantes\Constantes::LOG_INFO, __FILE__);
                $app->addLogs('Valeur de $all_jobs avant setViewData: ' . json_encode($all_jobs), \constantes\Constantes::LOG_INFO, __FILE__);
                $app->addLogs('Valeur de $applications avant setViewData: ' . json_encode($applications), \constantes\Constantes::LOG_INFO, __FILE__);
                if (is_object($app) && method_exists($app, 'setViewData')) {
                    $app->setViewData('jobs', $jobs);
                    $app->addLogs('Données "jobs" définies pour la vue: ' . json_encode($jobs), \constantes\Constantes::LOG_INFO, __FILE__);
                    $app->setViewData('all_jobs', $all_jobs);
                    $app->addLogs('Données "all_jobs" définies pour la vue: ' . json_encode($all_jobs), \constantes\Constantes::LOG_INFO, __FILE__);
                    $app->setViewData('applications', $applications);
                    $app->addLogs('Données "applications" définies pour la vue: ' . json_encode($applications), \constantes\Constantes::LOG_INFO, __FILE__);
                    $app->setViewData('redirect_url', 'employer_dashboard.php');
                    $app->addLogs('Données "redirect_url" définies pour la vue: employer_dashboard.php', \constantes\Constantes::LOG_INFO, __FILE__);
                    $app->setViewData('Pays', isset($this->Pays) ? $this->Pays : []);
                    // Initialisation avec les propriétés attendues
                    if (isset($this->EtudesFormBillet) && is_object($this->EtudesFormBillet)) {
                        $app->setViewData('EtudesFormBillet', $this->EtudesFormBillet);
                        $app->addLogs('EtudesFormBillet existant utilisé: ' . json_encode(get_object_vars($this->EtudesFormBillet)), \constantes\Constantes::LOG_INFO, __FILE__);
                    } else {
                        $defaultEtudesFormBillet = new \stdClass();
                        $defaultEtudesFormBillet->Titre = '';
                        $defaultEtudesFormBillet->Prenom = '';
                        $defaultEtudesFormBillet->Nom = '';
                        $defaultEtudesFormBillet->Email = '';
                        $defaultEtudesFormBillet->Telephone = '';
                        $defaultEtudesFormBillet->Pays = '';
                        $defaultEtudesFormBillet->Ville = '';
                        $defaultEtudesFormBillet->Compagnies = '';
                        $defaultEtudesFormBillet->Typevoyage = '';
                        $defaultEtudesFormBillet->Datevoyage = '';
                        $defaultEtudesFormBillet->Dateretour = '';
                        $defaultEtudesFormBillet->Assurance = '';
                        $defaultEtudesFormBillet->Visitemedicale = '';
                        $defaultEtudesFormBillet->Accueil = '';
                        $app->setViewData('EtudesFormBillet', $defaultEtudesFormBillet);
                        $app->addLogs('EtudesFormBillet non défini, instance par défaut utilisée: ' . json_encode(get_object_vars($defaultEtudesFormBillet)), \constantes\Constantes::LOG_INFO, __FILE__);
                    }
                    // Rendre les variables globales pour compatibilité
                    global $jobs, $all_jobs, $applications, $EtudesFormBillet;
                    $jobs = $app->getViewData('jobs');
                    $all_jobs = $app->getViewData('all_jobs');
                    $applications = $app->getViewData('applications');
                    $EtudesFormBillet = $app->getViewData('EtudesFormBillet');
                } else {
                    $app->addLogs('Erreur: $app invalide ou setViewData() non disponible', \constantes\Constantes::LOG_ERROR, __FILE__);
                }
            } catch (\Throwable $e) {
                $app->addLogs('Erreur lors de la définition des données de vue: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
                $app->setAppMessage('danger', 'Une erreur est survenue lors du chargement des données pour la vue: ' . $e->getMessage());
            }
        } catch (\Throwable $e) {
            $app->addLogs('Erreur fatale dans control: ' . $e->getMessage(), \constantes\Constantes::LOG_ERROR, __FILE__);
            $app->setAppMessage('danger', 'Une erreur fatale s\'est produite : ' . $e->getMessage());
        }
    }

    /**
     * Sanitize input data
     * @param string $input
     * @return string
     */
    private function sanitizeInput($input)
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}