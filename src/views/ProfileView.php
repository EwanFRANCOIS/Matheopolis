<?php

namespace src\views;

use src\views\components\Paragraph;
use src\views\components\Form;
use src\views\components\Input;
use src\views\components\Select;
use src\views\components\Button;
use src\views\components\Alert;

class ProfileView
{
    public function __construct(
        private readonly ?string $role,
        private readonly ?string $error = null,
        private readonly string|array|null $classInfo = null,
        private readonly ?array $students = [],
        private readonly ?array $classes = [],
        private readonly ?string $createdCode = null,
        private readonly ?string $success = null
    ) {
    }

    public function show(): string
    {
        $role = $this->role;
        $error = $this->error;
        $classInfo = $this->classInfo;
        $classes = $this->classes;
        $success = $this->success;

        $messages = [];
        if ($error) {
            $messages[] = $error;
        }
        $alertError = new Alert($messages);
        $alertSuccess = $success ? new Alert([$success], true) : null;

        $alertCode = $this->createdCode
            ? new Alert(["Code généré : " . $this->createdCode], true)
            : null;

        $buttonLabel = !empty($classes)
            ? 'Générer un nouveau code'
            : 'Créer ma classe';

        $classOptions = [];
        foreach ($classes as $class) {
            $classOptions[$class['code']] = $class['name'] . ' (' . $class['cycle'] . ')';
        }

        $formClass = new Form('index.php?action=profile&subaction=generate_code', [
            new Input(name: 'className',label: 'Nom de la classe :', type: 'text',placeholder: 'Ex : Seconde B', required: true),
            new Select('level', 'Niveau :', [
                'college' => 'Cycle Collège',
                'seconde' => 'Lycée : Seconde',
                'premiere' => 'Lycée : Première',
                'terminale' => 'Lycée : Terminale',
            ]),
            new Button($buttonLabel, 'submit'),
        ]);

        $alertStudentInit = new Alert([
            "Le mot de passe initial de l'élève est automatiquement le code de sa classe. Il choisira son propre mot de passe lors de sa première connexion à son compte."
        ], true);

        $formCreateStudent = new Form('index.php?action=profile', [
            new Input(name: 'action_type',type : 'hidden',value: 'create_student'),
            new Input(name: 'pseudo', label: 'Pseudo de l\'élève :', type: 'text',placeholder: 'Entrez le pseudo', required: true),

            new Select('code', 'Classe :', $classOptions),
            new Button('Créer l\'élève', 'submit'),
        ]);

        $alertCSV = new Alert(["Format attendu : colonnes nom, prenom"], true);

        $formImportClass = new Form(
            'index.php?action=profile',
            [
                new Input(name:'action_type',type: 'hidden', value: 'import_csv'),
                new Select('code', 'Classe :', $classOptions),
                new Input(name: 'fichier_eleves', label: 'Fichier CSV :',type:  'file', required: true),
                new Button('Importer la liste', 'submit'),
            ],
            'post',
            hasFiles: true
        );

        $deleteInfo = new Paragraph([
            'Attention : la suppression de votre profil effacera définitivement toutes vos données.'
        ]);
        $deleteForm = new Form('index.php?action=delete', [
            new Button('Supprimer mon profil', 'submit', 'action', 'delete', 'red'),
        ]);

        ob_start();
        ?>

<header>
    <span class="small">ESPACE PERSONNEL</span>
    <h1>Profil <?= $role === 'teacher' ? 'Enseignant' : ($role === 'student' ? 'Étudiant' : '') ?></h1>
</header>

<?php if ($error) : ?>
    <?= $alertError ?>
<?php endif; ?>

<?php if ($alertSuccess !== null) : ?>
    <?= $alertSuccess ?>
<?php endif; ?>

<div class="cards equal">

    <?php if ($role === 'teacher') : ?>

        <div class="colonne">
            <div class="card notebook watermark-card">
                <span class="small">NOUVELLE CLASSE</span>
                <h2>Créer une classe</h2>
                <?= $formClass ?>
                <?php if ($alertCode !== null) : ?>
                    <div style="margin-top: 16px;">
                        <?= $alertCode ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card parchment">
                <span class="small red">REGISTRE</span>
                <h2>Vos classes</h2>

                <?php if (!empty($classes)) : ?>
                    <ul class="class-list">
                        <?php foreach ($classes as $class) : ?>
                            <li class="class-item">
                                <div class="class-header">
                                    <h3><?= htmlspecialchars($class['name']) ?></h3>
                                    <span class="code-badge"><?= htmlspecialchars($class['code']) ?></span>
                                </div>
                                <p class="small red"><?= htmlspecialchars($class['cycle']) ?></p>
                                <?php if (!empty($class['students'])) : ?>
                                    <ul class="student-list">
                                        <?php foreach ($class['students'] as $student) : ?>
                                            <?php
                                            $formResetStudent = new Form('index.php?action=profile', [
                                                new Input(name: 'action_type', type: 'hidden', value: 'reset_student_password'),
                                                new Input(name: 'student_id', type: 'hidden', value: (string) $student['id']),
                                                new Button('Réinitialiser MDP', 'submit', class: 'btn-sm'),
                                            ]);
                                            ?>
                                            <li class="student-item">
                                                <div class="student-info">
                                                    <span class="student-name"><?= htmlspecialchars($student['username']) ?></span>
                                                    <span class="student-status">
                                                        <?= $student['needsPasswordSetup'] ? 'En attente de mot de passe' : 'Mot de passe défini' ?>
                                                    </span>
                                                </div>
                                                <div class="student-actions">
                                                    <?= $formResetStudent ?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>   
                                <?php else : ?>
                                    <p><em>Aucun élève inscrit pour le moment.</em></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p>Aucune classe enregistrée.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="colonne">
            <?php if (!empty($classes)) : ?>
                <div class="card notebook">
                    <span class="small">INSCRIPTION</span>
                    <h2>Ajouter un élève</h2>
                    <?= $alertStudentInit ?>
                    <?= $formCreateStudent ?>

                    <h2 style="margin-top: 32px;">Importer un fichier CSV</h2>
                    <?= $alertCSV ?>
                    <?= $formImportClass ?>
                </div>
            <?php else : ?>
                <div class="card notebook">
                    <span class="small">INSCRIPTION</span>
                    <h2>Gestion des élèves</h2>
                    <p>Créez d'abord une classe à gauche pour générer un code et inscrire vos élèves.</p>
                </div>
            <?php endif; ?>

            <div class="card danger-zone">
                <span class="small">PARAMÈTRES</span>
                <h2>Zone critique</h2>
                <?= $deleteInfo ?>
                <?= $deleteForm ?>
            </div>
        </div>

    <?php elseif ($role === 'student') : ?>

        <div class="colonne">
            <div class="card notebook watermark-card">
                <span class="small">CARNET D'APPRENTISSAGE</span>
                <h2>Votre classe</h2>
                <?php if (is_array($classInfo) && !empty($classInfo)) : ?>
                    <div class="class-header">
                        <h3><?= htmlspecialchars($classInfo['name'] ?? '') ?></h3>
                        <span class="code-badge"><?= htmlspecialchars($classInfo['classCode'] ?? '') ?></span>
                    </div>
                    <p>Cycle : <strong><?= htmlspecialchars($classInfo['cycle'] ?? '') ?></strong></p>
                <?php else : ?>
                    <p>Vous n'êtes rattaché à aucune classe pour le moment.</p>
                <?php endif; ?>
            </div>

            <div class="card danger-zone">
                <span class="small">PARAMÈTRES</span>
                <h2>Zone critique</h2>
                <?= $deleteInfo ?>
                <?= $deleteForm ?>
            </div>
        </div>

        <div class="colonne">
            <div class="card parchment">
                <span class="small red">SUIVI</span>
                <h2>Relevé des épreuves</h2>
                <p>Vos prochains scores de quiz et défis mathématiques apparaîtront ici.</p>
            </div>
        </div>

    <?php endif; ?>

</div>

        <?php
        return ob_get_clean();
    }
}