<div class="row height-100-p pd-20"> </div>

<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
    <div class="card-box pd-10 overflow-hidden fixed-bottom-card ">
        <h6 class="h5 mb-0 text-gray-800">
            <span class="mr-2">Niveau d'accès : <?php echo $droit; ?></span>
            <?php
            if ($_SESSION['droit_membre'] !== "USER") {
            ?>
             
            <?php } ?>
            <span class="mx-2">|</span>
            <span>Date : <?php echo $date; ?></span>
        </h6>
    </div>
</div>

</div>
</div>
<style>
    .fixed-bottom-card {
        position: fixed;
        bottom: 0;
        text-align: center;
        width: 100%;
        left: 5%;
    }

    /* Pour les écrans plus petits, comme les tablettes */
    @media (max-width: 768px) {
        .fixed-bottom-card {
            left: 5%;
            /* Ajuste le positionnement à gauche */
            width: 90%;
            /* Garde la largeur à 90% */
        }
    }

    @media (max-width: 480px) {
        .fixed-bottom-card {
            left: 2%;
            /* Ajuste encore plus le positionnement à gauche */
            width: 96%;
            /* Augmente la largeur pour mieux s'adapter à l'écran */

            font-size: 8px;
            /* Réduit encore plus la taille de la police */
        }
    }
</style>