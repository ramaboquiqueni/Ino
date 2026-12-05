<?php
require_once("config.php");
$conn = new mysqli(MYSQL_HOST, MYSQL_USERNAME, MYSQL_PASSWORD, MYSQL_DATABASE);
session_start();
?>
<html lang="fr" data-layout="vertical" data-topbar="dark" data-sidebar="dark" data-sidebar-size="sm" data-sidebar-image="none" data-preloader="enable" data-sidebar-visibility="show" data-layout-style="dark" data-bs-theme="light" data-layout-width="fluid" data-layout-position="fixed">
<head>
    <meta charset="utf-8">
    <title>INO PoS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta content="INO PoS" name="description">
    <meta content="Mexeo" name="author">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="assets/images/favicon1.ico">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/libs/dragula/dragula.min.css" rel="stylesheet" type="text/css">

    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet"> 
    <link href="assets/css/main.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/main.min.js"></script>

    <style>
        div.dt-container .dt-input { background-color : none !important; }
        .board { display : block; white-space : nowrap; overflow-x : auto; }
        .tasks { display : inline-block; width : 22rem; padding : 0 1rem 1rem 1rem; border : 1px solid var(--ct-border-color); vertical-align : top; margin-bottom : 1.5rem; border-radius : var(--ct-border-radius); }
        .tasks.tasks : not( : last-child) { margin-right : 1.25rem; }
        .tasks .card { white-space : normal; margin-top : 1rem; }
        .tasks .task-header { background-color : var(--ct-tertiary-bg); padding : 1rem; margin : 0 -1rem; }
        .task-list-items { min-height : 100px; position : relative; }
        .task-list-items : before { content : "No Tasks"; position : absolute; line-height : 110px; width : 100%; text-align : center; font-weight : 600; }
        .task-modal-content .form-control-light { background-color : var(--ct-light)!important; border-color : var(--ct-border-color)!important }
        .gantt-task-details { min-width : 220px; }
        .authentication-wrapper { display : flex; flex-basis : 100%; min-height : 100vh; width : 100%; }
        .authentication-basic { align-items : center; justify-content : center; overflow : hidden; }
        .article-date { position : absolute; top : 15px; left : 15px; background-color : #28a745; color : white; font-weight : bold; padding : 10px 15px; border-radius : 5px; }
        .article-card { background : transparent!important; }
        .article-card .card-body { background : var(--vz-secondary-bg); }
        .article-card img { object-fit : cover; height : 272px !important; }
        .article-card video { object-fit : cover; height : 272px !important; }
        .toast { opacity: 1 !important; }
    </style>
</head>
<body>

<?php
if (isset($_SESSION['ID']) && $_SESSION['ID'] !== '') {
    // SESSION existante → dashboard
    echo "<div id='layout-wrapper'>";
    include("header.php");
    echo "<div class='vertical-overlay'></div>
          <div class='main-content'>
              <div class='page-content'>";
    include('content.php');
    echo "</div>";
    include('footer.php');
    echo "</div></div>";
    include('modal.php');
} else {
    
    echo "<div class='container-xxl'>
    <div class='authentication-wrapper authentication-basic container-p-y'>
        <div class='authentication-inner'>
            <div class='card'>
                <div class='card-body'>
                    <div class='app-brand justify-content-center'>
                        <a href='index.html' class='app-brand-link gap-4'>
                            <img src='assets/images/logos/logo.png' width='400' class='img-fluid px-5'>
                        </a>
                    </div>
                    <div id='alert-msg' class='alert alert-danger d-none mt-3'></div>

                    <div class='mb-3'>
                        <label for='EMAIL' class='form-label'>Email</label>
                        <input type='email' class='form-control text-center' id='EMAIL' name='EMAIL' placeholder='Saisissez votre adresse email' autofocus>
                    </div>

                    <div class='mb-3 form-password-toggle'>
                        <div class='d-flex justify-content-between'>
                            <label class='form-label' for='PASSWORD'>Mot de passe</label>
                            <a href='mot-de-passe-oublié'><small>Mot de passe oublié ?</small></a>
                        </div>
                        <div class='input-group input-group-merge'>
                            <input type='password' id='PASSWORD' class='form-control text-center' name='PASSWORD' placeholder='············'>
                            <span class='input-group-text cursor-pointer' id='password_shower'><i class='ri-eye-fill'></i></span>
                        </div>
                    </div>

                    <div class='mb-3'>
                        <div class='d-flex justify-content-end'>
                            <button type='button' id='loginBtn' class='btn btn-dark btn-block'>Se connecter</button>
                        </div>
                    </div>
                    <p class='text-center'>
                        <a href='creer-un-compte'><span>Demander la création d'un compte !</span></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>";
    // Pas de session → formulaire login
?>



<?php } ?>

<script>
$(document).ready(function(){

    // Afficher / masquer le mot de passe
    $('#password_shower').click(function(){
        let input = $('#PASSWORD');
        input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
    });

    // Login Ajax
    $('#loginBtn').click(function(){
        let email = $('#EMAIL').val().trim();
        let password = $('#PASSWORD').val().trim();

        if(email === '' || password === ''){
            $('#alert-msg').text("L'email ou le mot de passe ne peuvent pas être vides.").removeClass('d-none');
            return;
        }

        $.ajax({
            url: 'login.php',
            type: 'POST',
            data: { EMAIL: email, PASSWORD: password },
            success: function(response){
                if(response === 'success'){
                    location.reload(); // session maintenant active → dashboard
                } else {
                    $('#alert-msg').text(response).removeClass('d-none');
                }
            },
            error: function(){
                $('#alert-msg').text("Erreur serveur, veuillez réessayer.").removeClass('d-none');
            }
        });
    });
    
     $('#logoutBtn').click(function(){

        $.ajax({
            url: 'logout.php',
            type: 'POST',
            success: function(response){
                if(response === 'success'){
                    location.reload(); // session maintenant active → dashboard
                } else {
                    $('#alert-msg').text(response).removeClass('d-none');
                }
            },
            error: function(){
                $('#alert-msg').text("Erreur serveur, veuillez réessayer.").removeClass('d-none');
            }
        });
    });
    
    
});
</script>

<script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/libs/simplebar/simplebar.min.js"></script>
<script src="assets/libs/dragula/dragula.min.js"></script>
<script src="assets/libs/dragula/component.dragula.js"></script>
<script src="assets/libs/node-waves/waves.min.js"></script>
<script src="assets/libs/feather-icons/feather.min.js"></script>
<script src="assets/js/plugins.js"></script>
<script src="assets/libs/swiper/swiper-bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>

</body>
</html>
