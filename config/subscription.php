<?php

return [
    /*
    | Durée (en jours) pendant laquelle une organisation dont l'abonnement
    | vient d'expirer conserve l'accès complet à l'application (période de grâce).
    | 0 = blocage immédiat à l'expiration.
    */
    'grace_days' => (int) env('SUBSCRIPTION_GRACE_DAYS', 7),
];
