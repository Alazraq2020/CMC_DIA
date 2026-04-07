<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Candidat - Exercice Routage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        
        /* Sidebar Styles (Identique) */
        .sidebar { height: 100vh; width: 260px; position: fixed; top: 0; left: 0; background-color: #212529; color: white; padding-top: 20px; z-index: 1000; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar .brand { padding: 15px 20px; border-bottom: 1px solid #343a40; margin-bottom: 20px; font-weight: bold; font-size: 1.2rem; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; font-size: 1.05rem; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: #343a40; border-left: 4px solid #0d6efd; }
        
        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; }
        
        /* Profile Layout */
        .profile-header { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; border-radius: 10px 10px 0 0; padding: 30px; position: relative; }
        .profile-avatar { width: 130px; height: 130px; border-radius: 50%; border: 4px solid white; object-fit: cover; position: absolute; bottom: -65px; left: 30px; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .profile-body { padding: 80px 30px 30px 30px; }
        
        /* Styled Code Blocks */
        pre.code-block { background-color: #282c34; color: #abb2bf; padding: 15px; border-radius: 8px; border-left: 5px solid #198754; font-family: 'Courier New', Courier, monospace; font-size: 0.9rem; overflow-x: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .code-block .keyword { color: #c678dd; }
        .code-block .string { color: #98c379; }
        .code-block .var { color: #e06c75; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand text-center">
            <i class="fa-brands fa-laravel text-danger fs-3 mb-2"></i><br>
            Lab App Mobile & Web
        </div>
        <a href="#"><i class="fa-solid fa-user-plus me-2"></i> Créer un profil</a>
        <a href="#" class="active"><i class="fa-solid fa-id-card me-2"></i> Aperçu du profil</a>
    </div>

    <div class="main-content">
        
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i>
            <strong>Succès !</strong> Profil généré et récupéré via la route statique avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <div class="card shadow-sm border-0 mb-4 rounded-3">
            <div class="profile-header mb-5">
                <h3 class="mb-0">Dossier Candidat</h3>
                <p class="mb-0 opacity-75">Développeur Digital - Option Applications Mobiles</p>
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=212529&color=fff&size=150" alt="Avatar" class="profile-avatar">
            </div>
            
            <div class="profile-body">
                <div class="row">
                    <div class="col-md-7 border-end pe-4">
                        <h4 class="text-primary mb-4"><i class="fa-solid fa-address-card me-2"></i>Informations Personnelles</h4>
                        
                        <div class="d-flex mb-3">
                            <div class="me-3 text-muted"><i class="fa-solid fa-user fa-fw fs-5"></i></div>
                            <div>
                                <h6 class="mb-0 text-muted">Nom Complet</h6>
                                <p class="mb-0 fw-bold fs-5"><?=$nom.' '.$prenom;?></p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-3">
                            <div class="me-3 text-muted"><i class="fa-solid fa-map-location-dot fa-fw fs-5"></i></div>
                            <div>
                                <h6 class="mb-0 text-muted">Adresse</h6>
                                <p class="mb-0"><?=$adresse;?></p>
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="me-3 text-muted"><i class="fa-solid fa-phone fa-fw fs-5"></i></div>
                            <div>
                                <h6 class="mb-0 text-muted">Téléphone</h6>
                                <p class="mb-0"><?=$tel;?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 ps-4">
                        <h4 class="text-primary mb-4"><i class="fa-solid fa-laptop-code me-2"></i>Expertise Technique</h4>
                        
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach($skills as $sk):?>
                            <span class="badge <?=$skills_style[$sk][0]?> fs-6 py-2 px-3"><i class="<?=$skills_style[$sk][1]?> me-1"></i><?=$sk;?></span>
                            <?php endforeach?>
                            <!-- <span class="badge bg-warning text-dark fs-6 py-2 px-3"><i class="fa-brands fa-js me-1"></i> JavaScript</span>
                            <span class="badge bg-danger fs-6 py-2 px-3"><i class="fa-brands fa-laravel me-1"></i> Laravel</span>
                            <span class="badge bg-primary fs-6 py-2 px-3"><i class="fa-solid fa-mobile-screen-button me-1"></i> Dart</span>
                            <span class="badge bg-info text-dark fs-6 py-2 px-3"><i class="fa-brands fa-flutter me-1"></i> Flutter</span> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="mt-5 mb-3">Exemple de récupération (Blade/Controller) :</h5>
        <pre class="code-block"><code><span class="keyword">public function</span> show(<span class="keyword">Request</span> <span class="var">$request</span>)
{
    <span class="keyword">return</span> view(<span class="string">'profil.show'</span>, [
        <span class="string">'nom'</span> => <span class="var">$request</span>->nom,
        <span class="string">'prenom'</span> => <span class="var">$request</span>->prenom,
        <span class="string">'skills'</span> => <span class="var">$request</span>->skills <span class="string">// Tableau des cases cochées</span>
    ]);
}</code></pre>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>