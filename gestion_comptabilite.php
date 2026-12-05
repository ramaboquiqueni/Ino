<!-- Google Fonts + Bootstrap Icons (optionnel) -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- Gestion des Articles -->
<section class="container py-5" style="font-family: 'Inter', sans-serif;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Gestion des Articles Alimentaires</h2>
    <button class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i> Ajouter un article
    </button>
  </div>

  <div class="input-group mb-4">
    <input type="text" class="form-control" placeholder="Rechercher un article..." id="searchInput">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Titre</th>
          <th>Catégorie</th>
          <th>Prix (€)</th>
          <th>Quantité</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="articlesTable">
        <tr>
          <td>1</td>
          <td>Pain Baguette</td>
          <td>Boulangerie</td>
          <td>1.20</td>
          <td>50</td>
          <td>
            <button class="btn btn-sm btn-warning me-1"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <!-- Autres articles dynamiquement injectés ici -->
      </tbody>
    </table>
  </div>
</section>
