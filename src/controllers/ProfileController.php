<?php

namespace src\controllers;

use src\core\DatabaseConnection;
use src\core\Response;
use src\core\Request;
use src\core\View;
use src\models\ClassModel;
use src\core\ExceptionDatabaseController;
use PDOException;
use Exception;
use src\views\ProfileView;

class ProfileController {
    public function __construct(private readonly View $view) {}

    public function execute(Request $request): Response {


     // On vérifie que l'utilisateur est bien connecté avant d'afficher le profil
        $userId = $request->session('userId');
        $role = $request->session('role');
        if ($userId === null) {
            return Response::redirect('/index.php?action=login');
        }


        $userId = (int) $userId;
        $error = null;
        $currentClass = null;
        $createdCode = null;
        $classes = [];
        $students = [];
        $success = null;

         // Si on revient d'une redirection après une action réussie, on prépare le message de confirmation
        if ($request->get('created') === 'student') {
            $success = 'Compte élève créé. L\'élève peut se connecter avec son pseudo et le code de sa classe pour choisir son mot de passe.';
        } elseif ($request->get('imported') !== null && is_numeric($request->get('imported'))) {
            $success = (int) $request->get('imported') . ' élève(s) importé(s). Chaque élève peut se connecter avec son pseudo et le code de sa classe.';
        } elseif (is_string($request->get('reset_student')) && $request->get('reset_student') !== '') {
            $success = 'Le mot de passe de ' . $request->get('reset_student') . ' a été réinitialisé. L\'élève peut se reconnecter avec son pseudo et le code de sa classe.';
        }

        if ($role === 'teacher') {

            $classModel = new ClassModel(DatabaseConnection::getInstance());
             // Si un formulaire enseignant a été envoyé en POST, on traite l'action demandée
            if ($request->method === 'POST') {
                $actionType = $request->post('action_type');

                // 1. Création d'une nouvelle classe et génération de son code
                if ($request->get('subaction') === 'generate_code') {
                    $nomClasse = trim((string) $request->post('className'));
                    $cycle = trim((string) $request->post('level'));

                    if ($nomClasse === '' || $cycle === '') {
                        $error = 'Veuillez indiquer un nom et un cycle de classe.';
                    } else {
                        try {
                            $createdCode = $classModel->addClass($userId, $nomClasse, $cycle);
                        } catch (\RuntimeException $e) {
                            $error = $e->getMessage();
                        } catch (ExceptionDatabaseController | PDOException | Exception $e) {
                            error_log('Création de classe impossible : ' . $e->getMessage());
                            $error = 'Erreur : le code de classe ne peut pas être créé.';
                        }
                    }

                // 2. Création manuelle d'un élève (mot de passe initial = code de la classe)
                } elseif ($actionType === 'create_student') {
                    $pseudo = trim((string) $request->post('pseudo'));
                    $codeClasse = trim((string) $request->post('code'));

                    if ($codeClasse === '' || $pseudo === '') {
                        $error = 'Veuillez indiquer un pseudo et sélectionner une classe.';
                    } else {
                        try {
                            $classModel->createStudent($userId, $pseudo, $codeClasse);
                            return Response::redirect('/index.php?action=profile&created=student');
                        } catch (\RuntimeException $e) {
                            $error = $e->getMessage();
                        } catch (ExceptionDatabaseController | PDOException | Exception $e) {
                            $error = 'Erreur : ce pseudo existe déjà ou le compte ne peut pas être créé.';
                        }
                    }

                // 3. Import d'une liste d'élèves depuis un fichier CSV
                } elseif ($actionType === 'import_csv') {
                    $codeClasse = trim((string) $request->post('code'));
                    $fichier = $_FILES['fichier_eleves'] ?? null;

                    if ($codeClasse === '') {
                        $error = 'Veuillez sélectionner une classe.';
                    } elseif (!$fichier || $fichier['error'] !== UPLOAD_ERR_OK) {
                        $error = 'Veuillez sélectionner un fichier CSV valide.';
                    } else {
                        try {
                            $count = $classModel->importStudentsCsv($userId, $codeClasse, $fichier['tmp_name']);
                            return Response::redirect('/index.php?action=profile&imported=' . $count);
                        } catch (ExceptionDatabaseController | PDOException | Exception $e) {
                            $error = 'Erreur lors de l\'importation : ' . $e->getMessage();
                        }
                    }

                // 4. Réinitialisation du mot de passe d'un élève avec le code de sa classe
                } elseif ($actionType === 'reset_student_password') {
                    $studentId = (int) $request->post('student_id');

                    if ($studentId <= 0) {
                        $error = 'Élève invalide.';
                    } else {
                        try {
                            $username = $classModel->resetStudentPassword($userId, $studentId);
                            return Response::redirect('/index.php?action=profile&reset_student=' . urlencode($username));
                        } catch (\RuntimeException $e) {
                            $error = $e->getMessage();
                        } catch (ExceptionDatabaseController | PDOException | Exception $e) {
                            error_log('Réinitialisation mot de passe élève impossible : ' . $e->getMessage());
                            $error = 'Impossible de réinitialiser le mot de passe de cet élève.';
                        }
                    }
                }
            }

             // On charge les classes et élèves du prof (après les potentiels ajouts/resets en POST)
            try {
                // Récupération du code actuel et des élèves pour affichage normal de la page
                $classes = $classModel->getClassesByTeacher($userId);
            } catch (Exception $e) {
                $error ??= 'Impossible de charger les informations de la classe.';
            }

        } else if ($role === 'student') {
            $classModel = new ClassModel(DatabaseConnection::getInstance());
            

            // Pour un élève, on récupère juste les infos de sa classe
            try {
                $currentClass = $classModel->getClassInfo($userId);
            } catch (ExceptionDatabaseController | PDOException | Exception $e) {
                $error = 'Impossible de récupérer le nom de la classe.';
            }
        }

        $vue = (new ProfileView(
            $role,
            $error, 
            $currentClass,
            $students,
            $classes,
            $createdCode,
            $success
        ))->show();
        return $this->view->render('profile', $vue);
    }
}
