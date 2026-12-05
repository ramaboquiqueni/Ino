    <header id="page-topbar">
		<div class="layout-width">
			<div class="navbar-header">
				<div class="d-flex">
					<!-- LOGO -->
					<div class="navbar-brand-box horizontal-logo">
						<a href="index-2.html" class="logo logo-dark">
							<span class="logo-sm">
								<img src="assets/images/logos/logo-sm.png" alt="" height="72">
							</span>
							<span class="logo-lg">
								<img src="assets/images/logos/logo.png" alt="" height="72">
							</span>
						</a>

						<a href="index-2.html" class="logo logo-light">
							<span class="logo-sm">
								<img src="assets/images/logos/logo-sm.png" alt="" height="72">
							</span>
							<span class="logo-lg">
								<img src="assets/images/logos/logo.png" alt="" height="128 ">
							</span>
						</a>
					</div>

					<button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
						<span class="hamburger-icon">
							<span></span>
							<span></span>
							<span></span>
						</span>
					</button>
                </div>

                <div class="d-flex align-items-center">
              
                    <div class="ms-1 header-item  d-sm-flex">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" data-toggle="fullscreen">
                            <i class="ri-fullscreen-line fs-22"></i>
                        </button>
                    </div>

                    <div class="ms-1 header-item d-sm-flex">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                            <i class="ri-sun-fill fs-22"></i>
                        </button>
                    </div>
                  
                    <div class="dropdown ms-sm-3 header-item topbar-user">
                        <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-flex align-items-center">
                                <img class="rounded-circle header-profile-user" src="assets/images/logos/logo.png" alt="Header Avatar">
                                <span class="text-start ms-xl-2">
                                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"></span>
                                    <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text"><? echo $_SESSION['NOM'] ?></span>
                                </span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <h6 class="dropdown-header">Bonjour ! <? echo $_SESSION['NOM'] ?></h6>
                            <a class="dropdown-item" role="button" data-bs-toggle="modal" data-bs-target="#PROFILE_MODAL">
                                <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                                <span class="align-middle">Profil</span>
                            </a>
                            <a class="dropdown-item" onclick="CHAT()" role="button">
                                <i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> 
                                <span class="align-middle">Messages</span>
                            </a>
                            <!-- <a class="dropdown-item"  role="button"  data-bs-toggle="modal" data-bs-target="#ASSISTANCE_MODAL"><i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Asssistance</span></a> -->
                            <div class="dropdown-divider"></div>
                           
                            <a class="dropdown-item" onclick="PARAMETRES()" role="button">
                                <i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> 
                                <span class="align-middle">Paramètres</span>
                            </a>
                                                       <a class="dropdown-item" id="logoutBtn" role="button"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Déconnexion</span></a>

                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
	</header>
	
	<!-- ========== App Menu ========== -->
	<div class="app-menu navbar-menu" style="padding-top: 20px;">
		<!-- LOGO -->
		<div class="navbar-brand-box">
			<!-- Dark Logo-->
			<a href="" class="logo logo-dark">
				<span class="logo-sm">
					<img src="assets/images/logos/logo-sm.png" alt="" height="35">
				</span>
				<span class="logo-lg">
					<img src="assets/images/logos/logo.png" alt="" height="72">
				</span>
			</a>
			<!-- Light Logo-->
			<a href="" class="logo logo-light">
				<span class="logo-sm">
					<img src="assets/images/logos/logo-sm.png" alt="" height="35">
				</span>
				<span class="logo-lg">
					<img src="assets/images/logos/logo-light.png" alt="" height="35">
				</span>
			</a>
			<button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
				<i class="ri-record-circle-line"></i>
			</button>
		</div>

		<div id="scrollbar" data-simplebar="init" class="h-100 simplebar-scrollable-y pt-5">
			<div class="simplebar-wrapper" style="margin: -100px 0px 0px;">
				<div class="simplebar-height-auto-observer-wrapper">
					<div class="simplebar-height-auto-observer"></div>
                </div>
                <div class="simplebar-mask">
                    <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                        <div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;">
                            <div class="simplebar-content" style="padding: 50px 0px 0px;">
                                <div class="container-fluid">
                                    <div id="two-column-menu"></div>
                                    <ul class="navbar-nav" id="navbar-nav" data-simplebar="init">
                                        <div class="simplebar-wrapper" style="margin: 0px;">
                                            <div class="simplebar-height-auto-observer-wrapper">
                                                <div class="simplebar-height-auto-observer"></div>
                                            </div>
                                            <div class="simplebar-mask">
                                                <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                                                    <div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden;">
                                                        <div class="simplebar-content fw-semibold" style="padding: 0px;position:fixed">
                                                            <li class="nav-item">
                                                                <a class="nav-link menu-link" onclick="DASHBOARD()" role="button">
                                                                    <i class="ri-dashboard-fill"></i> <span data-key="t-dashboards">Tableau de bord</span>
                                                                </a>
                                                            </li> 
                                                           
                                                         
                                                      
                                                           <li class="nav-item">
                                                                <a class="nav-link menu-link" onclick="ADMINISTRATIONS()" role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                                    <i class="ri-user-settings-fill"></i><span data-key="t-apps">Administrations</span>
                                                                </a>
                                                            </li>
                                                            
                                                            <li class="nav-item">
                                                                <a class="nav-link menu-link" onclick="PLANNING()" role="button">
                                                                    <i class="ri-calendar-fill"></i><span data-key="t-apps">Planning</span>
                                                                </a>
                                                            </li>
                                                            
                                                            <li class="nav-item">
                                                                <a class="nav-link menu-link" onclick="BOUTIQUE()" role="button">
                                                                   <i class="ri-store-fill"></i> <span data-key="t-apps">Boutique</span>
                                                                </a>
                                                            </li>

                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="simplebar-placeholder" style="width: 69px; height: 212px;"></div>
                                        </div>
                                 
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar-background"></div>
    </div>



    <style>
    
    #toast-container>div {
  opacity:1;
  -ms-filter:progid:DXImageTransform.Microsoft.Alpha(Opacity=100);
  filter:alpha(opacity=100)
}
        .toast {
            border: none !important; /* Supprime la bordure */
            box-shadow: none !important; /* Supprime l'ombre (optionnel) */
        }

        .nav-item:hover .collapse {
            background: var(--vz-vertical-menu-bg);
            display: block; /* Afficher le sous-menu lors du hover */
        }

        #tables-nav{height: auto;}
        #tables-nav:hover {background: var(--vz-vertical-menu-bg);}

        
        #tables-nav .nav-item a.menu-link span {
            padding-left:25px;
        }
        

        
    </style>
    
    
    

<script>
    // Lorsque le bouton "Envoyer la demande" est cliqué
    
    
    
document.querySelectorAll('.nav-item').forEach(item => {
    // Pour les appareils non tactiles
    item.addEventListener('mouseenter', () => {
        const collapseElement = item.querySelector('.collapse');
        if (collapseElement) {
            collapseElement.classList.add('show'); // Ouvre le menu
        }
    });

    item.addEventListener('mouseleave', () => {
        const collapseElement = item.querySelector('.collapse');
        if (collapseElement) {
            collapseElement.classList.remove('show'); // Ferme le menu
        }
    });

    // Gestion pour les appareils tactiles
    item.addEventListener('click', (event) => {
        const collapseElement = item.querySelector('.collapse');
        if (collapseElement) {
            event.preventDefault(); // Empêche le comportement par défaut
            const isOpen = collapseElement.classList.contains('show');
            document.querySelectorAll('.nav-item .collapse.show').forEach(openElement => {
                openElement.classList.remove('show'); // Ferme les autres menus
            });
            if (!isOpen) {
                collapseElement.classList.add('show'); // Ouvre le menu actuel
            }
        }
    });
});



    
        function NON_INCLUT(){
           toastr.error('Cette fonctionnalité n\'est pas inclut dans l\'offre \n\n Veuillez contacter le développeur pour toute demande de tarification.')
        }
        
        function EN_COURS_DE_DEV(){
           toastr.warning('Cette fonctionnalité est en cours de développement <br> La mise à jour se fera automatiquement sans aucunes actions de votre part');
        }
  
    
        function DASHBOARD(){
           $.ajax({
                url: 'dashboard.php',
                type: "GET",
                dataType: "html",
                success: function(data) {
                    // Lorsque la requête réussit, injectez le contenu dans la div
                    $("#PANEL_DE_CHARGEMENT").html(data);
                    Initialiser();
                },
                error: function() {
                    // Gérez les erreurs ici, par exemple en affichant un message d'erreur
                    $("#result").html("Une erreur s'est produite lors du chargement de la page.");
                }
            });
        }
         
        function ADMINISTRATIONS(){
            $.ajax({
                url: 'applications/administrations/index.php',
                type: "GET",
                dataType: "html",
                success: function(data) {
                    // Lorsque la requête réussit, injectez le contenu dans la div
                    $("#PANEL_DE_CHARGEMENT").html(data);
                },
                error: function() {
                    // Gérez les erreurs ici, par exemple en affichant un message d'erreur
                    $("#result").html("Une erreur s'est produite lors du chargement de la page.");
                }
            });
        }      
               
        function PARAMETRES(){
            $.ajax({
                url: 'applications/parametres/index.php',
                type: "GET",
                dataType: "html",
                success: function(data) {
                    // Lorsque la requête réussit, injectez le contenu dans la div
                    $("#PANEL_DE_CHARGEMENT").html(data);
                },
                error: function() {
                    // Gérez les erreurs ici, par exemple en affichant un message d'erreur
                    $("#result").html("Une erreur s'est produite lors du chargement de la page.");
                }
            });
        }      
        
        
        function BOUTIQUE(){
            $.ajax({
                url: 'applications/patisserie/index.php',
                type: "GET",
                dataType: "html",
                success: function(data) {
                    // Lorsque la requête réussit, injectez le contenu dans la div
                    $("#PANEL_DE_CHARGEMENT").html(data);
                },
                error: function() {
                    // Gérez les erreurs ici, par exemple en affichant un message d'erreur
                    $("#result").html("Une erreur s'est produite lors du chargement de la page.");
                }
            });
        }
        
      
      

        function COMPTABILITE(){
            $.ajax({
                url: 'applications/comptabilite1/index.php',
                type: "GET",
                dataType: "html",
                success: function(data) {
                    // Lorsque la requête réussit, injectez le contenu dans la div
                    $("#PANEL_DE_CHARGEMENT").html(data);
                },
                error: function() {
                    // Gérez les erreurs ici, par exemple en affichant un message d'erreur
                    $("#result").html("Une erreur s'est produite lors du chargement de la page.");
                }
            });
        }
        
         function Initialiser(){
            Automatiser_Counter();
        }
     
        function Automatiser_Counter(){var e=document.querySelectorAll(".counter-value");function s(e){return e.toString().replace(/\B(?=(\d{3})+(?!\d))/g," ")}e&&Array.from(e).forEach(function(o){!function e(){var t=+o.getAttribute("data-target"),a=+o.innerText,n=t/250;n<1&&(n=1),a<t?(o.innerText=(a+n).toFixed(0),setTimeout(e,1)):o.innerText=s(t),s(o.innerText)}()})}
       
        
        function PLANNING(){
            $.ajax({
                url: 'applications/planning/index.php',
                type: "GET",
                dataType: "html",
                success: function(data) {
                    // Lorsque la requête réussit, injectez le contenu dans la div
                    $("#PANEL_DE_CHARGEMENT").html(data);
                },
                error: function() {
                    // Gérez les erreurs ici, par exemple en affichant un message d'erreur
                    $("#result").html("Une erreur s'est produite lors du chargement de la page.");
                }
            });
        }
        
   

    </script>