<?php include("plugins/total_chiffre_affaire.php"); ?>


<div class="col-xl-3 col-md-6">
    <div class="card card-animate">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1 overflow-hidden">
                    <p class="text-uppercase fw-medium text-truncate mb-0 fw-bold">Nombre de clients</p>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between mt-2">
                <div>
                    <h4 class="fs-22 fw-semibold ff-secondary mb-2"><span class="counter-value" data-target="0">0</span></h4>
                </div>
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title  rounded fs-3">
                        <i class="ri-group-fill text-danger"></i>
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between">
                <div>
                    <a href="#" class="fw-bold">Dont <span class="counter-value" data-target="0">0</span> innactifs</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-2 col-md-6">
    <div class="card card-animate">
        <div class="card-body fw-bold">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1 overflow-hidden">
                    <p class="text-uppercase fw-medium text-truncate mb-0 fw-bold ">Nombre d'article</p>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between mt-2">
                <div>
                    <h4 class="fs-22 fw-semibold ff-secondary mb-2"><span class="counter-value" data-target="32">0</span></h4>
                </div>
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title  rounded fs-3">
                       <i class="ri-apps-fill text-info"></i>
                    </span>
                </div>
                
            </div>
             <div class="d-flex align-items-end justify-content-between">
                <div>
                    <a href="#" class="fw-bold">Dont <span class="counter-value" data-target="32">0</span> actif</a>
                </div>
            </div>
        </div>
    </div>
</div>




<div class="col-xl-3 col-md-6">
    <div class="card card-animate">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1 overflow-hidden">
                    <p class="text-uppercase fw-medium text-truncate mb-0 fw-bold">Nombre de ventes</p>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between mt-2">
                <div>
                    <h4 class="fs-22 fw-semibold ff-secondary mb-2"><span class="counter-value" data-target="<?php echo get_nombre_ventes(); ?>">0</span></h4>
                </div>
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title  rounded fs-3">
                       <i class="text-warning ri-coupon-2-fill"></i>
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between">
                <div>
                    <a href="#" class="fw-bold">Dont <span class="counter-value" data-target="<?php echo get_nombre_ventes_mois(); ?>">0</span> ce mois-ci</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-2 col-md-6">

    <div class="card card-animate">
        <div class="card-body">
        
            <div class="d-flex align-items-center">
                <div class="flex-grow-1 overflow-hidden">
                    <p class="text-uppercase fw-medium text-truncate mb-0 fw-bold">Chiffre d'affaire</p>
                </div>
               
        <select id="anneeSelect" class="form-select form-select-sm w-auto">
            <!-- Rempli dynamiquement -->
        </select>
            </div>
            <div class="d-flex align-items-end justify-content-between mt-2">
                <div>
                    <h4 class="fs-22 fw-semibold ff-secondary mb-2 text-success">
                        <span id="caResult" class="counter-value" data-target="<?php echo get_total_ventes(); ?>">0</span>
                    </h4>
                </div>
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title rounded fs-3">
                        <i class="text-success ri-money-euro-box-fill"></i>
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between">
                <div>
                    <a href="#" class="fw-bold">Dont <span class="counter-value" data-target="<?php echo get_total_ventes_especes_mois(); ?>"></span> € en ESPECES</a>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-xl-2 col-md-6">
    <div class="card card-animate">
        <div class="card-body fw-bold">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1 overflow-hidden">
                    <p class="text-uppercase fw-medium text-truncate mb-0 fw-bold ">Chiffre du jour</p>
                </div>
            </div>
            <div class="d-flex align-items-end justify-content-between mt-2">
                <div>
                    <h4 class="fs-22 fw-semibold ff-secondary mb-2"><span class="counter-value" data-target="<?php echo get_total_ventes_jour(); ?>"></span> €</h4>
                </div>
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title  rounded fs-3">
                       <i class="ri-apps-fill text-info"></i>
                    </span>
                </div>
                
            </div>
             <div class="d-flex align-items-end justify-content-between">
                <div>
                    <a href="#" class="fw-bold">Dont <span class="counter-value" data-target="<?php echo get_total_ventes_especes_jour(); ?>"></span> € en ESPECES</a>
                </div>
            </div>
        </div>
    </div>
</div>


<style>
.category-card {
    transition: all 0.3s ease;
    cursor: pointer;
    border-radius: 15px;
}

.category-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 15px 25px rgba(0,0,0,0.2);
}

.category-icon {
    font-size: 40px;
}
</style>

<!-- Modal PDF -->


<div class="row" id="zoneCategories"></div>


<script>

$(document).ready(function(){

    $.getJSON("plugins/get_categories.php", function(data){

        let html = "";

        $.each(data, function(index, cat){

            html += `
                <div class="col-md-2">
                    <div class="card category-card shadow-sm text-center" data-id="${cat.ID}">
                        <img src="${cat.IMAGE}"  
                             class="card-img-top p-3" 
                             style="height:100%; object-fit:contain;">

                        <div class="card-body">
                            <h5 class="card-title">${cat.TITRE}</h5>
                        </div>
                    </div>
                </div>
            `;
        });

        $("#zoneCategories").html(html);
    });

});
$(document).on("click", ".category-card", function() {

    let categorieId = $(this).data("id");

    let url = "plugins/export_ventes_categorie.php?categorie_id=" + categorieId;

    $("#pdfViewer").attr("src", url);

    let modal = new bootstrap.Modal(document.getElementById('pdfModal'));
    modal.show();
});

</script>



<script>


$(document).ready(function(){

    function chargerAnnees(){
        $.getJSON("plugins/get_annees.php", function(data){
            let select = $("#anneeSelect");
            select.empty();

            $.each(data, function(index, annee){
                select.append(`<option value="${annee}">${annee}</option>`);
            });

            if(data.length > 0){
                chargerCA(data[0]);
            }
        });
    }

    function chargerCA(annee){
        $.getJSON("plugins/ca_par_annee.php", { annee: annee }, function(response){

            let montant = parseFloat(response.chiffre_affaire).toFixed(2);

            $("#caResult").fadeOut(150, function(){
                $(this).text(montant + " €").fadeIn(150);
            });

        });
    }

    $("#anneeSelect").change(function(){
        chargerCA($(this).val());
    });
    
        $("#dateSelect").on("change", function(){
        chargerCA($(this).val());
    });

    chargerAnnees();
});


</script>


<script>


fetch("plugins/activite_hebdo.php")
    .then(response => response.json())
    .then(data => {
        const chartContainer = document.getElementById('chart');
        if (!chartContainer) return;

        const chart = echarts.init(chartContainer);

        chart.setOption({
            title: { text: 'Activité Mensuelle', left: 'center' },
            tooltip: { 
                trigger: 'axis',
                formatter: params => `${params[0].axisValue}<br>` + params.map(item => `${item.marker} ${item.seriesName}: ${item.data} €`).join('<br>')
            },
            legend: { data: ['2024', '2025'], bottom: '0' },
            xAxis: { 
                type: 'category',
                boundaryGap: false,
                data: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre']
            },
            yAxis: { type: 'value', name: 'Activité', axisLabel: { formatter: '{value} €' } },
            series: [
                {
                    name: '2024',
                    type: 'line',
                    data: data['2024'],
                    smooth: true,
                    symbol: 'circle',
                    symbolSize: 10,
                    lineStyle: { color: '#007BFF' },
                    areaStyle: { color: 'rgba(0, 123, 255, 0.4)' },
                    itemStyle: { color: '#007BFF', borderColor: '#FFF', borderWidth: 2 }
                },
                {
                    name: '2025',
                    type: 'line',
                    data: data['2025'],
                    smooth: true,
                    symbol: 'circle',
                    symbolSize: 10,
                    lineStyle: { color: '#FF5733' },
                    areaStyle: { color: 'rgba(255, 87, 51, 0.4)' },
                    itemStyle: { color: '#FF5733', borderColor: '#FFF', borderWidth: 2 }
                }
            ]
        });

        window.addEventListener('resize', () => chart.resize());
    })
    .catch(err => console.error(err));


</script>
