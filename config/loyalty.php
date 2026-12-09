<?php

return [
    /*
    | Nombre de jours d'inactivité (sans facture payée) après lesquels
    | les points de fidélité d'un client expirent. 0 = jamais d'expiration.
    */
    'points_expiry_days' => (int) env('LOYALTY_POINTS_EXPIRY_DAYS', 365),
];
