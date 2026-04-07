<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de Profil - Exercice Routage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        
        /* Sidebar Styles */
        .sidebar { height: 100vh; width: 260px; position: fixed; top: 0; left: 0; background-color: #212529; color: white; padding-top: 20px; z-index: 1000; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar .brand { padding: 15px 20px; border-bottom: 1px solid #343a40; margin-bottom: 20px; font-weight: bold; font-size: 1.2rem; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; font-size: 1.05rem; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: #343a40; border-left: 4px solid #0d6efd; }
        
        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; }
        
        /* Styled Code Blocks */
        pre.code-block { background-color: #282c34; color: #abb2bf; padding: 15px; border-radius: 8px; border-left: 5px solid #0d6efd; font-family: 'Courier New', Courier, monospace; font-size: 0.9rem; overflow-x: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .code-block .keyword { color: #c678dd; }
        .code-block .string { color: #98c379; }
        
        /* Custom Elements */
        .preview-img { max-width: 150px; max-height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid #0d6efd; display: none; margin-top: 10px; }
        .skill-checkbox { margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand text-center">
            <i class="fa-brands fa-laravel text-danger fs-3 mb-2"></i><br>
            Lab App Mobile & Web
        </div>
        <a href="#" class="active"><i class="fa-solid fa-user-plus me-2"></i> Créer un profil</a>
        <a href="#"><i class="fa-solid fa-id-card me-2"></i> Aperçu du profil</a>
    </div>

    <div class="main-content">
        
        <div class="alert alert-primary alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-info me-2"></i>
            <strong>Objectif du TP :</strong> Cette interface statique servira à tester l'envoi de données vers une route `POST` dans Laravel.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h4 class="card-title text-primary"><i class="fa-solid fa-user-pen me-2"></i>Informations du Développeur</h4>
            </div>
            <div class="card-body p-4">
                <form id="profileForm" action="/show" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-12 mb-4 text-center">
                            <label for="photo" class="form-label fw-bold">Photo de Profil</label>
                            <input class="form-control" type="file" id="photo" accept="image/*" onchange="previewImage(event)">
                            <img id="imagePreview" class="preview-img mx-auto" alt="Aperçu">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Doe" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex: John" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                <input type="tel" class="form-control" id="telephone" name="tel" placeholder="+212 6 00 00 00 00">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="adresse" class="form-label">Adresse Complète</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-map-location-dot"></i></span>
                                <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Ville, Pays">
                            </div>
                        </div>

                        <div class="col-12 mt-4 mb-3">
                            <label class="form-label fw-bold"><i class="fa-solid fa-code me-2"></i>Compétences Techniques</label>
                            <div class="row px-3">
                                <div class="col-md-3 col-sm-6 skill-checkbox">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="HTML/CSS" id="skill1">
                                        <label class="form-check-label" for="skill1">HTML5 & CSS3</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 skill-checkbox">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="JavaScript" id="skill2">
                                        <label class="form-check-label" for="skill2">JavaScript / DOM</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 skill-checkbox">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="PHP" id="skill3">
                                        <label class="form-check-label" for="skill3">PHP & MySQL</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 skill-checkbox">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="Laravel" id="skill4">
                                        <label class="form-check-label" for="skill4">Laravel</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 skill-checkbox">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="Dart" id="skill5">
                                        <label class="form-check-label" for="skill5">Dart (AOT/JIT)</label>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 skill-checkbox">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="Flutter" id="skill6">
                                        <label class="form-check-label" for="skill6">Flutter</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer le profil</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <h5 class="mt-5 mb-3">Exemple de route associée (web.php) :</h5>
        <pre class="code-block"><code><span class="keyword">Route</span>::post(<span class="string">'/profil/store'</span>,<span class="text-primary"> function ()</span>{ <span style="color:violet">return</span> view(<span class="text-danger">'home'</span>);});</code></pre>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const imageField = document.getElementById("imagePreview");
            reader.onload = function(){
                if(reader.readyState === 2){
                    imageField.src = reader.result;
                    imageField.style.display = "block";
                }
            }
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</body>
</html>