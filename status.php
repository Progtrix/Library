<?php

function odrediStatusZajma(?string $datumVracanja, string $rokVracanja): array
{
    if ($datumVracanja) {
        return ['status' => 'returned', 'label' => 'Vraceno'];
    }

    $danas = new DateTime();
    $rok = new DateTime($rokVracanja);

    if ($danas > $rok) {
        return ['status' => 'late', 'label' => 'Kasni'];
    }

    return ['status' => 'active', 'label' => 'Aktivan'];
}


?>