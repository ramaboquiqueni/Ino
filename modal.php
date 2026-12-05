    <!-- Modal de confirmation -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirmation de suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body" id="confirmationMessage">
                    Êtes-vous sûr de vouloir supprimer cette publication ? Cette action est irréversible.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-dark" id="confirmButton">Confirmer</button>
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- Modal -->
<div class="modal fade" id="PROFILE_MODAL" tabindex="-1" aria-labelledby="PROFILE_MODAL_Label" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="PROFILE_MODAL_Label">Mon Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
                    <div class="row p-3">
                        <!-- Sidebar -->
                        <div class="col-md-4">
                                <img src="assets/clients/<?php  echo $_SESSION['RAISON SOCIAL'] .'/logo.png';?>" alt="Photo de profil" class="profile-img mx-auto w-100 py-3">
                                <h4 class="mt-3"><?php echo $_SESSION['NOM'].' '.$_SESSION['PRENOM'];?></h4>
                                <p class="fw-bold text-info"><?php echo $_SESSION['TYPE'];?></p>
                                <ul class="list-group text-start">
                                    <li class="list-group-item active" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                                        <i class="ri-user-line"></i> Mon Profil
                                    </li>
                                    <li class="list-group-item" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                                        <i class="ri-shopping-bag-2-line"></i> Mes Commandes
                                    </li>
                                    <li class="list-group-item" data-bs-toggle="tab" data-bs-target="#subscription" type="button" role="tab">
                                        <i class="ri-bank-card-line"></i> Paiements
                                    </li>
                                    <li class="list-group-item" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">
                                        <i class="ri-settings-3-line"></i> Paramètres
                                    </li>
                                </ul>
                        </div>

                        <!-- Contenu principal -->
                        <div class="col-md-8">
                            <div class="tab-content mt-3" id="profileTabsContent">
                                <!-- Onglet Profil -->
                                <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        <h4 class="mb-3">Informations personnelles</h4>
                                      <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="firstnameInput" class="form-label">Nom</label>
                                                <input type="text" class="form-control text-center" id="firstnameInput" placeholder="Enter your firstname" value="<?php echo $_SESSION['NOM']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="lastnameInput" class="form-label">Last Name</label>
                                                <input type="text" class="form-control text-center" id="lastnameInput" placeholder="Enter your lastname" value="<?php echo $_SESSION['PRENOM']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="phonenumberInput" class="form-label">Phone Number</label>
                                                <input type="text" class="form-control text-center" id="phonenumberInput" placeholder="Enter your phone number" value="<?php echo $_SESSION['TELEPHONE']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="emailInput" class="form-label">Email</label>
                                                <input type="email" class="form-control text-center" id="emailInput" placeholder="Enter your email" disabled value="<?php echo $_SESSION['EMAIL']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="PROFILE_ADRESSE_1" class="form-label">Adresse</label>
                                                <input type="text" class="form-control text-center" id="PROFILE_ADRESSE_1" value="<?php echo $_SESSION['ADRESSE 1']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <input type="text" class="form-control text-center" id="PROFILE_ADRESSE_2" value="<?php echo $_SESSION['ADRESSE 2']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <input type="text" class="form-control text-center" id="PROFILE_ADRESSE_3" value="<?php echo $_SESSION['ADRESSE 3']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="zipcodeInput" class="form-label">Code postal</label>
                                                <input type="text" class="form-control text-center" minlength="5" maxlength="6" id="zipcodeInput" placeholder="Enter zipcode" value="<?php echo $_SESSION['CODE POSTAL']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="cityInput" class="form-label">City</label>
                                                <input type="text" class="form-control text-center" id="cityInput" placeholder="City" value="<?php echo $_SESSION['VILLE']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="countryInput" class="form-label">Country</label>
                                                <input type="text" class="form-control text-center" id="countryInput" placeholder="Country" value="<?php echo $_SESSION['PAYS']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="websiteInput1" class="form-label">Website</label>
                                                <input type="text" class="form-control text-center" id="websiteInput1" placeholder="www.example.com" disabled value="<?php echo $_SESSION['WEBSITE']; ?>">
                                            </div>
                                        </div>
                                        <!--end col-->
                                       
                                        <div class="col-lg-12">
                                            <div class="hstack gap-2 justify-content-end">
                                                <button type="submit" class="btn btn-dark">Mettre à jour</button>
                                                <button type="button" class="btn btn-danger">Annuler</button>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                </div>

                                <!-- Onglet Commandes -->
                                <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                                    <div class="">
                                        <h4 class="mb-3">Historique des Commandes</h4>
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Produit</th>
                                                    <th>Date</th>
                                                    <th>Statut</th>
                                                    <th>Montant</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1001</td>
                                                    <td>Ordinateur Portable</td>
                                                    <td>15/02/2024</td>
                                                    <td><span class="badge bg-success">Livré</span></td>
                                                    <td>999€</td>
                                                </tr>
                                                <tr>
                                                    <td>1002</td>
                                                    <td>Smartphone</td>
                                                    <td>10/02/2024</td>
                                                    <td><span class="badge bg-warning">En cours</span></td>
                                                    <td>799€</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Onglet Abonnement -->
                                <div class="tab-pane fade" id="subscription" role="tabpanel" aria-labelledby="subscription-tab">
                                    <div class="card shadow p-4">
                                        <h4 class="mb-3">Abonnement</h4>
                                        <p><strong>Type :</strong> Premium</p>
                                        <p><strong>Expiration :</strong> 10 Mars 2025</p>
                                        <button class="btn btn-danger btn-sm">Annuler l'abonnement</button>
                                    </div>
                                </div>

                                <!-- Onglet Paramètres -->
                                <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                                    <div class="card shadow p-4">
                                        <h4 class="mb-3">Paramètres</h4>
                                        <button class="btn btn-outline-secondary btn-sm">Modifier le mot de passe</button>
                                        <button class="btn btn-outline-danger btn-sm">Supprimer mon compte</button>
                                    </div>
                                </div>
                            </div>
          
                        </div>
                    </div>
        </div>
    </div>
</div>
