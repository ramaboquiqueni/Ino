<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-16 mb-1">Bonjour MEXEO</h4>
                <p class="text-muted mb-0">Bienvenue sur votre tableau de bord</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pdfModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" >
  <div class="modal-dialog modal-xl">
    <div class="modal-content shadow-lg border-0">
      
      <div class="modal-header  text-white">
        <h5 class="modal-title">
          Rapport des ventes
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-contentaa p-0">
        <iframe 
          id="pdfViewer" 
          src="" 
          width="100%" 
          height="832px"
          style="border:none;">
        </iframe>
      </div>

    </div>
  </div>
</div>
<div class="row">



    <?php   
        include('plugins.php');
    ?>


</div>
